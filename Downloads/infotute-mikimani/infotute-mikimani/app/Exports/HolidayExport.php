<?php

namespace App\Exports;

use App\models\Settings\Holiday;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class HolidayExport implements FromCollection, WithHeadings {
    protected $type;
    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($type)
    {
        $this->type = $type;
    }
    public function collection()
    {
        if ($this->type=="sample"){
         //   dd('sample');
            $holiday  = [];
            $holiday[1] = [
                "title" => "Buddha Purnima",
                "description" => "Holiday",
                "teacher" => 1,
                "student" => 1,
                "staff" => null,
                "date" => "2022-05-16",
                "end_date" => null
            ];
            $holiday[2] = [
                "title" => "Buddha Purnima",
                "description" => "Holiday",
                "teacher" => 1,
                "student" => null,
                "staff" => null,
                "date" => "2022-05-16",
                "end_date" => null
            ];


           // dd($holy);
            return  collect($holiday);
        }
        else {
           // dd('ssss');
            $holiday = Holiday::all('title', 'description', 'teacher','student','staff', 'date', 'end_date');
           // dd($holiday);
            return $holiday;
        }
    }
    public function headings(): array{
        $myHeaders  =  ['title','description','teacher','student','staff','date','end_date'];

        return $myHeaders;
    }
}
