{{-- @extends('templates.app')

@section('content')
    <div class="w-75 d-block mx-auto my-5 p-4">
        <h5 class="text-center mb-3">Buat Data Karyawan</h5>
        <form method="POST" action="{{route('admin.users.store')}}">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Nama Lengkap</label>
                <input type="text" name="name" id="name" class="form-control @error('name') is-invalid @enderror">
                @error('name')
                     <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input name="email" id="email" rows="5" class="form-control @error('email') is-invalid @enderror"></input>
                @error('email')
                <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                {{-- $user mengambil data user yg akan diedit, dr controller edit bagian compact. dimunculkan di input
                dengan value="" dan textarea di tengah2 penutup </textarea> --}}
                {{-- <select name="keterangan" id="keterangan" class="form-select @error('keterangan') is-invalid @enderror">
                    <option value="">-- Pilih Keterangan --</option>
                    <option value="Hadir" >Hadir</option>
                    <option value="sakit" >Sakit</option>
                    <option value="izin" >Izin</option>
                    <option value="cuti" >Cuti</option>
                </select>
                @error('keterangan')
                <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <div class="mb-3">
                <label for="password" class="form-label">Password</label>
                <input name="password" id="password" rows="5" class="form-control @error('password') is-invalid @enderror"></input>
                @error('password')
                <small class="text-danger">{{$message}}</small>
                @enderror
            </div>
            <button type="submit" class="btn btn-primary">Buat</button>
        </form>
    </div>
@endsection  --}}
