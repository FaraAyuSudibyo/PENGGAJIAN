@extends('templates.app')

@section('content')
<div class="w-75 d-block mx-auto my-5 p-4">
    <h5 class="text-center mb-3">Edit Data Gaji</h5>

    <form method="POST" action="{{ route('admin.salarys.update', $salary->id) }}">
        @csrf
        @method('PUT')

        {{-- Nama tidak boleh diubah, jadi readonly --}}
        <div class="mb-3">
            <label class="form-label">Nama Karyawan</label>
            <input type="text" class="form-control" value="{{ $salary->user->name }}" readonly>
            <input type="hidden" name="user_id" value="{{ $salary->user->id }}">
        </div>

        <div class="mb-3">
            <label for="bulan" class="form-label">Bulan</label>
            <input type="text" name="bulan" id="bulan"
                class="form-control @error('bulan') is-invalid @enderror"
                value="{{ $salary->bulan }}">
            @error('bulan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="gaji_pokok" class="form-label">Gaji Pokok</label>
            <input type="number" name="gaji_pokok" id="gaji_pokok"
                class="form-control @error('gaji_pokok') is-invalid @enderror"
                value="{{ $salary->gaji_pokok }}">
            @error('gaji_pokok')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="tunjangan_bpjs" class="form-label">Tunjangan (BPJS)</label>
            <input type="number" name="tunjangan_bpjs" id="tunjangan_bpjs"
                class="form-control @error('tunjangan_bpjs') is-invalid @enderror"
                value="{{ $salary->tunjangan_bpjs }}">
            @error('tunjangan_bpjs')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>

        <div class="mb-3">
            <label for="potongan" class="form-label">Potongan</label>
            <input type="number" name="potongan" id="potongan"
                class="form-control @error('potongan') is-invalid @enderror"
                value="{{ $salary->potongan }}">
            @error('potongan')
                <small class="text-danger">{{ $message }}</small>
            @enderror
        </div>
        {{-- ============ AUTO HITUNG GAJI ============ --}}
        <script>
            function hitungTotal() {
                let pokok = Number(document.getElementById("gaji_pokok").value) || 0;
                let tnj = Number(document.getElementById("tunjangan_bpjs").value) || 0;
                let pot = Number(document.getElementById("potongan").value) || 0;
                document.getElementById("total").value = pokok + tnj - pot;
            }

            ["gaji_pokok", "tunjangan_bpjs", "potongan"].forEach(id => {
                document.getElementById(id).addEventListener("input", hitungTotal);
            });

            hitungTotal();
        </script>
        <button type="submit" class="btn btn-primary w-100">Simpan Perubahan</button>
        @endsection
    </form>
</div>

