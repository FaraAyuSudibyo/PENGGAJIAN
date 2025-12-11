<?php

namespace App\Http\Controllers;

use App\Models\SalaryTransaction;
use App\Models\Salary;
use App\Models\User;
use App\Models\Attendance;
use Illuminate\Http\Request;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\SalaryExport;
use Barryvdh\DomPDF\Facade\Pdf;

class SalaryController extends Controller
{
    public function index()
    {
        $salaries = Salary::with('user')->orderBy('id', 'DESC')->get();
        return view('admin.salary.index', compact('salaries'));
    }

    public function create()
    {

        $bulanSekarang = now()->format('Y-m');

        $users = User::whereNotIn('id', function ($q) use ($bulanSekarang) {
            $q->select('user_id')->from('salaries')->where('bulan', $bulanSekarang);
        })->get();

        return view('admin.salary.create', compact('users', 'bulanSekarang'));

    }

    public function store(Request $request)
{
    $request->validate([
        'user_id' => 'required',
        'gaji_pokok' => 'required|numeric',
        'tunjangan_bpjs' => 'required|numeric',
    ]);

    $bulan = now()->format('Y-m');

    if (Salary::where('user_id', $request->user_id)->where('bulan', $bulan)->exists()) {
        return redirect()->back()->with('error', 'Gaji untuk karyawan ini pada bulan ini sudah ditambahkan.');
    }

    // hitung jumlah izin + sakit di bulan ini
    $att = Attendance::where('user_id', $request->user_id)
        ->whereMonth('created_at', now()->month)
        ->whereYear('created_at', now()->year)
        ->whereIn('keterangan', ['izin', 'sakit'])
        ->count();

    $potongan = $att * 50000;
    $total = $request->gaji_pokok + $request->tunjangan_bpjs - $potongan;

    // simpan salary
    $salary = Salary::create([
        'user_id' => $request->user_id,
        'bulan' => $bulan,
        'gaji_pokok' => $request->gaji_pokok,
        'tunjangan_bpjs' => $request->tunjangan_bpjs,
        'potongan' => $potongan,
        'total' => $total,
        'status' => 'approved'   // sudah otomatis disetujui
    ]);

    // buat salary transaction
    SalaryTransaction::create([
        'salary_id'      => $salary->id,
        'user_id'        => $request->user_id,
        'gaji_pokok'     => $salary->gaji_pokok,
        'tunjangan_bpjs' => $salary->tunjangan_bpjs,
        'potongan'       => $salary->potongan,
        'total'          => $salary->total,
        'status'         => 'paid',
        'paid_at'        => now(),
    ]);

    return redirect()->route('admin.salarys.index')->with('success', 'Gaji berhasil ditambahkan');
}


    public function edit($id)
    {
        $salary = Salary::findOrFail($id);
        $users = User::all();
        return view('admin.salary.edit', compact('salary', 'users'));
    }

    public function update(Request $request, $id)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
            'bulan' => 'required',
            'gaji_pokok' => 'required|numeric',
            'tunjangan_bpjs' => 'required|numeric',
        ]);

        $salary = Salary::findOrFail($id);

        // Hitung ulang total
        $total = $request->gaji_pokok + $request->tunjangan_bpjs - $salary->potongan;

        $salary->update([
            'user_id'        => $request->user_id,
            'bulan'          => $request->bulan,
            'gaji_pokok'     => $request->gaji_pokok,
            'tunjangan_bpjs' => $request->tunjangan_bpjs,
            'total'          => $total,
        ]);

        // Cari apakah transaksi sudah ada
        $transaction = SalaryTransaction::where('salary_id', $salary->id)->first();

        if ($transaction) {
            // update transaksi
            $transaction->update([
                'gaji_pokok'     => $salary->gaji_pokok,
                'tunjangan_bpjs' => $salary->tunjangan_bpjs,
                'potongan'       => $salary->potongan,
                'total'          => $salary->total,
            ]);
        } else {
            // jika belum ada, buat baru
            SalaryTransaction::create([
                'salary_id'      => $salary->id,
                'user_id'        => $salary->user_id,
                'gaji_pokok'     => $salary->gaji_pokok,
                'tunjangan_bpjs' => $salary->tunjangan_bpjs,
                'potongan'       => $salary->potongan,
                'total'          => $salary->total,
                'status'         => 'paid',
                'paid_at'        => now(),
            ]);
        }

        return redirect()->route('admin.salarys.index')->with('success', 'Data gaji berhasil diperbarui!');
    }

   public function chart()
    {
        $data = Salary::selectRaw("bulan, SUM(total) as total")
            ->groupBy('bulan')
            ->orderBy('bulan', 'ASC')
            ->get();

        return response()->json([
            'labels' => $data->pluck('bulan'),
            'data' => $data->pluck('total')
        ]);
    }

    public function exportPdf($id)
    {
        $salary = Salary::with('user')->findOrFail($id);

        $pdf = Pdf::loadView('admin.salary.pdf', [
            'salary' => $salary
        ]);

        $fileName = 'gaji karyawan-' . $salary->id . '.pdf';

        return $pdf->download($fileName);
    }




    public function destroy($id)
    {
        Salary::findOrFail($id)->delete();
        return redirect()->route('admin.salarys.index')->with('success', 'Data gaji berhasil dihapus!');
    }

    public function export()
    {
        return Excel::download(new SalaryExport, 'gaji-karyawan.xlsx');
    }

    public function trash()
    {
        $salaries = Salary::onlyTrashed()->get();
        return view('admin.salary.trash', compact('salaries'));
    }

    public function restore($id)
    {
        Salary::onlyTrashed()->find($id)->restore();
        return redirect()->route('admin.salarys.index')->with('success', 'Berhasil mengembalikan data!');
    }

    public function deletePermanent($id)
    {
        Salary::onlyTrashed()->find($id)->forceDelete();
        return redirect()->back()->with('success', 'Berhasil menghapus data seutuhnya!');
    }
}


