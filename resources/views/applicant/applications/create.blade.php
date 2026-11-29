@extends('layouts.applicant')

@section('title', 'Ajukan Beasiswa')
@section('page-heading', 'Ajukan Beasiswa')

@section('content')
    <a class="btn btn-outline-secondary mb-3" href="{{ route('applicant.scholarships.show', $scholarship) }}">Kembali ke detail beasiswa</a>

    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            <h1 class="h4">{{ $scholarship->name }}</h1>
            <p class="text-muted">{{ $scholarship->periode }}</p>

            <form method="POST" action="{{ route('applicant.applications.store', $scholarship) }}" enctype="multipart/form-data">
                @csrf
                <div class="mb-3">
                    <label class="form-label" for="motivation">Motivasi pengajuan</label>
                    <textarea class="form-control" id="motivation" name="motivation" rows="6" maxlength="16000" required>{{ old('motivation') }}</textarea>
                </div>
                <div class="mb-4">
                    <label class="form-label" for="document">Dokumen pengajuan</label>
                    <input class="form-control" id="document" name="document" type="file" accept="application/pdf,.pdf"
                           aria-describedby="document-help" required>
                    <div class="form-text" id="document-help">PDF, maksimum 5 MB.</div>
                </div>
                <button type="submit" class="btn btn-primary">Kirim pengajuan</button>
            </form>
        </div>
    </div>
@endsection
