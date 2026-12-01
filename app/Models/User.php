<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'username', 'email', 'password', 'role', 'status', 'privileges'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, SoftDeletes;

    /**
     * Check if user is approved.
     */
    public function isApproved(): bool
    {
        return $this->status === 'approved';
    }

    /**
     * Check if user is super admin.
     */
    public function isSuperAdmin(): bool
    {
        return in_array($this->role, ['super-admin', 'super_admin', 'Super Admin']);
    }

    /**
     * Check if user has privilege for a specific page.
     */
    public function hasPrivilege(string $page): bool
    {
        if ($this->isSuperAdmin()) {
            return true;
        }

        if (is_null($this->privileges)) {
            return false;
        }

        $privileges = $this->privileges;
        if (is_string($privileges)) {
            $privileges = json_decode($privileges, true) ?? [];
        }

        if (! is_array($privileges)) {
            return false;
        }

        return in_array($page, $privileges, true);
    }

    /**
     * Get the first admin page URL this user can access.
     */
    public function getFirstAccessibleAdminUrl(): string
    {
        if ($this->isSuperAdmin() || $this->hasPrivilege('dashboard')) {
            return route('admin.dashboard');
        }

        $map = [
            'publications' => 'admin.publications.index',
            'library' => 'admin.library.index',
            'join-us' => 'admin.join-us.index',
            'media-partners' => 'admin.media-partners.index',
            'settings' => 'admin.settings.index',
        ];

        foreach ($map as $priv => $routeName) {
            if ($this->hasPrivilege($priv)) {
                return route($routeName);
            }
        }

        return route('home');
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected $fillable = [
        'name',
        'email',
        'username',
        'password',
        'role',
        'status',
        'privileges',
    ];

    protected $casts = [
        'privileges' => 'array',
    ];
}
