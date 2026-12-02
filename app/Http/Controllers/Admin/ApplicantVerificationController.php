<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Applicant;
use App\Services\AdminTableSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ApplicantVerificationController extends Controller
{
    public function index(AdminTableSearch $search)
    {
        $applicants = $search->paginate(Applicant::with('user', 'reviewer'), function (Builder $matches) use ($search) {
            $search->whereText($matches, 'full_name', 'nik_nisn', 'phone')
                ->orWhereHas('user', fn (Builder $user) => $search->whereText($user, 'username', 'email'));
            $search->orWhereStatus($matches, 'account_status');
        });

        return view('admin.applicants.index', compact('applicants', 'search'));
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
