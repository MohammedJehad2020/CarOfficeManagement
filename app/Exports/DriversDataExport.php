<?php

namespace App\Exports;

use App\Models\Driver;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class DriversDataExport implements FromCollection, WithHeadings
{
    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {
        return Driver::select("id", "name", "mobile")->get();
    }

    public function headings(): array
    {
        return[
            "Id",
            "Name",
            "Email"
        ];
      
    }
}
