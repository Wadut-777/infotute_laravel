<?php

namespace App\Console\Commands;

use App\Jobs\otpJob;
use App\models\Parents\ParentGuardian;
use App\models\RFID\AttendReport;
use App\models\RFID\DailyAttendanceUser;
use App\models\RFID\MapRFIDUser;
use App\models\Settings\Holiday;
use App\models\Students\AdmittedStudent;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Console\Command;

class AttendanceIn extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'attendance:in';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'RFID IN attendance';

    /**
     * Create a new command instance.
     *
     * @return void
     */
    public function __construct()
    {
        parent::__construct();
    }

    /**
     * Execute the console command.
     *
     * @return mixed
     */
    public function handle(){
        $today_date =   Carbon::now()->format('Y-m-d');
        //if not holiday
        if (!Holiday::whereDate('date',$today_date)->exists()) {
            //in-time
            $allRFIDAttendanceIn = AttendReport::
                where([
                    'MID' => '01',
                ])
                ->whereDate('result_date', '=', $today_date)
                ->get();
            foreach ($allRFIDAttendanceIn as $single) {
                $myUserNew = MapRFIDUser::where([
                    'RFID'      => $single->RFID,
                    "status"    => "active"
                ])->first();
                if ($myUserNew) {
                    if (!DailyAttendanceUser::
                        where([
                            'user_type'     => $myUserNew->user_type,
                            'user_type_id'  => $myUserNew->user_type_id,
                        ])
                        ->whereDate('in_time', '=', $today_date)
                        ->exists()) {
                        $insert = new DailyAttendanceUser;
                        $insert->user_type      = $myUserNew->user_type;
                        $insert->user_type_id   = $myUserNew->user_type_id;
                        $insert->in_time        = $single->result_date;
                        $insert->out_time       = null;
                        if ($insert->save()){
                            $my_user_type   =   $myUserNew->user_type;
                            if ($my_user_type=="student"){
                                //sent sms to parent
                                $stud   =   AdmittedStudent::findOrFail($myUserNew->user_type_id,['parent_id']);
                                if ($stud){
                                    $parent =  ParentGuardian::findOrFail($stud->parent_id);
                                    if ($parent) {
                                        if ($parent->mobile<>null) {
                                            $result = "In time for " . MyHelper::getUserDetail('student', $myUserNew->user_type_id) . " is: " . $single->result_date;
                                            $details['toSMS']   = $parent->mobile;
                                            $details['body']    = $result;
                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                            $insert->notify =   1;
                                            $insert->update();
                                        }
                                    }
                                }
                            }
                        }
                    }
                }
            }
        }
        return "success";
    }
}
