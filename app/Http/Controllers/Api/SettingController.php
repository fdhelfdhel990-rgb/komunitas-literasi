<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\SettingController as WebSettingController;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class SettingController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/settings
     * Mengambil data statistik capaian beranda serta informasi kontak & sosial media footer.
     */
    public function index(): JsonResponse
    {
        return $this->successResponse(
            WebSettingController::getSettings(),
            'Pengaturan komunitas berhasil diambil.'
        );
    }
}
