<?php

namespace App\Http\Controllers;

use App\Models\SalaryTransaction;
use App\Models\Salary;
use Illuminate\Http\Request;

class SalaryTransactionController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $transactions = SalaryTransaction::where('user_id', auth()->id())->get();
        return view('user.transactions.index', compact('transactions'));
    }

    public function show($id)
    {
        $t = SalaryTransaction::with('salary', 'user')->findOrFail($id);

        if ($t->user_id != auth()->id()) {
            abort(403);
        }

        return view('user.transactions.show', compact('t'));
    }



    // public function cairkan($id)
    // {
    //     $salary = Salary::with(['allowances', 'deductions'])->findOrFail($id);

    //     $gaji_pokok     = $salary->basic_salary;
    //     $tunjangan_bpjs = $salary->allowances->sum('amount');
    //     $potongan       = $salary->deductions->sum('amount');
    //     $total_gaji     = $gaji_pokok + $tunjangan_bpjs - $potongan;

    //     $salary->update([
    //         'status' => 'paid'
    //     ]);

    //     SalaryTransaction::create([
    //         'salary_id'      => $salary->id,
    //         'user_id'        => $salary->user_id,
    //         'gaji_pokok'     => $gaji_pokok,
    //         'tunjangan_bpjs' => $tunjangan_bpjs,
    //         'potongan'       => $potongan,
    //         'total'          => $total_gaji,
    //         'status'         => 'paid',
    //         'paid_at'        => now(),
    //     ]);

    //     return back()->with('success', 'Gaji berhasil dicairkan!');
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SalaryTransaction $salaryTransaction)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SalaryTransaction $salaryTransaction)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SalaryTransaction $salaryTransaction)
    {
        //
    }
}
