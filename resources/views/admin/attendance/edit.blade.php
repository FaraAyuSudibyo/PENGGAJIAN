@extends('templates.app')

@section('content')
<div class="w-75 mx-auto my-5 p-4 border rounded bg-white shadow-sm">
    <h5 class="text-center mb-4 text-success">Edit Absensi</h5>

    <form method="POST" action="{{ route('admin.attendances.update', $attendance->id) }}">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="user_id" class="form-label">Nama Karyawan</label>
            <select name="user_id" id="user_id" class="form-select @error('user_id') is-invalid @enderror">
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $attendance->user_id == $user->id ? 'selected' : '' }}>
                        {{ $user->name }}
                    </option>
                @endforeach
            </select>
            @error('user_id')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tanggal" class="form-label">Tanggal</label>
            <input type="date" name="tanggal" id="tanggal"
                   value="{{ $attendance->tanggal }}" class="form-control @error('tanggal') is-invalid @enderror">
            @error('tanggal')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <div class="row">
            <div class="col-md-6 mb-3">
                <label for="jam_masuk" class="form-label">Jam Masuk</label>
                <input type="time" name="jam_masuk" id="jam_masuk"
                       value="{{ $attendance->jam_masuk }}" class="form-control @error('jam_masuk') is-invalid @enderror">
                @error('jam_masuk')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>

            <div class="col-md-6 mb-3">
                <label for="jam_keluar" class="form-label">Jam Keluar</label>
                <input type="time" name="jam_keluar" id="jam_keluar"
                       value="{{ $attendance->jam_keluar }}" class="form-control @error('jam_keluar') is-invalid @enderror">
                @error('jam_keluar')
                    <div class="invalid-feedback">{{ $message }}</div>
                @enderror
            </div>
        </div>

        <div class="mb-3">
            <label for="keterangan" class="form-label">Keterangan</label>
            <select name="keterangan" id="keterangan"
                    class="form-select @error('keterangan') is-invalid @enderror">
                <option value="Hadir" {{ $attendance->keterangan == 'Hadir' ? 'selected' : '' }}>Hadir</option>
                <option value="Sakit" {{ $attendance->keterangan == 'Sakit' ? 'selected' : '' }}>Sakit</option>
                <option value="Izin" {{ $attendance->keterangan == 'Izin' ? 'selected' : '' }}>Izin</option>
                <option value="Cuti" {{ $attendance->keterangan == 'Cuti' ? 'selected' : '' }}>Cuti</option>
            </select>
            @error('keterangan')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success w-100">Update</button>
    </form>
</div>
@endsection
