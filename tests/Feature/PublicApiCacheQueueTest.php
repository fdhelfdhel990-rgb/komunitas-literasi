<?php

namespace Tests\Feature;

use App\Jobs\LogAdminActivityJob;
use App\Models\Author;
use App\Models\Book;
use App\Models\Genre;
use App\Models\Publisher;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Queue;
use Tests\TestCase;

class PublicApiCacheQueueTest extends TestCase
{
    use RefreshDatabase;

    public function test_public_catalog_search_filter_and_pagination(): void
    {
        $authorA = Author::create(['name' => 'Tere Liye']);
        $authorB = Author::create(['name' => 'Andrea Hirata']);
        $publisher = Publisher::create(['name' => 'Gramedia']);
        $genreFiksi = Genre::create(['name' => 'Fiksi']);
        $genreSains = Genre::create(['name' => 'Sains']);

        // Buat 7 buku Fiksi agar melebihi batas paginate(6)
        for ($i = 1; $i <= 7; $i++) {
            Book::create([
                'title' => "Novel Petualangan {$i}",
                'slug' => "novel-petualangan-{$i}",
                'author_id' => $authorA->id,
                'publisher_id' => $publisher->id,
                'genre_id' => $genreFiksi->id,
                'description' => "Sinopsis buku petualangan ke-{$i}.",
                'is_published' => true,
            ]);
        }

        // Buat 1 buku Sains dengan kata kunci spesifik
        Book::create([
            'title' => 'Kosmos dan Bintang',
            'slug' => 'kosmos-dan-bintang',
            'author_id' => $authorB->id,
            'publisher_id' => $publisher->id,
            'genre_id' => $genreSains->id,
            'description' => 'Ensiklopedia astronomi remaja.',
            'is_published' => true,
        ]);

        // 1. Uji Pagination halaman 1 (maks 6 buku) & halaman 2
        $this->get('/digital-library')->assertStatus(200);
        $this->get('/digital-library?page=2')->assertStatus(200);

        // 2. Uji Search (?q=...)
        $this->get('/digital-library?q=Kosmos')
            ->assertStatus(200)
            ->assertSee('Kosmos dan Bintang')
            ->assertDontSee('Novel Petualangan 1');

        // 3. Uji Filter (?genre=...)
        $this->get('/digital-library?genre=Sains')
            ->assertStatus(200)
            ->assertSee('Kosmos dan Bintang')
            ->assertDontSee('Novel Petualangan 1');
    }

    public function test_admin_can_upload_book_cover_and_dispatches_audit_queue_job(): void
    {
        Queue::fake();

        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'aktif',
            'privileges' => ['digital_library' => true],
        ]);

        $fakeCover = UploadedFile::fake()->image('sampul-uji.jpg', 400, 600);

        $response = $this->actingAs($admin)->post('/admin/library', [
            'title' => 'Buku Dengan Sampul Uji',
            'author_name' => 'Penulis Uji',
            'publisher_name' => 'Penerbit Uji',
            'genre_name' => 'Edukasi',
            'description' => 'Sinopsis buku dengan sampul gambar.',
            'cover_image' => $fakeCover,
        ]);

        $response->assertRedirect('/admin/library');

        $book = Book::where('title', 'Buku Dengan Sampul Uji')->firstOrFail();
        $this->assertNotNull($book->cover_path);

        // Pastikan file fisik tersimpan lalu bersihkan agar folder public tetap bersih
        $uploadedFullPath = public_path('assets/images/books/' . $book->cover_path);
        $this->assertFileExists($uploadedFullPath);
        @unlink($uploadedFullPath);

        // Pastikan LogAdminActivityJob dikirim ke antrean Queue
        Queue::assertPushed(LogAdminActivityJob::class, function ($job) {
            return $job->module === 'Digital Library' && $job->action === 'CREATE';
        });
    }

    public function test_cache_stores_master_filters_and_invalidates_on_book_create(): void
    {
        Cache::flush();

        // Akses pertama mengisi cache books.genres dan books.publishers
        $this->get('/digital-library')->assertStatus(200);
        $this->assertTrue(Cache::has('books.genres'));
        $this->assertTrue(Cache::has('books.publishers'));

        // Tambah buku baru harus menghapus cache lama (Cache Invalidation)
        $admin = User::factory()->create([
            'role' => 'admin',
            'status' => 'aktif',
            'privileges' => ['digital_library' => true],
        ]);

        $this->actingAs($admin)->post('/admin/library', [
            'title' => 'Buku Baru Pembersih Cache',
            'author_name' => 'Penulis Cache',
            'publisher_name' => 'Penerbit Cache',
            'genre_name' => 'Genre Baru Cache',
            'description' => 'Menguji pembersihan cache otomatis.',
        ])->assertRedirect('/admin/library');

        $this->assertFalse(Cache::has('books.genres'));
    }

    public function test_rest_api_endpoints_sanctum_auth_and_rate_limiting(): void
    {
        $admin = User::factory()->create([
            'email' => 'apiadmin@literasitamsel.id',
            'username' => 'apiadmin',
            'password' => bcrypt('password123'),
            'role' => 'super-admin',
            'status' => 'aktif',
        ]);

        // 1. Endpoint REST API Publik mengembalikan JSON valid
        $this->getJson('/api/books')
            ->assertStatus(200)
            ->assertJsonStructure(['status', 'data']);

        // 2. Login API menghasilkan Bearer Token Sanctum
        $loginResponse = $this->postJson('/api/login', [
            'email' => 'apiadmin@literasitamsel.id',
            'password' => 'password123',
        ])->assertStatus(200);

        $token = $loginResponse->json('data.token') ?? $loginResponse->json('token');
        $this->assertNotEmpty($token);

        // 3. Akses endpoint terproteksi Sanctum dengan token
        $this->withHeader('Authorization', 'Bearer ' . $token)
            ->getJson('/api/me')
            ->assertStatus(200);

        // 4. Uji Rate Limiting pada /api/login (maksimal 5 request/menit, ke-6 wajib 429)
        for ($i = 1; $i <= 5; $i++) {
            $this->postJson('/api/login', [
                'email' => 'salah@example.com',
                'password' => 'wrongpass',
            ]);
        }

        $this->postJson('/api/login', [
            'email' => 'salah@example.com',
            'password' => 'wrongpass',
        ])->assertStatus(429);
    }
}
