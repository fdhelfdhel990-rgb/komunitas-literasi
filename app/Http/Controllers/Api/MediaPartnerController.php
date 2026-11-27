<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\MediaPartnerController as WebMediaPartnerController;
use App\Http\Resources\PublicationResource;
use App\Models\MediaPartner;
use App\Models\Publication;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class MediaPartnerController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/media-partners
     * Mengambil daftar logo mitra, profil mitra, dan artikel kemitraan.
     */
    public function index(Request $request): JsonResponse
    {
        $partners = MediaPartner::latest()->get()->map(fn (MediaPartner $partner) => [
            'id'         => $partner->id,
            'name'       => $partner->name,
            'image_path' => $partner->image_path,
            'logo_url'   => $partner->image_path
                ? asset('assets/images/partners/' . $partner->image_path)
                : null,
            'created_at' => $partner->created_at?->toISOString(),
        ]);

        $partnershipArticles = Publication::where('status', 'published')
            ->whereIn('category', ['Partnership', 'partnership', 'Kemitraan', 'kemitraan'])
            ->latest('published_at')
            ->take((int) $request->query('article_limit', 6))
            ->get();

        return $this->successResponse([
            'partners'             => $partners,
            'profiles'             => WebMediaPartnerController::getProfiles(),
            'partnership_articles' => PublicationResource::collection($partnershipArticles)->resolve(),
        ], 'Data kemitraan dan media partner berhasil diambil.');
    }
}