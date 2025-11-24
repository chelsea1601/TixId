<?php

namespace App\Exports;

use App\Models\Schedule;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class ScheduleExoprt implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // menentukan data yang akan dimunculkan di excel
        return Schedule::with(['cinema', 'movie'])
        ->orderBy('created_at', 'DESC')
        ->get();
    }

    // menentukan th
    public function headings(): array
    {
        return ['No', 'Nama Bioskop', 'Judul Film', 'Harga', 'Jadwal Tayangan'];
    }

    // menentukan td
    public function map($schedule): array
    {
        return[
            // menambahkan $key diatas dari 1 dst
            ++$this->key,
        // Mengakses nama melalui relasi cinema()
        $schedule->cinema->name ?? 'N/A',

        // Mengakses judul melalui relasi movie()
        $schedule->movie->title ?? 'N/A',

        $schedule->price ? 'Rp' . number_format($schedule->price, 0, ',','.'):'',
        $schedule->hours
        ];
    }
}
