@extends('layouts.admin')

@section('title', 'Detail Pengajuan')
@section('page-heading', 'Detail Pengajuan')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('admin.applications.index') }}">Kembali ke pengajuan</a>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <p class="mb-2">
                Pendaftar <a href="{{ route('admin.applicants.show', $application->applicant) }}">{{ $application->applicant->full_name }}</a>
            </p>
            @include('partials.application-details', ['documentUrl' => route('admin.applications.document', $application)])

            @if ($application->status === 'pending')
                <hr>
                <x-decision-form :action="route('admin.applications.verify', $application)" />
            @endif
        </div>
    </div>
@endsection
