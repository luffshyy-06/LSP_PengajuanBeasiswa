@extends('layouts.admin')

@section('title', 'Pengajuan Beasiswa')
@section('page-heading', 'Pengajuan Beasiswa')

@section('content')
    <x-admin.table-search :action="route('admin.applications.index')" :value="$search->term"
                          placeholder="Pendaftar, beasiswa, atau status" />
    <div class="card border-0 shadow-sm">
        <div class="table-responsive">
            <table class="table table-hover align-middle mb-0">
                <thead class="table-light">
                    <tr><th scope="col">Pendaftar</th><th scope="col">Beasiswa</th><th scope="col">Diajukan</th><th scope="col">Status</th><th scope="col">Tindakan</th></tr>
                </thead>
                <tbody>
                    @forelse ($applications as $application)
                        <tr>
                            <td>{{ $application->applicant->full_name }}</td>
                            <td>{{ $application->scholarship->name }}</td>
                            <td>{{ $application->created_at->format('d/m/Y') }}</td>
                            <td><x-status-badge :status="$application->status" /></td>
                            <td><a class="btn btn-sm btn-outline-primary" href="{{ route('admin.applications.show', $application) }}">Detail</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-center text-muted py-4">
                            {{ $search->term === '' ? 'Belum ada pengajuan beasiswa.' : 'Tidak ada data yang cocok dengan pencarian.' }}
                        </td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
    <x-admin.table-pagination :paginator="$applications" />
@endsection
