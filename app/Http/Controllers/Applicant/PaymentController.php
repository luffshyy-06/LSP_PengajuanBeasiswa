<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\BankAccount;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use RuntimeException;
use Throwable;

class PaymentController extends Controller
{
    public function index(Request $request)
    {
        $applicant = $request->user()->applicant;
        $paymentReminders = $applicant->applications()
            ->with('scholarship:id,name,fee_amount', 'payment:id,application_id,status')
            ->where('status', 'approved')
            ->where(function ($query) {
                $query->doesntHave('payment')
                    ->orWhereHas('payment', fn ($paymentQuery) => $paymentQuery->where('status', 'rejected'));
            })
            ->latest('reviewed_at')
            ->orderByDesc('id')
            ->get();

        $payments = Payment::with('application.scholarship', 'bankAccount')
            ->whereHas('application', fn ($query) => $query->where('applicant_id', $applicant->id))
            ->latest()
            ->paginate(10);

        return view('applicant.payments.index', compact('paymentReminders', 'payments'));
    }

    public function create(Request $request, $applicationId)
    {
        $application = $request->user()->applicant->applications()
            ->with('payment', 'scholarship')
            ->findOrFail($applicationId);

        abort_unless($application->status === 'approved', 403, 'Pengajuan beasiswa belum disetujui.');

        $existingPayment = $application->payment;
        if ($existingPayment && $existingPayment->status !== 'rejected') {
            return redirect()->route('applicant.payments.show', $existingPayment);
        }

        $bankAccounts = BankAccount::where('is_active', true)->orderBy('bank_name')->get();

        return view('applicant.payments.create', compact('application', 'bankAccounts', 'existingPayment'));
    }

    public function store(Request $request, $applicationId)
    {
        $applications = $request->user()->applicant->applications();
        $application = $applications->findOrFail($applicationId);

        abort_unless($application->status === 'approved', 403, 'Pengajuan beasiswa belum disetujui.');

        $validated = $request->validate([
            'bank_account_id' => [
                'required',
                'integer',
                Rule::exists('bank_accounts', 'id')->where('is_active', true),
            ],
            'sender_name' => 'required|string|max:255',
            'payment_date' => 'required|date|before_or_equal:today',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $proofPath = null;

        try {
            $previousProof = DB::transaction(function () use ($applications, $applicationId, $request, $validated, &$proofPath) {
                $application = $applications->lockForUpdate()->findOrFail($applicationId);
                abort_unless($application->status === 'approved', 403, 'Pengajuan beasiswa belum disetujui.');

                $payment = $application->payment()->lockForUpdate()->first();
                if ($payment && $payment->status !== 'rejected') {
                    throw ValidationException::withMessages([
                        'proof_image' => 'Pembayaran sudah dikirim atau sudah disetujui.',
                    ]);
                }

                $bankAccount = BankAccount::lockForUpdate()->find($validated['bank_account_id']);
                if (!$bankAccount?->is_active) {
                    throw ValidationException::withMessages([
                        'bank_account_id' => 'Pilih rekening tujuan yang masih aktif.',
                    ]);
                }

                $proofPath = $request->file('proof_image')->store('payments', 'local');
                if ($proofPath === false) {
                    throw new RuntimeException('Bukti pembayaran gagal disimpan.');
                }

                $previousProof = $payment?->proof_image;
                $details = [
                    'bank_account_id' => $bankAccount->id,
                    'sender_name' => $validated['sender_name'],
                    'payment_date' => $validated['payment_date'],
                    'proof_image' => $proofPath,
                    'status' => 'pending',
                    'reviewed_by' => null,
                    'reviewed_at' => null,
                ];

                if ($payment) {
                    $payment->update($details);
                } else {
                    $application->payment()->create($details);
                }

                return $previousProof;
            });
        } catch (Throwable $exception) {
            if ($proofPath) {
                Storage::disk('local')->delete($proofPath);
            }

            throw $exception;
        }

        if ($previousProof) {
            Storage::disk('local')->delete($previousProof);
            Storage::disk('public')->delete($previousProof);
        }

        return redirect()->route('applicant.payments.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    public function show(Request $request, $paymentId)
    {
        $applicantId = $request->user()->applicant->id;
        $payment = Payment::with('application.scholarship', 'bankAccount', 'reviewer')
            ->whereHas('application', fn ($query) => $query->where('applicant_id', $applicantId))
            ->findOrFail($paymentId);

        return view('applicant.payments.show', compact('payment'));
    }
}
