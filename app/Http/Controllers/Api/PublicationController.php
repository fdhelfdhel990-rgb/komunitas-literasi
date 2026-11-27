<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\PublicationResource;
use App\Models\Publication;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class PublicationController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/publications
     * Daftar artikel publikasi yang sudah tayang (published), mendukung pencarian (?q=) & filter kategori (?category=).
     */
    public function index(Request $request): JsonResponse
    {
        $query = Publication::with('user')->where('status', 'published');

        if ($request->filled('q')) {
            $keyword = $request->query('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhere('excerpt', 'LIKE', "%{$keyword}%")
                    ->orWhere('category', 'LIKE', "%{$keyword}%");
            });
        }

        if ($request->filled('category')) {
            $query->where('category', $request->query('category'));
        }

        $categories = Publication::where('status', 'published')
            ->pluck('category')
            ->unique()
            ->filter()
            ->values();

        $perPage = min((int) $request->query('per_page', 6), 50);
        $articles = $query->latest('published_at')->paginate($perPage);

        return $this->successResponse([
            'articles'   => PublicationResource::collection($articles->items())->resolve(),
            'pagination' => [
                'current_page' => $articles->currentPage(),
                'last_page'    => $articles->lastPage(),
                'per_page'     => $articles->perPage(),
                'total'        => $articles->total(),
            ],
            'categories' => $categories,
        ], 'Daftar publikasi berhasil diambil.');
    }

    /**
     * GET /api/publications/{slug}
     * Detail artikel publikasi lengkap beserta 4 artikel terbaru lainnya.
     */
    public function show(string $slug): JsonResponse
    {
        $publication = Publication::with('user')
            ->where('status', 'published')
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('id', (int) $slug);
                }
            })
            ->first();

        if (! $publication) {
            return $this->errorResponse('Publikasi tidak ditemukan.', 404);
        }

        $recentPosts = Publication::where('status', 'published')
            ->where('id', '!=', $publication->id)
            ->latest('published_at')
            ->take(4)
            ->get();

        return $this->successResponse([
            'article'      => (new PublicationResource($publication))->resolve(),
            'recent_posts' => PublicationResource::collection($recentPosts)->resolve(),
        ], 'Detail publikasi berhasil diambil.');
    }
}
