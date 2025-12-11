<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\User;
use App\Models\Salary;
use Illuminate\Http\Request;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\AttendanceExport;
use Carbon\Carbon;
use Yajra\DataTables\Facades\DataTables;

class AttendanceController extends Controller
{
    public function index()
    {
        $attendances = Attendance::with('user')->get();
        return view('admin.attendance.index', compact('attendances'));
    }

    public function create()
    {
        $users = User::all();
        return view('admin.attendance.create', compact('users'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
            'keterangan' => 'required|in:Hadir,Sakit,Izin,Cuti,Alpha',
        ]);

        $attendance = Attendance::create([
            'user_id' => $request->user_id,
            'tanggal' => $request->tanggal,
            'jam_masuk' => $request->jam_masuk,
            'jam_keluar' => $request->jam_keluar,
            'keterangan' => $request->keterangan,
        ]);

        $bulan = Carbon::parse($request->tanggal)->format('Y-m');
        $gajiHarian = 100000;
        $tunjanganBPJS = 200000;
        $tunjanganTHR  = 300000;

        $salary = Salary::firstOrCreate([
            'user_id' => $request->user_id,
            'bulan' => $bulan
        ], [
            'gaji_pokok' => 0,
            'tunjangan_bpjs' => $tunjanganBPJS,
            'tunjangan_thr' => $tunjanganTHR,
            'potongan' => 0,
            'total' => 0,
            'status' => 'pending'
        ]);

        if ($attendance->keterangan == 'Hadir') {
            $salary->gaji_pokok += $gajiHarian;
        } elseif ($attendance->keterangan == 'Izin') {
            $salary->potongan += ($gajiHarian * 0.5);
        } elseif ($attendance->keterangan == 'Alpha') {
            $salary->potongan += $gajiHarian;
        }

        $salary->total = ($salary->gaji_pokok + $salary->tunjangan_bpjs + $salary->tunjangan_thr) - $salary->potongan;
        $salary->save();

        return redirect()->route('admin.attendances.index')->with('success', 'Data absensi berhasil ditambahkan!');
    }

    public function edit($id)
    {
        $attendance = Attendance::findOrFail($id);
        $users = User::all();
        return view('admin.attendance.edit', compact('attendance', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'tanggal' => 'required|date',
            'jam_masuk' => 'required',
            'jam_keluar' => 'required',
            'keterangan' => 'required|in:Hadir,Sakit,Izin,Cuti,Alpha',
        ]);

        $attendance = Attendance::findOrFail($id);
        $attendance->update($request->all());

        return redirect()->route('admin.attendances.index')->with('success', 'Data absensi berhasil diperbarui!');
    }

    public function destroy($id)
    {
        Attendance::findOrFail($id)->delete();
        return redirect()->route('admin.attendances.index')->with('success', 'Data absensi berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new AttendanceExport, 'kehadiran-karyawan.xlsx');
    }

    public function trash()
    {
        $attendanceTrash = Attendance::onlyTrashed()->get();
        return view('admin.attendance.trash', compact('attendanceTrash'));
    }

    public function restore($id)
    {
        Attendance::onlyTrashed()->find($id)->restore();
        return redirect()->route('admin.attendances.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        Attendance::onlyTrashed()->find($id)->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data seutuhnya!');
    }
}
