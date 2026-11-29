@extends('layouts.applicant')

@section('title', 'Profil Saya')
@section('page-heading', 'Profil Saya')

@section('content')
    <div class="card border-0 shadow-sm">
        <div class="card-body p-4">
            @include('partials.applicant-details')
            <a class="btn btn-primary mt-3" href="{{ route('applicant.profile.edit') }}">Ubah profil</a>
        </div>
    </div>
@endsection
