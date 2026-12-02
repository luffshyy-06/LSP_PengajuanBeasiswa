<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\DashboardPromotion;
use App\Models\Scholarship;
use App\Services\CoverImages;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicPortalController extends Controller
{
    public function home()
    {
        $scholarships = Scholarship::open()->orderBy('closes_at')->orderBy('id')->limit(3)->get();
        $announcements = Announcement::with('scholarship')->latest()->limit(3)->get();

        $promotion = DashboardPromotion::current();

        return view('portal.home', compact('scholarships', 'announcements', 'promotion'));
    }

    public function scholarships()
    {
        $scholarships = Scholarship::forCatalogue()->paginate(9);

        return view('portal.scholarships.index', compact('scholarships'));
    }

    public function scholarship(Scholarship $scholarship)
    {
        return view('portal.scholarships.show', compact('scholarship'));
    }

    public function announcements()
    {
        $announcements = Announcement::with('scholarship')->latest()->paginate(9);

        return view('portal.announcements.index', compact('announcements'));
    }

    public function announcement(Announcement $announcement)
    {
        $announcement->load('scholarship');

        return view('portal.announcements.show', compact('announcement'));
    }

    public function promotionVideo(string $filename): BinaryFileResponse
    {
        $path = DashboardPromotion::DIRECTORY.'/'.$filename;
        $disk = Storage::disk('local');

        abort_unless(DashboardPromotion::current()->video_path === $path && $disk->exists($path), 404);

        return response()->file($disk->path($path), [
            'Content-Type' => DashboardPromotion::MIME_TYPES[pathinfo($filename, PATHINFO_EXTENSION)],
            'Cache-Control' => 'no-store',
            'X-Content-Type-Options' => 'nosniff',
        ]);
    }

    public function scholarshipImage(Scholarship $scholarship, string $filename, CoverImages $covers): StreamedResponse
    {
        return $covers->response($scholarship->image_path, Scholarship::COVER_DIRECTORY, $filename);
    }

    public function announcementImage(Announcement $announcement, string $filename, CoverImages $covers): StreamedResponse
    {
        return $covers->response($announcement->image_path, Announcement::COVER_DIRECTORY, $filename);
    }
}
