@extends('layouts.admin')

@section('title', 'Verifikasi Pendaftar')
@section('page-heading', 'Verifikasi Pendaftar')

@section('content')
    <x-admin.table-search :action="route('admin.applicants.index')" :value="$search->term"
                          placeholder="Nama, email, NIK/NISN, status" />
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Pendaftar</th><th scope="col">Email</th><th scope="col">Status</th><th scope="col">Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($applicants as $applicant)
                        <tr>
                            <td class="fw-semibold">{{ $applicant->full_name }}</td>
                            <td>{{ $applicant->user->email }}</td>
                            <td><x-status-badge :status="$applicant->account_status" /></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.applicants.show', $applicant) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-center text-muted py-4">
                            {{ $search->term === '' ? 'Belum ada pendaftar.' : 'Tidak ada data yang cocok dengan pencarian.' }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-admin.table-pagination :paginator="$applicants" />
@endsection
