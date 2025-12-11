@extends('templates.app')

@section('content')
    <style>
        .profile-card {
            background: #ffffff;
            padding: 35px;
            border-radius: 18px;
            box-shadow: 0 8px 25px rgba(0, 0, 0, 0.08);
            transition: 0.3s;
        }

        .profile-card:hover {
            box-shadow: 0 12px 35px rgba(0, 0, 0, 0.12);
        }

        .profile-image {
            width: 170px;
            height: 170px;
            border-radius: 50%;
            object-fit: cover;
            border: 4px solid #1976d2;
            background: #e9f3ff;
        }

        .btn-blue {
            background: #1976d2;
            color: white;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-blue:hover {
            background: #0c57a4;
            color: white;
        }

        .input-blue:focus {
            border-color: #1976d2 !important;
            box-shadow: 0 0 0 0.15rem rgba(25, 118, 210, 0.25) !important;
        }

        label {
            font-weight: 600;
            color: #0b3879;
        }
    </style>

    <div class="container mt-5" style="max-width: 900px;">
        <h3 class="text-center mb-4" style="font-weight:700; color:#0b3879;">Edit Profile</h3>

        @if (Session::get('success'))
            <div class="alert alert-success">{{ Session::get('success') }}</div>
        @endif

        <div class="profile-card d-flex gap-5 align-items-start flex-wrap">

            {{-- Foto Profil
            <div class="text-center" style="width:250px;">

                <form action="{{ route('admin.profils.updateFoto', $user->id) }}" method="POST"
                    enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    <img src="{{ asset('storage/' . $user->foto_profil) }}" class="profile-image mb-3">
                    <input type="file" class="form-control mb-2" name="foto_profil">
                    <button type="submit" class="btn btn-blue w-100 btn-sm">Ganti Foto</button>
                </form>
            </div> --}}

            {{-- Input Form --}}
            <div class=".fill-flex">
                <form action="{{ route('admin.profils.update', $user->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="text-center" style="width:250px;">
                    <img src="{{ asset('storage/' . $user->foto_profil) }}" class="profile-image mb-3">
                    <input type="file" class="form-control mb-2 @error('foto_profil') is-invalid @enderror" name="foto_profil">
                    </div>

                    <button  type="submit" class="btn btn-blue w-100 mt-2">Save Changes</button>
                </form>
            </div>
        </div>
    </div>
@endsection
