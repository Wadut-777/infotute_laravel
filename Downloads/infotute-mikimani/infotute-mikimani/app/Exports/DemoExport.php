<?php

namespace App\Exports;

use App\models\Hostel\Hostel;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\FromArray;

class DemoExport implements FromCollection{

    public function collection()
    {
        return Hostel::all();
    }
}
