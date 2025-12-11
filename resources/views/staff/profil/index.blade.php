{{-- @extends('templates.app')

@section('content')
<div class="container mt-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Profil Saya</h5>
                </div>

                <div class="card-body">
                    @if(session('success'))
                        <div class="alert alert-success">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('staff.profils.update',  Auth::user()->id) }}">
                        @csrf
                        @method('PUT')

                        <div class="mb-3">
                            <label class="form-label">Nama</label>
                            <input type="text"
                                   name="nama"
                                   class="form-control"
                                   value="{{ $profil->nama ?? Auth::user()->name }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email"
                                   name="email"
                                   class="form-control"
                                   value="{{ $profil->email ?? Auth::user()->email }}"
                                   required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Status</label>
                            <input type="text"
                                   class="form-control"
                                   value="{{ $profil->status ?? 'Aktif' }}"
                                   disabled
                                   readonly>
                        </div>

                        <div class="d-grid">
                            <button type="submit" class="btn btn-primary">Update Profil</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection --}}
