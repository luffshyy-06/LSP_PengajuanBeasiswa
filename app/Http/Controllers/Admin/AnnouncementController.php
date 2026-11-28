<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Scholarship;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AnnouncementController extends Controller
{
    public function index()
    {
        $announcements = Announcement::with([
            'creator',
            'scholarship'
        ])->latest()->paginate(10);

        return view('admin.announcements.index', compact('announcements'));
    }

    public function create()
    {
        $scholarships = Scholarship::all();

        return view('admin.announcements.create', compact('scholarships'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'scholarship_id' => 'nullable|exists:scholarships,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $validated['created_by'] = Auth::id();

        Announcement::create($validated);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $announcement = Announcement::findOrFail($id);
        $scholarships = Scholarship::all();

        return view('admin.announcements.edit', compact(
            'announcement',
            'scholarships'
        ));
    }

    public function update(Request $request, $id)
    {
        $announcement = Announcement::findOrFail($id);

        $validated = $request->validate([
            'scholarship_id' => 'nullable|exists:scholarships,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string',
        ]);

        $announcement->update($validated);

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy($id)
    {
        $announcement = Announcement::findOrFail($id);

        $announcement->delete();

        return redirect()
            ->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }
}
