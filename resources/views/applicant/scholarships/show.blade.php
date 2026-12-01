@extends('layouts.applicant')

@section('title', 'Detail Beasiswa')
@section('page-heading', 'Detail Beasiswa')

@section('content')
    @php($isClosed = $scholarship->isClosed())
    <a class="btn btn-outline-secondary mb-3"
       href="{{ route('applicant.scholarships.index', $isClosed ? ['status' => 'closed'] : []) }}">
        {{ $isClosed ? 'Kembali ke beasiswa ditutup' : 'Kembali ke daftar beasiswa' }}
    </a>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @include('partials.scholarship-details')

            <div class="mt-4">
                @if ($application)
                    <a class="btn btn-primary" href="{{ route('applicant.applications.show', $application) }}">Lihat pengajuan saya</a>
                @elseif ($scholarship->isOpen())
                    <a class="btn btn-primary" href="{{ route('applicant.applications.create', $scholarship) }}">Ajukan beasiswa</a>
                @else
                    @include('partials.scholarship-registration-notice')
                @endif
            </div>
        </div>
    </div>
@endsection
