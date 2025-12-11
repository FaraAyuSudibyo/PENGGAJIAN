@extends('templates.app')

@section('content')
    <div class="container mt-5">
        @if (Session::get('success'))
            <div class="alert alert-success">{{Session::get('success')}}</div>
        @endif
        <div class="d-flex justify-content-end">
            <a href="{{route('admin.users.export')}}" class="btn btn-secondary me-2">Export (.XLSX)</a>
            <a href="{{route('admin.users.trash')}}" class="btn btn-secondary me-2">Data Sampah</a>
            <a href="{{route('admin.users.create')}}" class="btn btn-success">Tambah Data</a>
        </div>
        <h5 class="mt-3">Data Karyawan</h5>
        <table class="table table-boarder">
            <tr>
                <th>No</th>
                <th>Nama</th>
                <th>Email</th>
                <th>Role</th>
                <th>Keterangan</th>
                <th>Aksi</th>
            </tr>
            {{-- $users : dari compact, karena pakai all jd array dimensi --}}
            @foreach ($users as $index => $item)
                <tr>
                    {{-- $index dari 0, biar muncul dr 1 -> +1 --}}
                    <th>{{$index+1}}</th>
                    {{-- name, location dari fillable model user --}}
                    <th>{{$item['name']}}</th>
                    <th>{{$item['email']}}</th>
                    <td>
                        @if($item->role == 'staff')
                            <span class="badge badge-primary">Staff</span>
                        @elseif($item->role == 'admin')
                            <span class="badge badge-success">Admin</span>
                        @else
                            <span class="badge badge-warning">Pegawai</span>
                        @endif
                    </td>
                    <td>
                        @if($item->keterangan == 'Hadir')
                            <span class="badge badge-success">Hadir</span>
                        @elseif($item->keterangan == 'izin')
                            <span class="badge badge-success">Izin</span>
                        @elseif($item->keterangan == 'sakit')
                            <span class="badge badge-success">Sakit</span>
                        @else
                            <span class="badge badge-warning">Cuti</span>
                        @endif
                    </td>
                    <th class="d-flex">
                         {{-- ['id' => $item['id']] : mengirim item['id'] ke route {id} --}}
                        {{-- 'id' dari parameter placeholder di web php --}}
                        <a href="{{route('admin.users.edit',['id' => $item['id']])}}" class="btn btn-secondary">Edit</a>
                        <form action="{{route('admin.users.delete', ['id'=> $item ['id']])}}" method="post">
                            @csrf
                            @method('DELETE')
                              <Button type="submit"  class="btn btn-danger">Hapus</Button>
                        </form>
                    </th>
                </tr>
            @endforeach
        </table>
    </div>
@endsection

