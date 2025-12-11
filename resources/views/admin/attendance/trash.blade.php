@extends('templates.app')

@section ('content')
    <div class="container my-5">
        <div class="d-flex justify-content-end">
           <a href="{{route('admin.attendances.index')}}" class="btn btn-secondary">Kembali</a>
        </div>
        <h3 class="my-3">Data Sampah Attendance</h3>
         @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <table class="table table-bordered">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Tanggal</th>
                <th>Jam Masuk</th>
                <th>Jam Pulang</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
            @foreach ($attendanceTrash as $key => $attendance)
                <tr>
                   {{-- $index dari 0, biar muncul dr 1 -> +1 --}}
                    <th>{{$key+1}}</th>
                    {{-- name, location dari fillable model attendance --}}
                    <th>{{$attendance['user']['name']}}</th>
                    <th>{{$attendance['tanggal']}}</th>
                    <th>{{$attendance['jam_masuk']}}</th>
                    <th>{{$attendance['jam_keluar']}}</th>
                    <th>{{$attendance['keterangan']}}</th>
                    <td class="d-flex">
                        <form action="{{route('admin.attendances.restore', $attendance->id)}}" method="POST">
                            @csrf
                            @method('PATCH')
                             <button class="btn btn-success ms-2">Kembalikan</button>
                        </form>
                         <form action="{{route('admin.attendances.delete_permanent', $attendance->id)}}" method="POST">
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
