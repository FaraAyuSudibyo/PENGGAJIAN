<?php

namespace App\Exports;

use App\Models\Attendance;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Carbon\Carbon;

class AttendanceExport implements FromCollection, WithHeadings, WithMapping
{
    /**
    * @return \Illuminate\Support\Collection
    */
    private $rowNumber = 0;

    public function collection()
    {

        return Attendance::all();
    }

    public function headings(): array
    {

        return ['No','user_id', 'tanggal', 'jam masuk', 'jam keluar', 'Keterangan'];
    }

    public function map ($attendance): array
    {
        return [
            ++$this->rowNumber,
            $attendance->user_id,
            $attendance->tanggal,
            $attendance->jam_masuk,
            $attendance->jam_keluar,
            $attendance->keterangan,
            Carbon::parse($attendance->created_at)->format('d-m-Y'),
        ];
    }
}
