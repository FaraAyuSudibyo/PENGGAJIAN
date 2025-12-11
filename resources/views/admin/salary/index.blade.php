@extends('templates.app')

@section('content')
<div class="container mt-5">

    @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
    @endif
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.salarys.export')}}" class="btn btn-primary me-2">Export (.XLSX)</a>
            <a href="{{route('admin.salarys.trash')}}" class="btn btn-danger me-2">Data Sampah</a>
            <a href="{{route('admin.salarys.create')}}" class="btn btn-success me-2">Tambah Data</a>
        </div>
    <h4 class="mb-3">Daftar Gaji Karyawan</h4>

    <table class="table table-bordered align-middle">
        <thead>
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Bulan</th>
                <th>Gaji Pokok</th>
                <th>Tunjangan</th>
                <th>Potongan</th>
                <th>Total Gaji</th>
                <th>Aksi</th>
            </tr>
        </thead>

        <tbody>
            @forelse ($salaries as $index => $salary)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $salary->user->name ?? '-' }}</td>
                    <td>{{ $salary->bulan }}</td>

                    <td>Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($salary->tunjangan_bpjs, 0, ',', '.') }}</td>

                    <td class="text-danger">Rp {{ number_format($salary->potongan, 0, ',', '.') }}</td>
                    <td class="fw-bold text-success">Rp {{ number_format($salary->total, 0, ',', '.') }}</td>

                    <td class="d-flex gap-2">
                        <a href="{{route('admin.salarys.export_pdf', $salary->id)}}" class="btn btn-sm btn-success">Export PDF</a>
                        <a href="{{ route('admin.salarys.edit', $salary->id) }}" class="btn btn-sm btn-secondary">Edit</a>
                        <form action="{{ route('admin.salarys.delete', $salary->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="10" class="text-muted">Belum ada data gaji</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
