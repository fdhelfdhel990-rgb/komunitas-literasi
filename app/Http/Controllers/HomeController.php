<?php

namespace App\Http\Controllers;

use App\Models\Book;
use App\Models\Publication;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Schema;
use Throwable;

class HomeController extends Controller
{
    public function index()
    {
        $latestPublications = [];
        $latestBooks = [];

        try {
            if (Schema::hasTable('publications')) {
                $latestPublications = Cache::remember('web.home.latest_publications', 600, function () {
                    return Publication::where('status', 'published')
                        ->latest('published_at')
                        ->take(3)
                        ->get()
                        ->toArray();
                });
            }
        } catch (Throwable) {
            $latestPublications = [];
        }

        try {
            if (Schema::hasTable('books')) {
                $latestBooks = Cache::remember('web.home.latest_books', 600, function () {
                    return Book::with(['author', 'genre'])
                        ->where('is_published', true)
                        ->latest()
                        ->take(4)
                        ->get()
                        ->toArray();
                });
            }
        } catch (Throwable) {
            $latestBooks = [];
        }

        $mediaPartners = MediaPartnerController::getPartners();
        $settings = SettingController::getSettings();

        return view('home', compact('latestPublications', 'latestBooks', 'mediaPartners', 'settings'));
    }
}