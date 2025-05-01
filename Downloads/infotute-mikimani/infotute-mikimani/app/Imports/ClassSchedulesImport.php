<?php

namespace App\Imports;

use App\models\subject\SubjectCategory;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Illuminate\Support\Facades\Validator;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use App\models\ClassSchedule\SectionTimeTable;
use App\models\AcademicProcess\AcademicSession;


class ClassSchedulesImport implements ToCollection, WithHeadingRow
{
    public $data_success;
    public $data_fail;
    public $data_fail_date;

    public function __construct($class, $section, $date, $session_id)
    {
        $this->class = $class;
        $this->section = $section;
        $this->date = $date;
        $this->session_id = $session_id;
    }

    /**
     * @param Collection $collection
     */
    public function collection(Collection $rows)
    {
      //  dd($rows);
        $this->data_fail = null;
        $this->data_fail_date = null;

        foreach ($rows as $key => $row) {
          //  dd($row);
            $validator_row = Validator::make($row->all(), [
                'date' => 'required|integer',
                'teacher_unique_id' => 'required|integer',
                'teacher_name' => 'required',
                'subject_code' => 'required',
                'subject_type' => 'required',
                'period_name' => 'required',
                'period_type' => 'required',
                'room_no' => 'required',
            ]);

            $count_error = count(collect($validator_row->errors()));


            if ($validator_row->fails() || $count_error != 0) {
                $row_nos[]   = $key + 2;

                $this->data_fail =  $row_nos;
            }


            $check_date_format = $row['date'];
          //  dd($check_date_format);
            $miliseconds = ($check_date_format - (25567 + 2)) * 86400 * 1000;
            //dd($miliseconds);

            $seconds = $miliseconds / 1000;
            $convert_date = date("Y-m-d", $seconds); //2018-11-03
            //dump($convert_date);

            $currentSession =   AcademicSession::findOrFail($this->session_id, ['start_date', 'end_date']);
            $day = Carbon::createFromFormat('Y-m-d', $convert_date)->format('l');

            if ($day == 'Sunday') {
                //dd('Sunday');
                $validator_row->errors()->add('day', 'Sunday');
                $count_error = count(collect($validator_row->errors()));

                if ($validator_row->fails() || $count_error != 0) {
                    $row_nos[]   = $key + 2 . " Sunday";

                    $this->data_fail =  $row_nos;
                }
            } else {

                //Subject Check

                $subject_id = DB::table("subjects")
                    ->where([
                        ["code", $row['subject_code']],
                        ["subject_type", $row['subject_type']],
                        ["status", "active"]
                    ])
                    ->first();

                //dump("Subject ID");
                //dd($subject_id);

                if ($subject_id == null) {
                    //dd("Check Subject and Subject Type");
                    $validator_row->errors()->add('Check Subject and Subject Type', 'Check Subject and Subject Type');
                    $count_error = count(collect($validator_row->errors()));

                    if ($validator_row->fails() || $count_error != 0) {
                        $row_nos[]   = $key + 2 . " Subject_id";

                        $this->data_fail =  $row_nos;
                    }
                } else {

                    $teacher_id = DB::table('logins')
                        ->where([
                            ['unique_id', $row['teacher_unique_id']],
                            ['user_type', 'teacher'],
                            ['deleted_at', null]
                        ])
                        ->first();

                    $category  =  DB::table('subject_categories')
                        ->where([
                            'category_short_code' => $row['category']
                        ])->first();

                    // dump("Teacher ID");
                    // dump($category);

                    if ($teacher_id == null) {
                        //dd("check Teacher ID");
                        $validator_row->errors()->add('check Teacher ID', 'check Teacher ID');
                        $count_error = count(collect($validator_row->errors()));

                        if ($validator_row->fails() || $count_error != 0) {
                            $row_nos[]   = $key + 2 . " Teacher_id";

                            $this->data_fail =  $row_nos;
                        }
                    } else {


                        $check_teacher_subject_capable = DB::table("teacher_subject_capables")
                            ->where([
                                ["teacher_id", $teacher_id->user_id],
                                ["class_id", $this->class],
                                ["subject_id", $subject_id->id],
                                ['deleted_at', null]
                            ])
                            ->first();
                        // dump("Teacher ID");
                        // dump($check_teacher_subject_capable);


                        if ($check_teacher_subject_capable == null) {
                            //dd("Check Teacher Subject Capables");
                            $validator_row->errors()->add('Check Teacher Subject Capables', 'Check Teacher Subject Capables');
                            $count_error = count(collect($validator_row->errors()));

                            if ($validator_row->fails() || $count_error != 0) {
                                $row_nos[]   = $key + 2 . " teacher_capables";

                                $this->data_fail =  $row_nos;
                            }
                        } else {


                            $period_id = DB::table("time_set_periods as tsp")
                                ->join("time_sets as ts", 'tsp.time_set_id', '=', 'ts.id')
                                ->join("section_time_sets as sts", 'ts.id', '=', 'sts.time_sets_id')
                                ->where([
                                    ["sts.section_id", $this->section],
                                    ["tsp.period_name", trim($row['period_name'])],
                                    ['ts.acc_session_id', '=', $this->session_id],
                                    ['tsp.deleted_at', null],
                                    ['ts.deleted_at', null],
                                    ['sts.deleted_at', null]
                                ])
                                ->select("tsp.id", "tsp.period_name", "sts.section_id", "sts.time_sets_id", "ts.acc_session_id", "tsp.start_time", "tsp.end_time")
                                ->first();
                            // dump("Period ID");
                            // dump($period_id);

                            if ($period_id == null) {
                                // dd("Period Not found");
                                $validator_row->errors()->add('Period Not found', 'Period Not found');
                                $count_error = count(collect($validator_row->errors()));

                                if ($validator_row->fails() || $count_error != 0) {
                                    $row_nos[]   = $key + 2 . " Period Name";

                                    $this->data_fail =  $row_nos;
                                }
                            }
                            else {

                                $check_room = DB::table("school_rooms")
                                    ->where("room_number", $row['room_no'])
                                    ->first();


                           //      dd($check_room);

                                if ($check_room == null) {
                                    //dd("Room Not found");
                                    $validator_row->errors()->add('Room Not found', 'Room Not found');
                                    $count_error = count(collect($validator_row->errors()));
                                    if ($validator_row->fails() || $count_error != 0) {
                                        $row_nos[]   = $key + 2 . " Room No";

                                        $this->data_fail =  $row_nos;
                                    }
                                } else {

                                    $check_room_available_for_that_period = DB::table('section_time_tables')
                                        ->where([
                                            //['section_id', $this->section],
                                            ['date', $convert_date],
                                            ['period_id', $period_id->id],
                                            // ['teacher_id', $teacher_id->user_id],
                                            // ['subject_id', $subject_id->id],
                                            ['room_id', $check_room->id],
                                            ['deleted_at', null]
                                        ])
                                        ->first();

                                    //dump($check_room_available_for_that_period);

                                    //dd($check_room_available_for_that_period);

                                    $check_data_available = DB::table('section_time_tables')
                                    ->where([['section_id', $this->section],
                                    ['day', $day],
                                    ['date', $convert_date],
                                    ['period_id', $period_id->id],
                                    ['teacher_id', $teacher_id->user_id],
                                    ['room_id', $check_room->id],
                                    ['deleted_at', null],
                                    ['status', 'active']])
                                    ->first();
                                    if($check_data_available)
                                    {
                                        $data_success[] =  "Data Already Available";
                                    //    dd($data_success);
                                        $this->data_success = $data_success;
                                    }
                                    else
                                    {
//dd('aaaaaaaaaaaa');
                                    if ($check_room_available_for_that_period != null)
                                    {
                                       // dump("Room Occupied");
                                        $validator_row->errors()->add('Room Occupied', 'Room Occupied');

                                        $count_error = count(collect($validator_row->errors()));

                                        if ($validator_row->fails() || $count_error != 0) {
                                            $row_nos[]   = $key + 2 . " Room Occupied";

                                            $this->data_fail =  $row_nos;
                                        }
                                    }
                                    elseif ($check_room_available_for_that_period == null)
                                    {
                                       // dd('ddd');
                                        $check_period = DB::table('section_time_tables')
                                            ->where([
                                                ['section_id', $this->section],
                                                ['date', $convert_date],
                                                ['period_id', $period_id->id],
                                                //['teacher_id', '!=', $teacher_id->user_id],
                                                //['subject_id', $subject_id->id],
                                                //['room_id', $check_room->id],
                                                ['deleted_at', null]
                                            ])
                                            ->first();

                                        //dd($check_period);
                                        if ($check_period != null) {

                                            $check_subject_for_that_period = DB::table('section_time_tables')
                                                ->where([
                                                    ['section_id', $this->section],
                                                    ['date', $convert_date],
                                                    ['period_id', $period_id->id],
                                                    //['teacher_id', '!=', $teacher_id->user_id],
                                                    ['subject_id', $subject_id->id],
                                                    //['room_id', $check_room->id],
                                                    ['category_id', $category->id],
                                                    ['deleted_at', null]
                                                ])
                                                ->first();
                                         //   dd($check_subject_for_that_period);

                                            if ($check_subject_for_that_period != null) {
                                                //dd("Subject Same");
                                                $validator_row->errors()->add('Subject Same', 'Subject Same');
                                                $count_error = count(collect($validator_row->errors()));

                                                if ($validator_row->fails() || $count_error != 0) {
                                                    $row_nos[]   = $key + 2 . " Subject Name";

                                                    $this->data_fail =  $row_nos;
                                                }
                                            }

                                            $check_teacher_available_for_that_period = DB::table('section_time_tables')
                                                ->where([
                                                    ['section_id', $this->section],
                                                    ['date', $convert_date],
                                                    ['period_id', $period_id->id],
                                                    ['teacher_id', $teacher_id->user_id],
                                                    // ['subject_id', $subject_id->id],
                                                    //['room_id', $check_room->id],
                                                    ['deleted_at', null],
                                                ])
                                                ->first();

                                            // dd($check_teacher_available_for_that_period);
                                            if ($check_teacher_available_for_that_period) {
                                                //dd("Teacher already assigned");
                                                $validator_row->errors()->add('Teacher already assigned', 'Teacher already assigned');
                                                $count_error = count(collect($validator_row->errors()));

                                                if ($validator_row->fails() || $count_error != 0) {
                                                    $row_nos[]   = $key + 2 . " Teacher Already Assigned";

                                                    $this->data_fail =  $row_nos;
                                                }
                                            } else {
                                                $check_subject_type = DB::table('subjects')
                                                    ->where([['id', $check_period->subject_id],
                                                            ['deleted_at', null]])
                                                    ->first();

                                                // dump($check_subject_type);
                                                //dd($check_subject_for_that_period);

                                                if ($check_subject_type->subject_type == 'Core') {
                                                    //dd("Error: Period already occupied by Core subject");
                                                    $validator_row->errors()->add('Period already occupied by Core subject', 'Period already occupied by Core subject');
                                                    $count_error = count(collect($validator_row->errors()));

                                                    if ($validator_row->fails() || $count_error != 0) {
                                                        $row_nos[]   = $key + 2 . " Period already occupied by core subject";

                                                        $this->data_fail =  $row_nos;
                                                    }
                                                } elseif ($check_subject_type->subject_type == 'Elective' || $check_subject_type->subject_type == 'MIL') {
                                                    // dd($row['subject_type']);
                                                    if (trim($row['subject_type']) == 'Core') {
                                                        //dd("Error: Period already occupied by Elective Subject");
                                                        $validator_row->errors()->add('Period already occupied by Elective Subject', 'Period already occupied by Elective Subject');
                                                        $count_error = count(collect($validator_row->errors()));

                                                        if ($validator_row->fails() || $count_error != 0) {
                                                            $row_nos[]   = $key + 2 . " Period already occupied by elective or MIL subject";

                                                            $this->data_fail =  $row_nos;
                                                        }
                                                    } elseif (trim($row['subject_type']) != 'Core' && trim($row['subject_type']) != 'Elective' && trim($row['subject_type']) != 'MIL') {
                                                        //dd("Error: Check Subject Type");
                                                        $validator_row->errors()->add('Check Subject Type', 'Check Subject Type');
                                                        $count_error = count(collect($validator_row->errors()));

                                                        if ($validator_row->fails() || $count_error != 0) {
                                                            $row_nos[]   = $key + 2 . " Check Subject Type";

                                                            $this->data_fail =  $row_nos;
                                                        }
                                                    } elseif (trim($row['subject_type']) == 'Elective' || trim($row['subject_type']) == 'MIL') {

                                                        if (trim($row['period_type']) == 'current_day') {
                                                            $count_error = count(collect($validator_row->errors()));

                                                            if ($validator_row->fails() || $count_error != 0) {
                                                                $row_nos[]   = $key + 2;

                                                                $this->data_fail =  $row_nos;
                                                            } else {
                                                                $store_class_schedules = SectionTimeTable::create([
                                                                    'section_id'     => $this->section,
                                                                    'day'    => $day,
                                                                    'date'  => $convert_date,
                                                                    'period_id' => $period_id->id,
                                                                    'teacher_id'    =>  $teacher_id->user_id,
                                                                    'subject_id'    =>  $subject_id->id,
                                                                    'room_id'   =>  $check_room->id,
                                                                    'category_id'   =>  $category->id,
                                                                    'status'    => "active",
                                                                ]);
                                                                $store_class_schedules->save();

                                                                $data_success[] =  $store_class_schedules;
                                                                $this->data_success = $data_success;
                                                                //dump($store_class_schedules);
                                                            }
                                                        } elseif (trim($row['period_type']) != 'session' && trim($row['period_type']) != 'current_day') {

                                                            //dd("Error: Check Period Type");
                                                            $validator_row->errors()->add('Check Period Type', 'Check Period Type');

                                                            $count_error = count(collect($validator_row->errors()));

                                                            if ($validator_row->fails() || $count_error != 0) {
                                                                $row_nos[]   = $key + 2 . " Check Period Type";

                                                                $this->data_fail =  $row_nos;
                                                            }
                                                        } elseif (trim($row['period_type']) == 'session') {

                                                            DB::beginTransaction();
                                                            try {
                                                                //session periods
                                                                $startDate   =   Carbon::parse($convert_date);
                                                                // dd($startDate);
                                                                $endDate     =   Carbon::parse($currentSession->end_date);
                                                                while ($startDate->lessThanOrEqualTo($endDate)) {

                                                                    $check_data_available = DB::table('section_time_tables')
                                                                    ->where([['section_id', $this->section],
                                                                    ['date', $startDate->format('Y-m-d')],
                                                                    ['period_id', $period_id->id],
                                                                    ['teacher_id', $teacher_id->user_id],
                                                                    ['room_id', $check_room->id],
                                                                    ['deleted_at', null],
                                                                    ['status', 'active']])
                                                                    ->first();

                                                                    //dd($check_data_available);

                                                                    if($check_data_available && trim($row['period_type']) == 'session')
                                                                    {
                                                                        $data_success[] =  "Data Already Available";
                                                                        $this->data_success = $data_success;

                                                                        $startDate->addWeek(1);
                                                                    }
                                                                    else
                                                                    {

                                                                    $s_check_room_available_for_that_period = DB::table('section_time_tables')
                                                                        ->where([
                                                                            //['section_id', $this->section],
                                                                            ['date', $startDate->format('Y-m-d')],
                                                                            ['period_id', $period_id->id],
                                                                            // ['teacher_id', $teacher_id->user_id],
                                                                            // ['subject_id', $subject_id->id],
                                                                            ['room_id', $check_room->id],
                                                                            ['deleted_at', null]
                                                                        ])
                                                                        ->first();

                                                                    //dd($s_check_room_available_for_that_period);
                                                                    if ($s_check_room_available_for_that_period != null) {
                                                                        $validator_row->errors()->add('Check room ', 'Check room');
                                                                        $count_error = count(collect($validator_row->errors()));

                                                                        if ($validator_row->fails() || $count_error != 0) {
                                                                            $row_nos[]   = $key + 2 . " Check room";
                                                                            $row_date[]   = $startDate->format('Y-m-d');

                                                                            $this->data_fail =  $row_nos;
                                                                            $this->data_fail_date =  $row_date;
                                                                        }
                                                                        DB::rollBack();
                                                                        break;
                                                                    } elseif ($s_check_room_available_for_that_period == null) {
                                                                        $s_check_period = DB::table('section_time_tables')
                                                                            ->where([
                                                                                ['section_id', $this->section],
                                                                                ['date', $startDate->format('Y-m-d')],
                                                                                ['period_id', $period_id->id],
                                                                                //['teacher_id', '!=', $teacher_id->user_id],
                                                                                //['subject_id', $subject_id->id],
                                                                                //['room_id', $check_room->id],
                                                                                ['deleted_at', null]
                                                                            ])
                                                                            ->first();

                                                                        //dd($s_check_period);

                                                                        if ($s_check_period != null) {
                                                                            $s_check_subject_for_that_period = DB::table('section_time_tables')
                                                                                ->where([
                                                                                    ['section_id', $this->section],
                                                                                    ['date', $startDate->format('Y-m-d')],
                                                                                    ['period_id', $period_id->id],
                                                                                    //['teacher_id', '!=', $teacher_id->user_id],
                                                                                    ['subject_id', $subject_id->id],
                                                                                    ['category_id', $category->id],
                                                                                    //['room_id', $check_room->id],
                                                                                    ['deleted_at', null]
                                                                                ])
                                                                                ->first();

                                                                            if ($s_check_subject_for_that_period != null) {

                                                                                $validator_row->errors()->add('Subject Same', 'Subject Same');

                                                                                $count_error = count(collect($validator_row->errors()));

                                                                                if ($validator_row->fails() || $count_error != 0) {
                                                                                    $row_nos[]   = $key + 2 . " Check Subject";
                                                                                    $row_date[]   = $startDate->format('Y-m-d');

                                                                                    $this->data_fail =  $row_nos;
                                                                                    $this->data_fail_date =  $row_date;
                                                                                }
                                                                                DB::rollBack();
                                                                                break;
                                                                            }

                                                                            //dd($check_subject_for_that_period);

                                                                            elseif ($s_check_subject_for_that_period == null) {
                                                                                $s_check_teacher_available_for_that_period = DB::table('section_time_tables')
                                                                                    ->where([
                                                                                        ['section_id', $this->section],
                                                                                        ['date', $startDate->format('Y-m-d')],
                                                                                        ['period_id', $period_id->id],
                                                                                        ['teacher_id', $teacher_id->user_id],
                                                                                        // ['subject_id', $subject_id->id],
                                                                                        //['room_id', $check_room->id],
                                                                                        ['deleted_at', null],
                                                                                    ])
                                                                                    ->first();
                                                                            }

                                                                            //dd($s_check_teacher_available_for_that_period);

                                                                            if ($s_check_teacher_available_for_that_period) {
                                                                                //dd("Teacher already assigned");
                                                                                $validator_row->errors()->add('Teacher already assigned', 'Teacher already assigned');

                                                                                $count_error = count(collect($validator_row->errors()));

                                                                                if ($validator_row->fails() || $count_error != 0) {
                                                                                    $row_nos[]   = $key + 2 . " Teacher already assigned";
                                                                                    $row_date[]   = $startDate->format('Y-m-d');

                                                                                    $this->data_fail =  $row_nos;
                                                                                    $this->data_fail_date =  $row_date;
                                                                                }
                                                                                DB::rollBack();
                                                                                break;
                                                                            } else {
                                                                                //dd($s_check_teacher_available_for_that_period);
                                                                                $s_check_subject_type = DB::table('subjects')
                                                                                    ->where('id', $s_check_period->subject_id)
                                                                                    ->first();

                                                                                //dd($s_check_subject_type);
                                                                                //dd($check_subject_for_that_period);

                                                                                if ($s_check_subject_type->subject_type == 'Core') {
                                                                                    //dd("Error: Period already occupied by Core subject");
                                                                                    $validator_row->errors()->add('Period already occupied by Core subject', 'Period already occupied by Core subject');

                                                                                    $count_error = count(collect($validator_row->errors()));

                                                                                    if ($validator_row->fails() || $count_error != 0) {
                                                                                        $row_nos[]   = $key + 2 . " Occupied by core subject";
                                                                                        $row_date[]   = $startDate->format('Y-m-d');

                                                                                        $this->data_fail =  $row_nos;
                                                                                        $this->data_fail_date =  $row_date;
                                                                                    }
                                                                                    DB::rollBack();
                                                                                    break;
                                                                                } elseif ($s_check_subject_type->subject_type == 'Elective' || $s_check_subject_type->subject_type == 'MIL') {
                                                                                    //dd($s_check_subject_type);
                                                                                    if (trim($row['subject_type']) == 'Core') {
                                                                                        //dd("Error: Period already occupied by Elective Subject");
                                                                                        $validator_row->errors()->add('Period already occupied by Elective Subject', 'Period already occupied by Elective Subject');

                                                                                        $count_error = count(collect($validator_row->errors()));

                                                                                        if ($validator_row->fails() || $count_error != 0) {
                                                                                            $row_nos[]   = $key + 2 . " Occupied by elective subject";
                                                                                            $row_date[]   = $startDate->format('Y-m-d');

                                                                                            $this->data_fail =  $row_nos;
                                                                                            $this->data_fail_date =  $row_date;
                                                                                        }
                                                                                        DB::rollBack();
                                                                                        break;
                                                                                    } elseif (trim($row['subject_type']) != 'Elective' && trim($row['subject_type']) != 'Core' && trim($row['subject_type']) != 'MIL') {
                                                                                        // dd("Error: Check Subject Type");
                                                                                        $validator_row->errors()->add('Check Subject Type', 'Check Subject Type');

                                                                                        $count_error = count(collect($validator_row->errors()));

                                                                                        if ($validator_row->fails() || $count_error != 0) {
                                                                                            $row_nos[]   = $key + 2 . " Check Subject Type";
                                                                                            $row_date[]   = $startDate->format('Y-m-d');

                                                                                            $this->data_fail =  $row_nos;
                                                                                            $this->data_fail_date =  $row_date;
                                                                                            DB::rollBack();
                                                                                            break;
                                                                                        }
                                                                                    } elseif (trim($row['subject_type']) == 'Elective' || trim($row['subject_type']) == 'MIL') {
                                                                                        $count_error = count(collect($validator_row->errors()));

                                                                                        if ($validator_row->fails() || $count_error != 0) {
                                                                                            $row_nos[]   = $key + 2;
                                                                                            $row_date[]   = $startDate->format('Y-m-d');

                                                                                            $this->data_fail =  $row_nos;
                                                                                            $this->data_fail_date =  $row_date;

                                                                                            DB::rollBack();
                                                                                            break;
                                                                                        } else {
                                                                                            $newSectionTimeTable    =   new SectionTimeTable;
                                                                                            $newSectionTimeTable->section_id    = $this->section;
                                                                                            $newSectionTimeTable->day           = $day;
                                                                                            $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                                                                                            $newSectionTimeTable->period_id     = $period_id->id;
                                                                                            $newSectionTimeTable->teacher_id    = $teacher_id->user_id;
                                                                                            $newSectionTimeTable->subject_id    = $subject_id->id;
                                                                                            $newSectionTimeTable->room_id       = $check_room->id;
                                                                                            $newSectionTimeTable->category_id       = $category->id;
                                                                                            $newSectionTimeTable->alternate     = null;
                                                                                            $newSectionTimeTable->save();

                                                                                            $startDate->addWeek(1);
                                                                                        }
                                                                                    }
                                                                                }
                                                                            }
                                                                        } elseif ($s_check_period == null) {
                                                                            $count_error = count(collect($validator_row->errors()));

                                                                            if ($validator_row->fails() || $count_error != 0) {
                                                                                $row_nos[]   = $key + 2;
                                                                                $row_date[]   = $startDate->format('Y-m-d');

                                                                                $this->data_fail =  $row_nos;
                                                                                $this->data_fail_date =  $row_date;

                                                                                DB::rollBack();
                                                                                break;
                                                                            } else {
                                                                                $newSectionTimeTable    =   new SectionTimeTable;
                                                                                $newSectionTimeTable->section_id    = $this->section;
                                                                                $newSectionTimeTable->day           = $day;
                                                                                $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                                                                                $newSectionTimeTable->period_id     = $period_id->id;
                                                                                $newSectionTimeTable->teacher_id    = $teacher_id->user_id;
                                                                                $newSectionTimeTable->subject_id    = $subject_id->id;
                                                                                $newSectionTimeTable->room_id       = $check_room->id;
                                                                                $newSectionTimeTable->category_id       = $category->id;
                                                                                $newSectionTimeTable->alternate     = null;
                                                                                $newSectionTimeTable->save();

                                                                                $startDate->addWeek(1);
                                                                            }
                                                                        }
                                                                    }

                                                                    }
                                                                }
                                                                DB::commit();
                                                                $data_success[] =  "commit";
                                                                $this->data_success = $data_success;
                                                            } catch (\Exception $e) {
                                                                //DB::rollBack();
                                                                //dd("rollback");
                                                                $validator_row->errors()->add('rollback', 'rollback');

                                                                $count_error = count(collect($validator_row->errors()));
                                                                if ($validator_row->fails() || $count_error != 0) {
                                                                    $row_nos[]   = $key + 2 . " Rollback";
                                                                    $row_date[]   = $startDate->format('Y-m-d');

                                                                    $this->data_fail =  $row_nos;
                                                                    $this->data_fail_date =  $row_date;

                                                                    DB::rollBack();
                                                                    break;
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                        elseif ($check_period == null)
                                        {
                                            if (trim($row['period_type']) == 'current_day') {
                                                $count_error = count(collect($validator_row->errors()));
                                                if ($validator_row->fails() || $count_error != 0) {
                                                    $row_nos[]   = $key + 2;

                                                    $this->data_fail =  $row_nos;
                                                } else {
                                                   // dd($category);
                                                    if($category!=null){
                                                        $store_class_schedules = SectionTimeTable::create([
                                                            'section_id'     => $this->section,
                                                            'day'    => $day,
                                                            'date'  => $convert_date,
                                                            'period_id' => $period_id->id,
                                                            'teacher_id'    =>  $teacher_id->user_id,
                                                            'subject_id'    =>  $subject_id->id,
                                                            'room_id'   =>  $check_room->id,
                                                            'category_id'   =>  $category->id,
                                                            'status'    => "active",
                                                        ]);
                                                    }
                                                    else{
                                                        $store_class_schedules = SectionTimeTable::create([
                                                            'section_id'     => $this->section,
                                                            'day'    => $day,
                                                            'date'  => $convert_date,
                                                            'period_id' => $period_id->id,
                                                            'teacher_id'    =>  $teacher_id->user_id,
                                                            'subject_id'    =>  $subject_id->id,
                                                            'room_id'   =>  $check_room->id,
                                                            'category_id'   =>  null,
                                                            'status'    => "active",
                                                        ]);
                                                    }

                                                  //  dd($store_class_schedules);
                                                    $store_class_schedules->save();

                                                    $data_success[] =  $store_class_schedules;
                                                    $this->data_success = $data_success;
                                                    //dump($store_class_schedules);
                                                }
                                            } elseif (trim($row['period_type']) != 'session' && trim($row['period_type']) != 'current_day') {
                                                //dd($row['period_type']);
                                                //dd("Error: Check Period Type");
                                                $validator_row->errors()->add('Check Period Type', 'Check Period Type');

                                                $count_error = count(collect($validator_row->errors()));
                                                if ($validator_row->fails() || $count_error != 0) {
                                                    $row_nos[]   = $key + 2 . " Check Period Type";

                                                    $this->data_fail =  $row_nos;
                                                }
                                            } elseif (trim($row['period_type']) == 'session') {

                                                DB::beginTransaction();
                                                try {
                                                    //session periods
                                                    $startDate   =   Carbon::parse($convert_date);
                                                    // dd($startDate->format('Y-m-d'));
                                                    $endDate     =   Carbon::parse($currentSession->end_date);
                                                    while ($startDate->lessThanOrEqualTo($endDate)) {

                                                        $check_data_available = DB::table('section_time_tables')
                                                                    ->where([['section_id', $this->section],
                                                                    ['date', $startDate->format('Y-m-d')],
                                                                    ['period_id', $period_id->id],
                                                                    ['teacher_id', $teacher_id->user_id],
                                                                    ['room_id', $check_room->id],
                                                                    ['deleted_at', null],
                                                                    ['status', 'active']])
                                                                    ->first();

                                                                    //dump($check_data_available);

                                                                    if($check_data_available && trim($row['period_type']) == 'session')
                                                                    {
                                                                        $data_success[] =  "Data Already Available3";
                                                                        $this->data_success = $data_success;

                                                                        $startDate->addWeek(1);
                                                                    }
                                                                    else
                                                                    {

                                                        $s_check_room_available_for_that_period = DB::table('section_time_tables')
                                                            ->where([
                                                                //['section_id', $this->section],
                                                                ['date', $startDate->format('Y-m-d')],
                                                                ['period_id', $period_id->id],
                                                                // ['teacher_id', $teacher_id->user_id],
                                                                // ['subject_id', $subject_id->id],
                                                                ['room_id', $check_room->id],
                                                                ['deleted_at', null]
                                                            ])
                                                            ->first();

                                                        //dump($s_check_room_available_for_that_period);

                                                        if ($s_check_room_available_for_that_period != null) {
                                                            $validator_row->errors()->add('Check room ', 'Check room');
                                                            $count_error = count(collect($validator_row->errors()));

                                                            if ($validator_row->fails() || $count_error != 0) {
                                                                $row_nos[]   = $key + 2 . " Check Room";
                                                                $row_date[]   = $startDate->format('Y-m-d');

                                                                $this->data_fail =  $row_nos;
                                                                $this->data_fail_date =  $row_date;
                                                            }
                                                            DB::rollBack();
                                                            break;
                                                            // dump($s_check_room_available_for_that_period);
                                                        } elseif ($s_check_room_available_for_that_period == null) {
                                                            $s_check_period = DB::table('section_time_tables')
                                                                ->where([
                                                                    ['section_id', $this->section],
                                                                    ['date', $startDate->format('Y-m-d')],
                                                                    ['period_id', $period_id->id],
                                                                    //['teacher_id', '!=', $teacher_id->user_id],
                                                                    //['subject_id', $subject_id->id],
                                                                    //['room_id', $check_room->id],
                                                                    ['deleted_at', null]
                                                                ])
                                                                ->first();

                                                            if ($s_check_period != null) {
                                                                //dump("ll");
                                                                $s_check_subject_for_that_period = DB::table('section_time_tables')
                                                                    ->where([
                                                                        ['section_id', $this->section],
                                                                        ['date', $startDate->format('Y-m-d')],
                                                                        ['period_id', $period_id->id],
                                                                        //['teacher_id', '!=', $teacher_id->user_id],
                                                                        ['subject_id', $subject_id->id],
                                                                        ['category_id', $category->id],
                                                                        //['room_id', $check_room->id],
                                                                        ['deleted_at', null]
                                                                    ])
                                                                    ->first();

                                                                if ($s_check_subject_for_that_period != null) {
                                                                    //dd("Subject Same");
                                                                    $validator_row->errors()->add('Subject Same', 'Subject Same');

                                                                    $count_error = count(collect($validator_row->errors()));

                                                                    if ($validator_row->fails() || $count_error != 0) {
                                                                        $row_nos[]   = $key + 2 . " Subject Name";
                                                                        $row_date[]   = $startDate->format('Y-m-d');

                                                                        $this->data_fail =  $row_nos;
                                                                        $this->data_fail_date =  $row_date;
                                                                    }
                                                                    DB::rollBack();
                                                                    break;
                                                                }

                                                                $s_check_teacher_available_for_that_period = DB::table('section_time_tables')
                                                                    ->where([
                                                                        ['section_id', $this->section],
                                                                        ['date', $startDate->format('Y-m-d')],
                                                                        ['period_id', $period_id->id],
                                                                        ['teacher_id', $teacher_id->user_id],
                                                                        // ['subject_id', $subject_id->id],
                                                                        //['room_id', $check_room->id],
                                                                        ['deleted_at', null],
                                                                    ])
                                                                    ->first();

                                                                //dd($s_check_teacher_available_for_that_period);

                                                                if ($s_check_teacher_available_for_that_period) {
                                                                    // dd("Teacher already assigned");
                                                                    $validator_row->errors()->add('Teacher already assigned', 'Teacher already assigned');


                                                                    $count_error = count(collect($validator_row->errors()));

                                                                    if ($validator_row->fails() || $count_error != 0) {
                                                                        $row_nos[]   = $key + 2;
                                                                        $row_date[]   = $startDate->format('Y-m-d');

                                                                        $this->data_fail =  $row_nos;
                                                                        $this->data_fail_date =  $row_date;
                                                                    }
                                                                    DB::rollBack();
                                                                    break;
                                                                } elseif ($s_check_teacher_available_for_that_period == null) {
                                                                    //dd("pp");
                                                                    //dd($s_check_period);
                                                                    $s_check_subject_type = DB::table('subjects')
                                                                        ->where('id', $s_check_period->subject_id)
                                                                        ->first();



                                                                    //dd($check_subject_for_that_period);

                                                                    if ($s_check_subject_type->subject_type == 'Core') {

                                                                        //dd("Error: Period already occupied by Core subject");
                                                                        $validator_row->errors()->add('Period already occupied by Core subject', 'Period already occupied by Core subject');

                                                                        $count_error = count(collect($validator_row->errors()));

                                                                        if ($validator_row->fails() || $count_error != 0) {
                                                                            $row_nos[]   = $key + 2 . " Occupied by Core Subject";
                                                                            $row_date[]   = $startDate->format('Y-m-d');

                                                                            $this->data_fail =  $row_nos;
                                                                            $this->data_fail_date =  $row_date;
                                                                        }
                                                                        DB::rollBack();
                                                                        break;
                                                                    } elseif ($s_check_subject_type->subject_type == 'Elective' || $s_check_subject_type->subject_type == 'MIL') {

                                                                        // dd($row['subject_type']);
                                                                        if (trim($row['subject_type']) == 'Core') {
                                                                            //dd("Error: Period already occupied by Elective Subject");
                                                                            $validator_row->errors()->add('Period already occupied by Elective Subject', 'Period already occupied by Elective Subject');

                                                                            $count_error = count(collect($validator_row->errors()));

                                                                            if ($validator_row->fails() || $count_error != 0) {
                                                                                $row_nos[]   = $key + 2 . " Occupied by Elective Subject";
                                                                                $row_date[]   = $startDate->format('Y-m-d');

                                                                                $this->data_fail =  $row_nos;
                                                                                $this->data_fail_date =  $row_date;
                                                                            }
                                                                            DB::rollBack();
                                                                            break;
                                                                        } elseif (trim($row['subject_type']) != 'Elective' && trim($row['subject_type']) != 'Core' && trim($row['subject_type']) != 'MIL') {

                                                                            $validator_row->errors()->add('Check Subject Type', 'Check Subject Type');

                                                                            $count_error = count(collect($validator_row->errors()));

                                                                            if ($validator_row->fails() || $count_error != 0) {
                                                                                $row_nos[]   = $key + 2 . " subject Type";
                                                                                $row_date[]   = $startDate->format('Y-m-d');

                                                                                $this->data_fail =  $row_nos;
                                                                                $this->data_fail_date =  $row_date;
                                                                            }
                                                                            DB::rollBack();
                                                                            break;
                                                                        } elseif (trim($row['subject_type']) == 'Elective' || trim($row['subject_type']) == 'MIL') {
                                                                            $count_error = count(collect($validator_row->errors()));

                                                                            if ($validator_row->fails() || $count_error != 0) {
                                                                                $row_nos[]   = $key + 2;
                                                                                $row_date[]   = $startDate->format('Y-m-d');

                                                                                $this->data_fail =  $row_nos;
                                                                                $this->data_fail_date =  $row_date;

                                                                                DB::rollBack();
                                                                                break;
                                                                            } else {
                                                                                $newSectionTimeTable    =   new SectionTimeTable;
                                                                                $newSectionTimeTable->section_id    = $this->section;
                                                                                $newSectionTimeTable->day           = $day;
                                                                                $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                                                                                $newSectionTimeTable->period_id     = $period_id->id;
                                                                                $newSectionTimeTable->teacher_id    = $teacher_id->user_id;
                                                                                $newSectionTimeTable->subject_id    = $subject_id->id;
                                                                                $newSectionTimeTable->room_id       = $check_room->id;
                                                                                $newSectionTimeTable->category_id       = $category->id;
                                                                                $newSectionTimeTable->alternate     = null;

                                                                                $newSectionTimeTable->save();

                                                                                $startDate->addWeek(1);
                                                                            }
                                                                        }
                                                                    }
                                                                }
                                                            } elseif ($s_check_period == null) {
                                                                $count_error = count(collect($validator_row->errors()));

                                                                if ($validator_row->fails() || $count_error != 0) {
                                                                    $row_nos[]   = $key + 2;
                                                                    $row_date[]   = $startDate->format('Y-m-d');

                                                                    $this->data_fail =  $row_nos;
                                                                    $this->data_fail_date =  $row_date;

                                                                    DB::rollBack();
                                                                    break;
                                                                } else {
                                                                    $newSectionTimeTable    =   new SectionTimeTable;
                                                                    $newSectionTimeTable->section_id    = $this->section;
                                                                    $newSectionTimeTable->day           = $day;
                                                                    $newSectionTimeTable->date          = $startDate->format('Y-m-d');
                                                                    $newSectionTimeTable->period_id     = $period_id->id;
                                                                    $newSectionTimeTable->teacher_id    = $teacher_id->user_id;
                                                                    $newSectionTimeTable->subject_id    = $subject_id->id;
                                                                    $newSectionTimeTable->room_id       = $check_room->id;
                                                                    $newSectionTimeTable->category_id       = $category->id;
                                                                    $newSectionTimeTable->alternate     = null;
                                                                    $newSectionTimeTable->save();

                                                                    $startDate->addWeek(1);
                                                                }
                                                            }
                                                        }

                                                        }

                                                    }
                                                    DB::commit();
                                                    $data_success[] =  "commit";
                                                    $this->data_success = $data_success;
                                                } catch (\Exception $e) {
                                                    // DB::rollBack();
                                                    //dd("rollback");
                                                    $validator_row->errors()->add('rollback', 'rollback');
                                                    if ($validator_row->fails() || $count_error != 0) {
                                                        $row_nos[]   = $key + 2 . " Rollback";
                                                        $row_date[]   = $startDate->format('Y-m-d');

                                                        $this->data_fail =  $row_nos;
                                                        $this->data_fail_date =  $row_date;

                                                        DB::rollBack();
                                                        break;
                                                    }
                                                }
                                            }
                                        }
                                    }

                                    //check room

                                }
                                //check data
                                }

                                //check period id
                            }

                            //check teacher capablies
                        }

                        //check teacher
                    }

                    //check subject
                }

                //check sunday
            }
        }
    }

}
