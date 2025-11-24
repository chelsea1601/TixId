<?php

namespace App\Exports;

use App\Models\Promo;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;


class PromoExport implements FromCollection, WithHeadings, WithMapping
{
    private $key = 0;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        // menentukan data yang akan dimunculkan di excel
        return Promo::orderBy('created_at', 'DESC')->get();
    }

    // menentukan th
    public function headings(): array
    {
        return ['No', 'Kode Promo', 'Total Potongan'];
    }

    // menentukan td
    public function map($promo): array
    {
        return[
            // menambahkan $key diatas dari 1 dst
            ++$this->key,
            $promo->promo_code,
            $promo->discount . $promo->type
        ];
    }
}
