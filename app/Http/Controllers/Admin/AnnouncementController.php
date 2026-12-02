<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Announcement;
use App\Models\Scholarship;
use App\Services\AdminTableSearch;
use App\Services\CoverImages;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class AnnouncementController extends Controller
{
    public function __construct(private readonly CoverImages $covers) {}

    public function index(AdminTableSearch $search)
    {
        $announcements = $search->paginate(Announcement::with('creator', 'scholarship'), function (Builder $matches) use ($search) {
            $search->whereText($matches, 'title', 'body')
                ->orWhereHas('scholarship', fn (Builder $scholarship) => $search->whereText($scholarship, 'name'));

            if (strtolower($search->term) === 'umum') {
                $matches->orWhereNull('scholarship_id');
            }
        });

        return view('admin.announcements.index', compact('announcements', 'search'));
    }

    public function create()
    {
        $scholarships = Scholarship::orderBy('name')->get();

        return view('admin.announcements.create', compact('scholarships'));
    }

    public function store(Request $request)
    {
        $validated = $this->validateAnnouncement($request);
        $validated['created_by'] = $request->user()->id;
        $this->covers->save(new Announcement, $validated, Announcement::COVER_DIRECTORY);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil ditambahkan.');
    }

    public function show(Announcement $announcement)
    {
        $announcement->load('scholarship', 'creator');

        return view('admin.announcements.show', compact('announcement'));
    }

    public function edit(Announcement $announcement)
    {
        $scholarships = Scholarship::orderBy('name')->get();

        return view('admin.announcements.edit', compact('announcement', 'scholarships'));
    }

    public function update(Request $request, Announcement $announcement)
    {
        $this->covers->save($announcement, $this->validateAnnouncement($request), Announcement::COVER_DIRECTORY);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil diperbarui.');
    }

    public function destroy(Announcement $announcement)
    {
        $imagePath = DB::transaction(function () use ($announcement) {
            $record = Announcement::lockForUpdate()->findOrFail($announcement->id);

            return $record->delete() ? $record->image_path : null;
        });

        $this->covers->forget($imagePath);

        return redirect()->route('admin.announcements.index')
            ->with('success', 'Pengumuman berhasil dihapus.');
    }

    private function validateAnnouncement(Request $request): array
    {
        return $request->validate([
            'scholarship_id' => 'nullable|exists:scholarships,id',
            'title' => 'required|string|max:255',
            'body' => 'required|string|max:16000',
        ] + CoverImages::RULES, CoverImages::MESSAGES);
    }
}
