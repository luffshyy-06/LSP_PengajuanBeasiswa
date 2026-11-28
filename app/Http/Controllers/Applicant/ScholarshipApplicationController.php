<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ScholarshipApplicationController extends Controller
{
    public function index()
    {
        $applicant = Auth::user()->applicant;

        $applications = ScholarshipApplication::with('scholarship', 'payment')
            ->where('applicant_id', $applicant->id)
            ->latest()
            ->paginate(10);

        return view('applicant.applications.index', compact('applications'));
    }

    public function create($scholarshipId)
    {
        $applicant = Auth::user()->applicant;

        abort_unless(
            $applicant && $applicant->account_status === 'approved',
            403,
            'Akun belum diverifikasi.'
        );

        $scholarship = Scholarship::findOrFail($scholarshipId);

        abort_unless(
            now()->between(
                $scholarship->opens_at,
                $scholarship->closes_at
            ),
            403,
            'Periode pendaftaran beasiswa tidak tersedia.'
        );

        return view('applicant.applications.create', compact('scholarship'));
    }

    public function store(Request $request, $scholarshipId)
    {
        $applicant = Auth::user()->applicant;

        abort_unless(
            $applicant && $applicant->account_status === 'approved',
            403,
            'Akun belum diverifikasi.'
        );

        $scholarship = Scholarship::findOrFail($scholarshipId);

        if (!now()->between(
            $scholarship->opens_at,
            $scholarship->closes_at
        )) {
            return back()->with(
                'error',
                'Periode pendaftaran beasiswa sudah ditutup atau belum dibuka.'
            );
        }

        $validated = $request->validate([
            'motivation' => 'required|string',
            'document' => 'required|file|mimes:pdf|max:5120',
        ]);

        $existingApplication = ScholarshipApplication::where(
            'applicant_id', $applicant->id
        )->where(
            'scholarship_id', $scholarship->id
        )->exists();

        if ($existingApplication) {
            return back()->with(
                'error',
                'Kamu sudah pernah mengajukan beasiswa ini.'
            );
        }

        $documentPath = $request->file('document')->store(
            'applications',
            'public'
        );

        ScholarshipApplication::create([
            'applicant_id' => $applicant->id,
            'scholarship_id' => $scholarship->id,
            'motivation' => $validated['motivation'],
            'document_path' => $documentPath,
            'status' => 'pending',
        ]);

        return redirect()
            ->route('applicant.applications.index')
            ->with('success', 'Pengajuan beasiswa berhasil dikirim.');
    }

    public function show($id)
    {
        $applicant = Auth::user()->applicant;

        $application = ScholarshipApplication::with([
            'scholarship',
            'reviewer',
            'payment'
        ])->where('applicant_id', $applicant->id)
          ->findOrFail($id);

        return view('applicant.applications.show', compact('application'));
    }
}
