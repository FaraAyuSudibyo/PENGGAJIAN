{{-- @extends('templates.app')

@section('content')
        <div class="container mt-5">
                @if (Session::get('success'))
                    <div class="alert alert-success">{{Session::get('success')}}</div>
                @endif
                <h5 class="mt-3">Data Karyawan</h5>
                    <table class="table table-boarder">
                        <tr>
                            <th>No</th>
                            <th>Nama Karyawan</th>
                            <th>Jumlah Hadir</th>
                            <th>Gaji (Rp)</th>
                            <th>Keterangan</th>
                        </tr>
                    </table>
                    <tbody>
                        @forelse ($salarys as $index => $salary)
                            <tr>
                                <td>{{ $index + 1 }}</td>
                                <td>{{ $salary->user->name }}</td>
                                <td>{{ $salary->jumlah_hadir }}</td>
                                <td>{{ number_format($salary->gaji, 0, ',', '.') }}</td>
                                <td>
                                    @if ($salary->jumlah_hadir >= 20)
                                        <span class="badge bg-success">Rajin</span>
                                    @elseif ($salary->jumlah_hadir >= 10)
                                        <span class="badge bg-warning text-dark">Cukup</span>
                                    @else
                                        <span class="badge bg-danger">Kurang</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-muted display-flex">Belum ada data gaji untuk bulan ini</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection --}}
