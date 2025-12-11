<?php

namespace App\Exports;

use App\Models\Salary;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class SalaryExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $rowNumber = 0;
    public function collection()
    {
        return Salary::all();
    }

   public function headings(): array
    {

        return ['No','user_id', 'bulan', 'gaji pokok', 'tunjangan', 'potongan', 'total gaji'];
    }

    public function map ($salary): array
    {
        return [
            ++$this->rowNumber,
            $salary->user_id,
            $salary->bulan,
            $salary->gaji_pokok,
            $salary->tunjangan_bpjs,
            $salary->potongan,
            $salary->total,
            Carbon::parse($salary->created_at)->format('d-m-Y'),
        ];
    }
}
