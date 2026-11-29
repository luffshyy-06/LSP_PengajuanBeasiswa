<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScholarshipApplicationController extends Controller
{
    public function index()
    {
        $applications = ScholarshipApplication::with([
            'applicant.user',
            'scholarship',
            'reviewer'
        ])->latest()->paginate(10);

        return view('admin.applications.index', compact('applications'));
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
