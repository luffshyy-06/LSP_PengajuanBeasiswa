<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantVerificationController extends Controller
{
    public function index()
    {
        $applicants = Applicant::with('user', 'reviewer')
            ->latest()
            ->paginate(10);

        return view('admin.applicants.index', compact('applicants'));
    }

    public function show($id)
    {
        $applicant = Applicant::with('user', 'reviewer')
            ->findOrFail($id);

        return view('admin.applicants.show', compact('applicant'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'account_status' => 'required|in:approved,rejected',
        ]);

        $applicant = Applicant::findOrFail($id);

        $applicant->update([
            'account_status' => $request->account_status,
            'account_reviewed_by' => Auth::id(),
            'account_reviewed_at' => now(),
        ]);

        return redirect()
            ->back()
            ->with('success', 'Status akun applicant berhasil diperbarui.');
    }
}
