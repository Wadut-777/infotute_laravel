<?php

namespace App\Exports;

use App\Login;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\ClassSchedule\TimeSetPeriod;
use App\models\SchoolStructure\SchoolRoom;
use App\models\Section;
use App\models\Subject;
use App\models\subject\SubjectCategory;
use App\Services\MyHelper;
use Carbon\Carbon;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class ExportClassSchedule implements FromCollection, WithHeadings
{
    protected $section_id;
    protected $date;

    /**
    * @return \Illuminate\Support\Collection
    */
    public function __construct($type,$section_id,$date)
    {
        $this->type = $type;
        $this->section_id = $section_id;
        $this->date = $date;
    }
    public function collection()
    {
        if ($this->type=="sample") {
            $array = [];

            $arr['date'] = Carbon::today()->format('d/m/Y');
            $arr['teacher_unique_id'] = "5846";
            $arr['teacher_name'] = "HASANUL AHMED";
            $arr['subject_code'] = "ENG-I";
            $arr['subject_type'] = "Core";
            $arr['category'] = "SpkENG";
            $arr['period_name'] = "p4";
            $arr['period_type'] = "current_day";
            $arr['room_no'] = "102";


            $array[] = $arr;
            // dd($array);

            return collect($array);
        }
        else{
        //  dd($this->section_id);
            $section = Section::where([
                'id' => $this->section_id
            ])->first();
        //dd($section);
            $start  =   Carbon::parse($this->date)->startOfWeek();
        //dd(Carbon::parse($this->date)->startOfWeek(),Carbon::parse($this->date)->endOfWeek()->subDay('1'));
            $end    =  Carbon::parse($this->date)->endOfWeek()->subDay('1');
            $dateAbiIterate  =  Carbon::parse($this->date)->startOfWeek();
            $diff_start_end =   $start->diffInDays($end)+1;
            $dayDate  =  [];
            $array=[];
            for($i=0;$i<$diff_start_end;$i++){
                $dayDate[]  =  [Carbon::parse($dateAbiIterate)->format('l'),$dateAbiIterate->format('d-m-Y')];
                $dateAbiIterate->addDay('1');
                $holiday  =   MyHelper::checkHoliday($dayDate[$i][1]);
                dd($dayDate[$i][1]==$dateAbiIterate);
                if($dayDate[$i][1]==$this->date){
                    dd('aaaaaaaa');

                }
            }
            $start->format('Y-m-d');
            $end->format('Y-m-d');
            $time_table  = SectionTimeTable::whereBetween('date',[$start,$end])
                ->where('section_id',$section->id)
                ->orderBy('date', "ASC")
                ->select('date','teacher_id','subject_id','period_id','room_id','category_id')
                ->get();
            //   dd($time_table);

            foreach ($time_table as $key=>$table){
                //dd($table->teacher_id);
                $login =  Login::where([
                    'user_type' => 'teacher',
                    'user_id' =>  $table->teacher_id
                ])->first();
                $subject = Subject::where([
                    'id' => $table->subject_id
                ])->first();
                $Teachers =  MyHelper::singleUserDetail($table->teacher_id,"teacher");
                $room = SchoolRoom::where([
                    'id' => $table->room_id
                ])->first();
                $period = TimeSetPeriod::where([
                    'id' => $table->period_id
                ])->first();
                if($table->category_id!=null){
                    $category = SubjectCategory::where([
                        'id' => $table->category_id
                    ])->first();
                    $time_table[$key]->category_id  =  $category->category_short_code;
                  //  dd($time_table);
                }

              //  dd($category);

                $time_table[$key]->teacher_id  =   $login->unique_id;
                $time_table[$key]->teacher_name  =   $Teachers['first_name'].' '.$Teachers['last_name'];
                $time_table[$key]->subject_id  =   $subject->code;
                $time_table[$key]->subject_type  =   $subject->subject_type;
                $time_table[$key]->period_id  =   $period->period_name;
                $time_table[$key]->room_id  =  $room->room_number ;


                $arr['date']=$table->date;
                $arr['teacher_unique_id']=$login->unique_id;
                $arr['teacher_name']=$Teachers['first_name'].' '.$Teachers['last_name'];
                $arr['subject_code']=$subject->code;
                $arr['subject_type']=$subject->subject_type;
                if($table->category_id!=null) {
                    $arr['category'] = $category->category_short_code;
                }
                else{
                    $arr['category'] = "";
                }

                $arr['period_name']=$period->period_name;
                $arr['period_type']="current_day";
                $arr['room_no']=$room->room_number;

                $array[]=$arr;
            }
          //  dd($array);
            return collect($array);
        }
    }
    public function headings(): array{

        $myHeaders  =  ['date','teacher_unique_id','teacher_name','subject_code','subject_type','category','period_name','period_type','room_no'];


        return $myHeaders;
    }
}
