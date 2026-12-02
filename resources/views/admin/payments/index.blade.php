@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')
@section('page-heading', 'Verifikasi Pembayaran')

@section('content')
    <x-admin.table-search :action="route('admin.payments.index')" :value="$search->term"
                          placeholder="Pendaftar, beasiswa, atau status" />
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Pendaftar</th><th scope="col">Beasiswa</th><th scope="col">Tanggal transfer</th><th scope="col">Status</th><th scope="col">Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($payments as $payment)
                        <tr>
                            <td>{{ $payment->application->applicant->full_name }}</td>
                            <td>{{ $payment->application->scholarship->name }}</td>
                            <td>{{ $payment->payment_date->format('d/m/Y') }}</td>
                            <td><x-status-badge :status="$payment->status" /></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.payments.show', $payment) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">
                            {{ $search->term === '' ? 'Belum ada konfirmasi pembayaran.' : 'Tidak ada data yang cocok dengan pencarian.' }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-admin.table-pagination :paginator="$payments" />
@endsection
