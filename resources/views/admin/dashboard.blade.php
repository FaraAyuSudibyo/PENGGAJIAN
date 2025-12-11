@extends('templates.app')

@section('content')
<div class="container mt-4">

    <h3 class="fw-bold mb-4">Dashboard Admin</h3>

    {{-- CARD INFO --}}
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card shadow p-3 bg-primary text-white">
                <h5>Total Karyawan</h5>
                <h2>{{ $totalKaryawan }}</h2>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card shadow p-3 bg-success text-white">
                <h5>Total Gaji Keluar</h5>
                <h2>Rp {{ number_format($totalGaji,0,',','.') }}</h2>
            </div>
        </div>
    </div>

    {{-- CHARTS --}}
    <div class="row">
        <div class="col-8">
            <div class="card shadow mb-4">
                <div class="card-header fw-bold">Grafik Total Gaji Per Bulan</div>
                <div class="card-body">
                    <canvas id="chartBar"></canvas>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


@push('script')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
const ctx = document.getElementById('chartBar').getContext('2d');

fetch("{{ route('admin.salarys.chart') }}")
    .then(response => response.json())
    .then(result => {
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: result.labels,          // -> ["2025-12"]
                datasets: [{
                    label: 'Total Gaji',
                    data: result.data,          // -> [6800000]
                    borderWidth: 1
                }]
            },
            options: {
                scales: {
                    y: { beginAtZero: true }
                }
            }
        });
    })
    .catch(error => {
        console.error(error);
        alert('Gagal memuat grafik!');
    });
</script>
@endpush
