<?php

namespace App\Http\Controllers\Applicant;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\ScholarshipApplication;
use App\Models\BankAccount;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function index()
    {
        $applicant = Auth::user()->applicant;

        $payments = Payment::with([
            'application.scholarship',
            'bankAccount',
            'reviewer'
        ])->whereHas('application', function ($query) use ($applicant) {
            $query->where('applicant_id', $applicant->id);
        })->latest()->paginate(10);

        return view('applicant.payments.index', compact('payments'));
    }

    public function create($applicationId)
    {
        $applicant = Auth::user()->applicant;

        $application = ScholarshipApplication::where(
            'applicant_id', $applicant->id
        )->findOrFail($applicationId);

        abort_unless(
            $application->status === 'approved',
            403,
            'Pengajuan beasiswa belum disetujui.'
        );

        $existingPayment = $application->payment;

        abort_if(
            $existingPayment && $existingPayment->status !== 'rejected',
            403,
            'Pembayaran sudah dikirim atau sudah disetujui.'
        );

        $bankAccounts = BankAccount::where(
            'is_active', true
        )->get();

        return view('applicant.payments.create', compact(
            'application',
            'bankAccounts',
            'existingPayment'
        ));
    }

    public function store(Request $request, $applicationId)
    {
        $applicant = Auth::user()->applicant;

        $application = ScholarshipApplication::where(
            'applicant_id', $applicant->id
        )->findOrFail($applicationId);

        abort_unless(
            $application->status === 'approved',
            403,
            'Pengajuan beasiswa belum disetujui.'
        );

        $payment = $application->payment;

        if ($payment && $payment->status !== 'rejected') {
            return back()->with(
                'error',
                'Pembayaran sudah dikirim atau sudah disetujui.'
            );
        }

        $validated = $request->validate([
            'bank_account_id' => [
                'required',
                Rule::exists('bank_accounts', 'id')
                    ->where('is_active', true),
            ],
            'sender_name' => 'required|string|max:255',
            'payment_date' => 'required|date|before_or_equal:today',
            'proof_image' => 'required|image|mimes:jpg,jpeg,png|max:2048',
        ]);

        $proofPath = $request->file('proof_image')->store(
            'payments',
            'public'
        );

        if ($payment) {
            $payment->update([
                'bank_account_id' => $validated['bank_account_id'],
                'sender_name' => $validated['sender_name'],
                'payment_date' => $validated['payment_date'],
                'proof_image' => $proofPath,
                'status' => 'pending',
                'reviewed_by' => null,
                'reviewed_at' => null,
            ]);
        } else {
            Payment::create([
                'application_id' => $application->id,
                'bank_account_id' => $validated['bank_account_id'],
                'sender_name' => $validated['sender_name'],
                'payment_date' => $validated['payment_date'],
                'proof_image' => $proofPath,
                'status' => 'pending',
            ]);
        }

        return redirect()
            ->route('applicant.payments.index')
            ->with('success', 'Bukti pembayaran berhasil dikirim.');
    }

    public function show($id)
    {
        $applicant = Auth::user()->applicant;

        $payment = Payment::with([
            'application.scholarship',
            'bankAccount',
            'reviewer'
        ])->whereHas('application', function ($query) use ($applicant) {
            $query->where('applicant_id', $applicant->id);
        })->findOrFail($id);

        return view('applicant.payments.show', compact('payment'));
    }
}
