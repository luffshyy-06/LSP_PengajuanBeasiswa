<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\AdminTableSearch;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PaymentController extends Controller
{
    public function index(AdminTableSearch $search)
    {
        $query = Payment::with('application.applicant.user', 'application.scholarship', 'bankAccount', 'reviewer');

        $payments = $search->paginate($query, function (Builder $matches) use ($search) {
            $search->whereText($matches, 'sender_name')
                ->orWhereHas('application.applicant', fn (Builder $applicant) => $search->whereText($applicant, 'full_name', 'nik_nisn'))
                ->orWhereHas('application.scholarship', fn (Builder $scholarship) => $search->whereText($scholarship, 'name'))
                ->orWhereHas('bankAccount', fn (Builder $bank) => $search->whereText($bank, 'bank_name'));
            $search->orWhereStatus($matches);
        });

        return view('admin.payments.index', compact('payments', 'search'));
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

        $updated = Payment::whereKey($payment->id)
            ->where('status', 'pending')
            ->update([
                'status' => $request->status,
                'reviewed_by' => Auth::id(),
                'reviewed_at' => now(),
            ]);

        if (!$updated) {
            return back()->with(
                'error',
                'Pembayaran ini sudah pernah diverifikasi.'
            );
        }

        return back()->with(
            'success',
            'Status pembayaran berhasil diperbarui.'
        );
    }
}
