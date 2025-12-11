<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Salary;
use App\Models\User;

class DashboardController extends Controller
{
    public function index()
    {
        $salaryByMonth = Salary::selectRaw('MONTH(created_at) as bulan, SUM(total) as total')
            ->groupByRaw('MONTH(created_at)')
            ->orderByRaw('MONTH(created_at) ASC')
            ->get();

        return view('admin.dashboard', [
            'totalKaryawan' => User::where('role', 'karyawan')->count(),
            'totalGaji' => Salary::sum('total'),
            'pending' => Salary::where('status', 'pending')->count(),
            'approved' => Salary::where('status', 'approved')->count(),
            'belum' => Salary::where('status', 'belum')->count(),
            'riwayat' => Salary::latest()->take(5)->get(),

            // grafik
            'bulan' => $salaryByMonth->pluck('bulan'),
            'totalPerBulan' => $salaryByMonth->pluck('total'),
        ]);
    }
}
