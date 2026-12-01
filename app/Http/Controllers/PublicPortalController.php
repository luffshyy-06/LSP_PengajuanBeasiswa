<?php

namespace App\Http\Controllers;

use App\Models\Announcement;
use App\Models\Scholarship;
use App\Services\CoverImages;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PublicPortalController extends Controller
{
    public function home()
    {
        $scholarships = Scholarship::open()->orderBy('closes_at')->orderBy('id')->limit(3)->get();
        $announcements = Announcement::with('scholarship')->latest()->limit(3)->get();

        return view('portal.home', compact('scholarships', 'announcements'));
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

    public function scholarshipImage(Scholarship $scholarship, string $filename, CoverImages $covers): StreamedResponse
    {
        return $covers->response($scholarship->image_path, Scholarship::COVER_DIRECTORY, $filename);
    }

    public function announcementImage(Announcement $announcement, string $filename, CoverImages $covers): StreamedResponse
    {
        return $covers->response($announcement->image_path, Announcement::COVER_DIRECTORY, $filename);
    }
}
