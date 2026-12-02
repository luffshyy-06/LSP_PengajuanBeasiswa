@extends('layouts.admin')

@section('title', 'Rekening Bank')
@section('page-heading', 'Rekening Bank')

@section('content')
    <x-admin.table-search :action="route('admin.bank-accounts.index')" :value="$search->term"
                          placeholder="Bank, nomor rekening, atau pemilik"
                          :create-url="route('admin.bank-accounts.create')" create-label="Tambah rekening" />
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Bank</th><th scope="col">Nomor rekening</th><th scope="col">Pemilik</th><th scope="col">Status</th><th scope="col">Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($bankAccounts as $bankAccount)
                        <tr>
                            <td>{{ $bankAccount->bank_name }}</td>
                            <td>{{ $bankAccount->account_number }}</td>
                            <td>{{ $bankAccount->account_holder_name }}</td>
                            <td>
                                <span class="badge {{ $bankAccount->is_active ? 'text-bg-success' : 'text-bg-secondary' }}">
                                    {{ $bankAccount->is_active ? 'Aktif' : 'Nonaktif' }}
                                </span>
                            </td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.bank-accounts.edit', $bankAccount) }}">Ubah</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">
                            {{ $search->term === '' ? 'Belum ada rekening bank.' : 'Tidak ada data yang cocok dengan pencarian.' }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-admin.table-pagination :paginator="$bankAccounts" />
@endsection
