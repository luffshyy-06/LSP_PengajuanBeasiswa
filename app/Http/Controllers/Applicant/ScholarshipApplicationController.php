<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Scholarship;
use App\Models\ScholarshipApplication;
use Illuminate\Database\UniqueConstraintViolationException;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use RuntimeException;
use Throwable;

class ScholarshipApplicationController extends Controller
{
    public function index(Request $request)
    {
        $applications = $request->user()->applicant->applications()
            ->with('scholarship', 'payment')
            ->latest()
            ->paginate(10);

        return view('applicant.applications.index', compact('applications'));
    }

    public function create(Request $request, Scholarship $scholarship)
    {
        $existingApplication = $request->user()->applicant->applications()
            ->where('scholarship_id', $scholarship->id)
            ->first();

        if ($existingApplication) {
            return redirect()->route('applicant.applications.show', $existingApplication);
        }

        abort_unless($scholarship->isOpen(), 403, 'Periode pendaftaran beasiswa tidak tersedia.');

        return view('applicant.applications.create', compact('scholarship'));
    }

    public function store(Request $request, Scholarship $scholarship)
    {
        if (!$scholarship->isOpen()) {
            return redirect()->route('applicant.scholarships.show', $scholarship)
                ->with('error', 'Periode pendaftaran beasiswa telah ditutup atau belum dibuka.');
        }

        $validated = $request->validate([
            'motivation' => 'required|string|max:16000',
            'document' => 'required|file|mimes:pdf|max:5120',
        ]);

        $applications = $request->user()->applicant->applications();
        $existingApplication = $applications->where('scholarship_id', $scholarship->id)->first();

        if ($existingApplication) {
            return redirect()->route('applicant.applications.show', $existingApplication)
                ->with('error', 'Anda sudah pernah mengajukan beasiswa ini.');
        }

        $documentPath = $request->file('document')->store('applications', 'local');
        if ($documentPath === false) {
            throw new RuntimeException('Dokumen pengajuan gagal disimpan.');
        }

        try {
            $applications->create([
                'scholarship_id' => $scholarship->id,
                'motivation' => $validated['motivation'],
                'document_path' => $documentPath,
                'status' => 'pending',
            ]);
        } catch (UniqueConstraintViolationException) {
            Storage::disk('local')->delete($documentPath);

            return redirect()->route('applicant.applications.index')
                ->with('error', 'Anda sudah pernah mengajukan beasiswa ini.');
        } catch (Throwable $exception) {
            Storage::disk('local')->delete($documentPath);
            throw $exception;
        }

        return redirect()->route('applicant.applications.index')
            ->with('success', 'Pengajuan beasiswa berhasil dikirim.');
    }

    public function show(Request $request, $applicationId)
    {
        $application = $request->user()->applicant->applications()
            ->with('scholarship', 'reviewer', 'payment')
            ->findOrFail($applicationId);

        return view('applicant.applications.show', compact('application'));
    }
}
