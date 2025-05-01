<?php

namespace App\Imports;

use App\models\Settings\Holiday;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\ToModel;

class HolidayImport implements ToCollection

{
    private $count     =  0;
    private $notSaved  =  [];
    /**
    * @param array $row
    *
    * @return \Illuminate\Database\Eloquent\Model|null
    */

    public function collection(Collection $rows){
        foreach ($rows as $key=>$row){
           // dd($row);
            if ($key<>0) {
                $check = false;
                if (Holiday::where([
                    'title' => $row[0],
                    'date' => $row[5]
                ])->exists()) {
                    $check = true;

                }

              /*  if (Holiday::whereDate('date', '<=', $row[5])
                    ->whereDate('end_date', '>=', $row[6])
                    ->exists()) {
                    $check = true;
                }*/
                if (!$check) {
                    $holiday = new Holiday();
                    $holiday->title = $row[0];
                    $holiday->description = $row[1];
                    if ($row[2] == null) {
                        $holiday->teacher_all = 0;
                    } else {
                        $holiday->teacher_all = $row[2];
                    }
                    if ($row[3] == null) {
                        $holiday->student_all = 0;
                    } else {
                        $holiday->student_all = $row[3];
                    }
                    if ($row[4] == null) {
                        $holiday->staff_all = 0;
                    } else {
                        $holiday->staff_all = $row[4];
                    }
                    $holiday->date = $row[5];
                    $holiday->end_date = $row[6];
                   // dd($holiday);
                    $holiday->save();
                    ++$this->count;
                }
                else{
                    $this->notSaved[]  =  ++$key;
                }


            }
        }
    }
    public function getRowCount(): int{
        return $this->count;
    }

    public function getNotSavedCount(): array {
        return $this->notSaved;
    }
}
