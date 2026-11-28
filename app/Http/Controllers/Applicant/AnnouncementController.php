<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Announcement;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with([
            'scholarship',
            'creator'
        ])->latest()->paginate(10);

        return view('applicant.announcements.index', compact('announcements'));
    }

    public function show($id)
    {
        $announcement = Announcement::with([
            'scholarship',
            'creator'
        ])->findOrFail($id);

        return view('applicant.announcements.show', compact('announcement'));
    }
}
