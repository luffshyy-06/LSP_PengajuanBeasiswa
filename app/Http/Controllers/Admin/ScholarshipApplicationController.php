<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScholarshipApplication;
use App\Services\AdminTableSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScholarshipApplicationController extends Controller
{
    public function index(AdminTableSearch $search)
    {
        $query = ScholarshipApplication::with('applicant.user', 'scholarship', 'reviewer');

        $applications = $search->paginate($query, function (Builder $matches) use ($search) {
            $matches->whereHas('applicant', fn (Builder $applicant) => $search->whereText($applicant, 'full_name', 'nik_nisn'))
                ->orWhereHas('scholarship', fn (Builder $scholarship) => $search->whereText($scholarship, 'name'));
            $search->orWhereStatus($matches);
        });

        return view('admin.applications.index', compact('applications', 'search'));
    }

    public function show($id)
    {
        $application = ScholarshipApplication::with([
            'applicant.user',
            'scholarship',
            'reviewer'
        ])->findOrFail($id);

        return view('admin.applications.show', compact('application'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $application = ScholarshipApplication::findOrFail($id);

        $updated = ScholarshipApplication::whereKey($application->id)
            ->where('status', 'pending')
            ->update([
                'status' => $request->status,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

        if (!$updated) {
            return back()->with(
                'error',
                'Pengajuan ini sudah pernah diverifikasi.'
            );
        }

        return back()->with(
            'success',
            'Status pengajuan berhasil diperbarui.'
        );
    }
}
