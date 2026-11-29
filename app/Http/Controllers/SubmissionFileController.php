<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\ScholarshipApplication;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SubmissionFileController extends Controller
{
    public function document(Request $request, ScholarshipApplication $application): StreamedResponse
    {
        $this->authorizeOwner($request, $application);

        return $this->download($application->document_path);
    }

    public function proof(Request $request, Payment $payment): StreamedResponse
    {
        $this->authorizeOwner($request, $payment->application);

        return $this->download($payment->proof_image);
    }

    private function authorizeOwner(Request $request, ScholarshipApplication $application): void
    {
        $user = $request->user();

        abort_unless(
            $user->role === 'admin' || $user->applicant?->id === $application->applicant_id,
            404
        );
    }

    private function download(string $path): StreamedResponse
    {
        $disk = Storage::disk('local');

        // Support files saved by earlier versions on the public disk.
        if ($disk->missing($path)) {
            $disk = Storage::disk('public');
        }

        abort_if($disk->missing($path), 404, 'Berkas tidak ditemukan.');

        return $disk->download($path, null, ['Cache-Control' => 'private, no-store']);
    }
}
