<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Controllers\JoinUsController as WebJoinUsController;
use App\Models\Event;
use App\Traits\ApiResponse;
use Illuminate\Http\JsonResponse;

class JoinUsController extends Controller
{
    use ApiResponse;

    /**
     * GET /api/join-us
     * Mengambil pengaturan pendaftaran volunteer, kolaborasi, dan daftar event relawan.
     */
    public function index(): JsonResponse
    {
        $webController = new WebJoinUsController();
        $settings = $webController->getSettings();

        $events = Event::latest()->get()->map(fn (Event $event) => $this->formatEvent($event));

        return $this->successResponse([
            'volunteer'     => $settings['volunteer'],
            'collaboration' => $settings['collaboration'],
            'events'        => $events,
        ], 'Data Join Us & Events berhasil diambil.');
    }

    /**
     * GET /api/events
     * Daftar seluruh event relawan.
     */
    public function events(): JsonResponse
    {
        $events = Event::latest()->get()->map(fn (Event $event) => $this->formatEvent($event));

        return $this->successResponse($events, 'Daftar event sukarelawan berhasil diambil.');
    }

    /**
     * GET /api/events/{slug}
     * Detail satu event sukarelawan berdasarkan slug atau ID.
     */
    public function showEvent(string $slug): JsonResponse
    {
        $event = Event::where('slug', $slug)
            ->when(is_numeric($slug), fn ($q) => $q->orWhere('id', (int) $slug))
            ->first();

        if (! $event) {
            return $this->errorResponse('Event tidak ditemukan.', 404);
        }

        return $this->successResponse(
            $this->formatEvent($event),
            'Detail event berhasil diambil.'
        );
    }

    protected function formatEvent(Event $event): array
    {
        return [
            'id'                    => $event->id,
            'title'                 => $event->name,
            'slug'                  => $event->slug,
            'category'              => 'Volunteer Event',
            'area'                  => $event->location,
            'schedule'              => $event->schedule?->toDateString(),
            'schedule_formatted'    => $event->schedule ? $event->schedule->translatedFormat('d F Y') : 'Akan diumumkan',
            'deadline'              => $event->registration_deadline?->toDateString(),
            'deadline_formatted'    => $event->registration_deadline ? $event->registration_deadline->translatedFormat('d F Y') : 'Belum ditentukan',
            'quota'                 => $event->volunteer_quota,
            'status'                => $event->registration_status,
            'form_link'             => $event->form_url,
            'description'           => $event->description,
            'poster_path'           => $event->poster_path,
            'poster_url'            => $event->poster_path
                ? asset('assets/images/events/' . $event->poster_path)
                : null,
            'juknis_path'           => $event->document_path,
            'juknis_url'            => $event->document_path
                ? asset('assets/documents/juknis/' . $event->document_path)
                : null,
            'created_at'            => $event->created_at?->toISOString(),
        ];
    }
}