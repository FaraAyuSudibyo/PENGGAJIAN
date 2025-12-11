@extends('templates.app')

@section('content')
<div class="container py-4 justify-content-center d-flex">
    <div class="card shadow-lg border-0 rounded-4" style="max-width: 480px; width: 100%;">
        <div class="card-header text-white fw-bold" style="background:#252548;">
            Absensi Kehadiran
        </div>

        <div class="card-body">

            @php
                $absenHariIni = Auth::user()->attendances()
                    ->whereDate('tanggal', now()->toDateString())
                    ->first();
            @endphp

            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger">{{ session('error') }}</div>
            @endif

            {{-- TOMBOL ABSEN MASUK / ABSEN PULANG --}}
            @if(!$absenHariIni)
                <a href="{{ route('user.absents.create') }}" class="btn btn-primary w-100">Absen Masuk</a>

            @elseif(!$absenHariIni->jam_keluar)
                <form action="{{ route('user.absents.checkout') }}" method="POST">
                    @csrf
                    <button class="btn btn-danger w-100">Absen Pulang</button>
                </form>

            @else
                <div class="alert alert-success text-center">
                    Kamu sudah absen masuk & pulang hari ini
                </div>
            @endif

        </div>
    </div>
</div>
@endsection
