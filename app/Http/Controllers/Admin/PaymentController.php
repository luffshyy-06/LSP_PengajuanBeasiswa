<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index()
    {
        $payments = Payment::with([
            'application.applicant.user',
            'application.scholarship',
            'bankAccount',
            'reviewer'
        ])->latest()->paginate(10);

        return view('admin.payments.index', compact('payments'));
    }

    public function show($id)
    {
        $payment = Payment::with([
            'application.applicant.user',
            'application.scholarship',
            'bankAccount',
            'reviewer'
        ])->findOrFail($id);

        return view('admin.payments.show', compact('payment'));
    }

    public function verify(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        $payment = Payment::with('application')
            ->findOrFail($id);

        if ($payment->application->status !== 'approved') {
            return back()->with(
                'error',
                'Pengajuan beasiswa belum disetujui.'
            );
        }

        if ($payment->status !== 'pending') {
            return back()->with(
                'error',
                'Pembayaran ini sudah pernah diverifikasi.'
            );
        }

        $payment->update([
            'status' => $request->status,
            'reviewed_by' => Auth::id(),
            'reviewed_at' => now(),
        ]);

        return back()->with(
            'success',
            'Status pembayaran berhasil diperbarui.'
        );
    }
}
