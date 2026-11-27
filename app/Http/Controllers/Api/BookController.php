<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\BookResource;
use App\Models\Book;
use App\Models\Genre;
use App\Models\Publisher;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class BookController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/books
     * Katalog buku publik dengan filter genre, penerbit, pencarian (q), dan pagination.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Book::with(['author', 'publisher', 'genre'])
            ->where('is_published', true);

        if ($request->filled('genre')) {
            $genreName = $request->query('genre');
            $query->whereHas('genre', fn ($q) => $q->where('name', $genreName));
        }

        if ($request->filled('publisher')) {
            $publisherName = $request->query('publisher');
            $query->whereHas('publisher', fn ($q) => $q->where('name', $publisherName));
        }

        if ($request->filled('q')) {
            $keyword = $request->query('q');
            $query->where(function ($q) use ($keyword) {
                $q->where('title', 'LIKE', "%{$keyword}%")
                    ->orWhereHas('author', fn ($sub) => $sub->where('name', 'LIKE', "%{$keyword}%"));
            });
        }

        $perPage = min((int) $request->query('per_page', 6), 50);
        $paginatedBooks = $query->latest()->paginate($perPage);

        return $this->successResponse([
            'books'      => BookResource::collection($paginatedBooks->items())->resolve(),
            'pagination' => [
                'current_page' => $paginatedBooks->currentPage(),
                'last_page'    => $paginatedBooks->lastPage(),
                'per_page'     => $paginatedBooks->perPage(),
                'total'        => $paginatedBooks->total(),
            ],
            'filters'    => [
                'genres'     => Genre::orderBy('name')->pluck('name'),
                'publishers' => Publisher::orderBy('name')->pluck('name'),
            ],
        ], 'Katalog buku berhasil diambil.');
    }

    /**
     * GET /api/books/{slug}
     * Detail spesifik satu buku berdasarkan slug (atau ID).
     */
    public function show(string $slug): JsonResponse
    {
        $book = Book::with(['author', 'publisher', 'genre'])
            ->where('is_published', true)
            ->where(function ($q) use ($slug) {
                $q->where('slug', $slug);
                if (is_numeric($slug)) {
                    $q->orWhere('id', (int) $slug);
                }
            })
            ->first();

        if (! $book) {
            return $this->errorResponse('Buku tidak ditemukan.', 404);
        }

        return $this->successResponse(
            (new BookResource($book))->resolve(),
            'Detail buku berhasil diambil.'
        );
    }
}