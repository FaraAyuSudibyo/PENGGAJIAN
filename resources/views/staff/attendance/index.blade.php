{{-- @extends('templates.app')

@section('content')
<div class="container mt-5">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h5>Daftar Absensi Karyawan</h5>
        <a href="{{ route('staff.attendances.create') }}" class="btn btn-primary">+ Tambah Absensi</a>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <table class="table table-bordered align-middle">
        <thead class="table-dark">
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Keterangan</th>
            </tr>
        </thead>
        <tbody>
            @forelse($attendances as $index => $attendance)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $attendance->user->name ?? '-' }}</td>
                    <td>{{ $attendance->tanggal }}</td>
                    <td>{{ $attendance->jam_masuk }}</td>
                    <td>{{ $attendance->jam_keluar }}</td>
                    <td>
                        <span class="badge
                            @if($attendance->keterangan == 'Hadir') bg-success
                            @elseif($attendance->keterangan == 'Sakit') bg-warning
                            @elseif($attendance->keterangan == 'Izin') bg-info
                            @else bg-secondary
                            @endif">
                            {{ $attendance->keterangan }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center text-muted">Belum ada data absensi</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection --}}
