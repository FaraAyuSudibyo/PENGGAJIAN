@extends('templates.app')

@section('content')
<div class="container mt-5">
    @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
    @endif
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.attendances.export')}}" class="btn btn-primary me-2">Export (.XLSX)</a>
            <a href="{{route('admin.attendances.trash')}}" class="btn btn-danger me-2">Data Sampah</a>
            <a href="{{route('admin.attendances.create')}}" class="btn btn-success">Tambah Data</a>
        </div>
    <h5>Daftar Absensi Karyawan</h5>
    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama Karyawan</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Keluar</th>
                <th>Keterangan</th>
                <th>Alasan</th>
                <th>Aksi</th>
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
                            @else bg-primary
                            @endif">
                            {{ $attendance->keterangan }}
                        </span>
                    </td>
                    <td>{{$attendance->alasan}}</td>
                    <td class="d-flex gap-2">
                        <a href="{{ route('admin.attendances.edit', $attendance->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                        <form action="{{ route('admin.attendances.delete', $attendance->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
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
@endsection
