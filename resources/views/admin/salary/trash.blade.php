@extends('templates.app')

@section ('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
           <a href="{{route('admin.salarys.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah</h3>
         @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <table class="table table-bordered">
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
            @foreach ($salaries as $key => $salary)
                <tr>
                    <td>{{$key+1}}</td>
                    {{-- memunculkan detail relasi : $item['namarelasi']['data'] --}}
                    <td>{{ $salary->user->name ?? '-' }}</td>
                    <td>{{$salary['bulan']}}</td>
                    <td>Rp {{ number_format($salary->gaji_pokok, 0, ',', '.') }}</td>
                    <td>Rp {{ number_format($salary->tunjangan_bpjs, 0, ',', '.') }}</td>
                    <td class="text-danger">Rp {{ number_format($salary->potongan, 0, ',', '.') }}</td>
                    <td class="fw-bold text-success">Rp {{ number_format($salary->total, 0, ',', '.') }}</td>
                    <td class="d-flex">
                        <form action="{{route('admin.salarys.restore', $salary->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                             <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                         <form action="{{route('admin.salarys.delete_permanent', $salary->id)}}" method="POST">
                            @csrf
                            @method('DELETE')
                             <button class="btn btn-danger ms-2">Hapus</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </table>
    </div>
@endsection
