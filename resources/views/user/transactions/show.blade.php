@extends('templates.app')

@section('content')
<div class="container py-4">

    <div class="card shadow-sm border-0">
        <div class="card-header text-white" style="background:#252548;">
            <h5 class="mb-0">Detail Transaksi Gaji</h5>
        </div>

        <div class="card-body">

            <div class="mb-3">
                <strong>Karyawan:</strong><br>
                {{ $t->user->name }}
            </div>

            <div class="mb-3">
                <strong>Bulan Gaji:</strong><br>
                {{ \Carbon\Carbon::parse($t->salary->month)->format('F Y') }}
            </div>

            <hr>

            <div class="row mb-2">
                <div class="col-6">Gaji Pokok</div>
                <div class="col-6 text-end">Rp {{ number_format($t->gaji_pokok, 0, ',', '.') }}</div>
            </div>

            <div class="row mb-2">
                <div class="col-6">Tunjangan BPJS</div>
                <div class="col-6 text-end">Rp {{ number_format($t->tunjangan_bpjs, 0, ',', '.') }}</div>
            </div>

            <div class="row mb-2">
                <div class="col-6">Potongan</div>
                <div class="col-6 text-end text-danger">- Rp {{ number_format($t->potongan, 0, ',', '.') }}</div>
            </div>

            <hr>

            <div class="row mb-3">
                <div class="col-6 fw-bold">Total Gaji Diterima</div>
                <div class="col-6 text-end fw-bold">
                    Rp {{ number_format($t->total, 0, ',', '.') }}
                </div>
            </div>

            <div class="mb-3">
                <strong>Tanggal Pencairan:</strong><br>
                {{ $t->paid_at ? $t->paid_at->format('d M Y - H:i') : '-' }}
            </div>

            <a href="{{ route('user.transactions.index') }}" class="btn btn-secondary mt-3">Kembali</a>
        </div>
    </div>

</div>
@endsection
