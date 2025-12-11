<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AbsentController extends Controller
{
    public function index()
    {
        $absents = Attendance::where('user_id', Auth::id())->get();
        return view('user.absent.index', compact('absents'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'keterangan' => 'required',
            'alasan' => 'nullable',
        ]);

        Attendance::create([
            'user_id' => Auth::id(),
            'keterangan' => $request->keterangan,
            'alasan' => $request->alasan,
            'tanggal' => now()->toDateString(),
            'jam_masuk' => now()->toTimeString(),
        ]);

        return redirect()->route('user.absents.index')->with('success', 'Absen masuk berhasil!');
    }

    public function checkout()
    {
        $absen = Attendance::where('user_id', Auth::id())
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        if (!$absen) {
            return redirect()->route('user.absents.index')->with('error', 'Kamu belum absen masuk!');
        }

        if ($absen->jam_keluar) {
            return redirect()->route('user.absents.index')->with('error', 'Kamu sudah absen pulang!');
        }

        $absen->update([
            'jam_keluar' => now()->toTimeString()
        ]);

        return redirect()->route('user.absents.index')->with('success', 'Absen pulang berhasil!');
    }

    public function create()
    {
        return view('user.absent.create');
    }
}
