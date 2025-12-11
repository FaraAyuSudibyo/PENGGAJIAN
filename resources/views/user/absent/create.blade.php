@extends('templates.app')

@section('content')
<div class="container py-4">
    <div class="card shadow-lg border-0 rounded-4">
        <div class="card-header text-white fw-bold" style="background:#252548;">
            Form Absen Karyawan
        </div>

        <div class="card-body">
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif

            <form action="{{ route('user.absents.store') }}" method="POST">
                @csrf

                <div class="mb-3">
                    <label class="form-label fw-semibold">Nama Karyawan</label>
                    <input type="text" class="form-control shadow-sm" value="{{ Auth::user()->name }}" readonly>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Keterangan Absen</label>
                    <select name="keterangan" class="form-control shadow-sm" required>
                        <option value="">-- Pilih --</option>
                        <option value="Hadir">Hadir</option>
                        <option value="Sakit">Sakit</option>
                        <option value="Izin">Izin</option>
                        <option value="Alpa">Alpa</option>
                        <option value="WFH">WFH</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Alasan (Jika Ada)</label>
                    <textarea name="alasan" class="form-control shadow-sm" rows="3"></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Tanggal & Jam</label>
                    <input type="text" class="form-control shadow-sm" value="{{ now()->setTimezone('Asia/Jakarta')->format('d M Y - H:i:s') }}" readonly>
                </div>

                <button type="submit" class="btn text-white fw-bold w-100 shadow-sm" style="background:#4B49AC;">
                    Simpan Absen
                </button>
            </form>
        </div>
    </div>
</div>
@endsection
