<?php

namespace App\Http\Controllers\Events;

use App\Jobs\otpJob;
use App\Jobs\PushNotificationJob;
use App\Login;
use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\Department;
use App\models\DynamicFields\DynamicFieldUser;
use App\models\Events\Event;
use App\models\Events\EventAttendee;
use App\models\Events\EventCategory;
use App\models\Events\EventFeedbackAttendee;
use App\models\Events\EventQuestion;
use App\models\Events\EventQuestionAssign;
use App\models\Events\EventQuestionOption;
use App\models\Events\EventTicket;
use App\models\Events\OutsiderEventAttendee;
use App\models\FCM\FCMDevice;
use App\models\Mails\SentMail;
use App\models\Notice\Notice;
use App\models\Settings\Holiday;
use App\models\SMS\SentSMS;
use App\models\Students\AdmittedStudent;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use MaddHatter\LaravelFullcalendar\Calendar;

class EventController extends Controller{

    private $smsFrom    =   "Administrator";
    public function __construct(){
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ($this->currentSessionId == null) {
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            $this->user  =   Auth::id();
            MyHelper::checkOnline($this->user);
            return $next($request);
        });
    }

    public function eventDetail(Request $request)
    {
//        dd($request->all());
        $event=Event::findOrFail($request->id);
        $category = EventCategory::where('id',$event->category_id)->first();
        $tickets = [];
        $login_user =   Login::findOrFail($event->organiser);
        $manager = MyHelper::singleUserDetail($login_user->user_id,$login_user->user_type);
        if($event->event_type == "private")
        {
            $tickets = EventTicket::where(['event_id' =>$request->id,'status' => 1])->get();
        }
        return response([
            'event'   => $event,
            'tickets' => $tickets,
            'category' => $category,
            'manager' => $manager
        ]);

    }

    //method to delete an event
    public function deleteEvent(Request $request)
    {
//        dd($request->all());
        $deleteEvent=Event::findOrFail($request->eventID);
        if ($deleteEvent->delete())
        {
            $tickets = EventTicket::where(['event_id' => $request->eventID,'status' => 1])->get();
            foreach($tickets as $tic)
            {
                $tic->delete();
            }

            return response([
                'status' => 'deleted'
            ]);

        }
    }

    //method to update an event
    public function updateEvent(Request $request,$id)
    {
        //dd($request->all());
        DB::beginTransaction();
        try {
            $responsible_explode    =   explode(':',$request->responsible);
            $check  =   Login::where([
                'user_type' =>  $responsible_explode[1],
                'user_id' =>    $responsible_explode[0]
            ])->first();
            //dd($check);
            if (!$check){
                return redirect()->back()->with('error','Please Select Responsible/Event Manager');
            }
            $request->validate([
                'title'       =>  'required',
                'description' =>  'required',
                'start_date'  =>  'required',
                'end_date'    =>  'required',
                'start_time'  =>  'required',
                'end_time'    =>  'required',
                'event_color' =>  'required',
            ]);

            $retrieveEvent=Event::findOrFail($id);
            $retrieveEvent->title             =  $request->title;
            $retrieveEvent->description       =  $request->description;
            $retrieveEvent->start_date        =  $request->start_date;
            $retrieveEvent->end_date          =  $request->end_date;
            $retrieveEvent->start_time        =  $request->start_time;
            $retrieveEvent->end_time          =  $request->end_time;
            $retrieveEvent->event_color       =  $request->event_color;
//        $retrieveEvent->organiser         =  $request->responsible;
            $retrieveEvent->organiser        =  $check->id;
            $retrieveEvent->category_id          =  $request->category;
            $retrieveEvent->min_attendees     =  $request->min_atnd;
            $retrieveEvent->max_attendees     =  $request->max_atnd;
            $retrieveEvent->event_type        =  $request->type;

            if ($retrieveEvent->update())
            {
                if($request->type == "open")
                {
                    $ticket = EventTicket::where(['event_id' => $id, 'status' => 1])->get();
                    foreach($ticket as $tic)
                    {
                        $tic->delete();
                    }
                }

                if(array_filter($request->ticket_name) !== [])
                {
                    $ticket = EventTicket::where(['event_id' => $id, 'status' => 1])->get();
                    foreach($ticket as $tic)
                    {
                        $tic->delete();
                    }

                    $len = sizeof($request->ticket_name);
                    for ($i = 0; $i < $len; $i++)
                    {
                        $ticket = new EventTicket();
                        $ticket->event_id = $id;

                        foreach ($request->ticket_name as $key => $title)
                        {
                            if($key == $i)
                            {
                                $ticket->title = $title;
                            }
                        }
                        foreach ($request->ticket_price as $key => $price)
                        {
                            if($key == $i)
                            {
                                $ticket->price = $price;
                            }
                        }
                        foreach ($request->t_min_atnd as $key => $min)
                        {
                            if($key == $i)
                            {
                                $ticket->min_attendees = $min;
                            }
                        }
                        foreach ($request->t_max_atnd as $key => $max)
                        {
                            if($key == $i)
                            {
                                $ticket->max_attendees = $max;
                            }
                        }
                        foreach ($request->tic_type as $key => $type)
                        {
                            if($key == $i)
                            {
                                $ticket->ticket_type = $type;
                            }
                        }
                        $ticket->status = 1;
                        $ticket->save();

                    }
                }

                DB::commit();
                return redirect()->back()->with('success', "Event Updated Successfully");
                /*toast('Event Updated Successfully','success')->autoclose(10000);
                return redirect(route('events',$id));*/
            }
            else
            {
//                print('error');
                return redirect()->back()->with('error', "Event update failed");
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }
    }

    //method to save an event
    public function saveEvent(Request $request)
    {
        //dd($request->all());
      /*  DB::beginTransaction();
        try {*/
        if (Auth::user()->user_type=="super_admin"){
            $user_from   =   "super_admin";
        }
        else{
            $user_from  =   MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "email");
        }
            $responsible_explode = explode(':', $request->responsible);
//        dd($responsible_explode);
            $check = Login::where([
                'user_type' => $responsible_explode[1],
                'user_id' => $responsible_explode[0]
            ])->first();
            //dd($check);
            if (!$check) {
                return redirect()->back()->with('error', 'Please Select Responsible/Event Manager');
            }
            $request->validate([
                'title' => 'required',
                'description' => 'required',
                'start_date' => 'required',
                'end_date' => 'required',
                'start_time' => 'required',
                'end_time' => 'required',
                'event_color' => 'required',
                'category' => 'required|exists:event_categories,id'
            ]);
            $pub_type = $request->pub_type;
            if ($pub_type == "departments") {
                $request->validate([
                    'departments' => 'required',
                ]);
            } elseif ($pub_type == "courses") {
                $request->validate([
                    'courses' => 'required',
                ]);
            } elseif ($pub_type == "specializations") {
                $request->validate([
                    'specializations' => 'required',
                ]);
            } elseif ($pub_type == "class_sections") {
                $request->validate([
                    'class_sections' => 'required',
                ]);
            } else {

            }
            $students = false;
            $teachers = false;
            $parents = false;
            $staffs = false;
            if ($pub_type <> "direct") {
                foreach ($request->publish as $sin_pub) {
                    if ($sin_pub == "teachers") {
                        $teachers = true;
                        if ($pub_type !== "all") {
                            $request->validate([
                                'teachers' => 'required'
                            ]);
                        }
                    } elseif ($sin_pub == "students") {
                        $students = true;
                        if ($pub_type !== "all") {
                            $request->validate([
                                /*'students' => 'required'*/
                            ]);
                        }
                    } elseif ($sin_pub == "parents") {
                        $parents = true;
                        if ($pub_type !== "all") {
                            $request->validate([
                                /* 'students' => 'required'*/
                            ]);
                        }
                    } elseif ($sin_pub == "staffs") {
                        $staffs = true;
                        if ($pub_type !== "all") {
                            $request->validate([
                                'staffs' => 'required'
                            ]);
                        }
                    } else {
                    }

                }
            }
            $newEvent = new Event;
            $newEvent->title = $request->title;
            $newEvent->description = $request->description;
            $newEvent->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
            $newEvent->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
            $newEvent->start_time = $request->start_time;
            $newEvent->end_time = $request->end_time;
            $newEvent->event_color = $request->event_color;
            $newEvent->organiser = $check->id;
            $newEvent->category_id = $request->category;
            $newEvent->min_attendees = $request->min_atnd;
            $newEvent->max_attendees = $request->max_atnd;
            $newEvent->event_type = $request->type;


            if ($newEvent->save()) {
                $section_ids = [];
                if ($pub_type == "departments") {

                } elseif ($pub_type == "courses") {

                } elseif ($pub_type == "specializations") {

                } elseif ($pub_type == "class_sections") {

                } elseif ($pub_type == "all") {
                    $all_students = DB::table('admitted_students as ads')
                        ->join('academic_student_sessions as ass', 'ass.student_id', '=', 'ads.id')
                        ->where([
                            ['ass.session_id', $this->currentSessionId],
                            ['ass.status', "active"],
                            ['ass.deleted_at', null],
                            ['ads.status', "active"],
                            ['ads.deleted_at', null]
                        ])
                        ->select('ads.id', 'ads.parent_id')
                        ->get();
                    foreach ($all_students as $sin_stud) {
                        $type   =  $request->abiType;
                        foreach ($type as $abiType){
                            if($abiType == "email") {
                                if ($students) {
                                    $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                    if ($details['toEmail'] <> null) {
                                        if($abiType <> null) {
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->id,
                                                'user_type' => "student",
                                            ])->first(['id']);
                                            if ($sent_to_login_id) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $request->title;
                                                if($request->start_date == $request->end_date) {
                                                    if($request->start_time == $request->end_time) {
                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                    else{
                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                }
                                                else{
                                                    $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                                /*$newEmail->attachment = $details['file_name'];*/
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                            }
                                        }
                                    }
                                    else{
                                        if (!$parents) {
                                            $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                            if ($details['toEmail'] <> null) {
                                                if($abiType <> null) {
                                                    $sent_to_login_id = Login::where([
                                                        'user_id' => $sin_stud->parent_id,
                                                        'user_type' => "parent",
                                                    ])->first(['id']);
                                                    if ($sent_to_login_id) {
                                                        $newEmail = new SentMail;
                                                        $newEmail->email_from = $user_from;
                                                        $newEmail->email_to = $details['toEmail'];
                                                        $newEmail->subject = $request->title;
                                                        if($request->start_date == $request->end_date) {
                                                            if($request->start_time == $request->end_time) {
                                                                $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                            else{
                                                                $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                        }
                                                        else{
                                                            $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                        /*$newEmail->attachment = $details['file_name'];*/
                                                        $newEmail->type = "Custom Email";
                                                        $newEmail->email_from_id = Auth::id();
                                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                                        $newEmail->save();
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                                if ($parents) {
                                    $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                    if ($details['toEmail'] <> null) {
                                        if($abiType <> null) {
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->parent_id,
                                                'user_type' => "parent",
                                            ])->first(['id']);
                                            if ($sent_to_login_id) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $request->title;
                                                if($request->start_date == $request->end_date) {
                                                    if($request->start_time == $request->end_time) {
                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                    else{
                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                }
                                                else{
                                                    $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                                /*$newEmail->attachment = $details['file_name'];*/
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                            }
                                        }
                                    }
                                }
                            }
                            else {
                                if ($students) {
                                    $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                    if ($details['toSMS'] <> null) {
                                        if (Auth::user()->user_type == "super_admin") {
                                            $user_from = "super_admin";
                                        } else {
                                            $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                        }

                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from = $this->smsFrom;;
                                            $newSMS->sms_to = $details['toSMS'];
                                            $newSMS->type = $abiType;
                                            if($request->start_date == $request->end_date) {
                                                if($request->start_time == $request->end_time) {
                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                                else{
                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                            }
                                            else{
                                                $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->id,
                                                'user_type' => "student",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            $newSMS->module = "events";
                                            $newSMS->sub_module = "events";
                                            $newSMS->sub_module_id = $newEvent->id;
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($abiType == "Custom SMS") {
                                                    /*if ($sms_status==1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }*/
                                                } else if ($abiType == "push") {
                                                    $login = Login::where([
                                                        'user_type' => "parent",
                                                        "user_id" => $sin_stud->parent_id
                                                    ])->first(['id']);
                                                    $fcm_devices = FCMDevice::where([
                                                        'login_id' => $login->id,
                                                        'status' => 1
                                                    ])->get(['registration_id']);
                                                    if ($fcm_devices->count() > 0) {
                                                        $details_new = [
                                                            'to' => [],
                                                            'title' => "Events",
                                                            'body' => $newSMS->message
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                }
                                            }

                                    }
                                    else{
                                        if (!$parents) {
                                            $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                            if ($details['toSMS'] <> null) {
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from = $this->smsFrom;
                                                    $newSMS->sms_to = $details['toSMS'];
                                                    $newSMS->type = $abiType;
                                                    if($request->start_date == $request->end_date) {
                                                        if($request->start_time == $request->end_time) {
                                                            $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                        else{
                                                            $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                    }
                                                    else{
                                                        $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id = Login::where([
                                                        'user_id' => $sin_stud->parent_id,
                                                        'user_type' => "parent",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    $newSMS->module = "events";
                                                    $newSMS->sub_module = "events";
                                                    $newSMS->sub_module_id = $newEvent->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "Custom SMS") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Events",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }

                                            }
                                        }
                                    }
                                }
                                if ($parents) {
                                    $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                    if ($details['toSMS'] <> null) {
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from = $this->smsFrom;
                                            $newSMS->sms_to = $details['toSMS'];
                                            $newSMS->type = $abiType;
                                            if($request->start_date == $request->end_date) {
                                                if($request->start_time == $request->end_time) {
                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                                else{
                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                            }
                                            else{
                                                $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->parent_id,
                                                'user_type' => "parent",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            $newSMS->module = "events";
                                            $newSMS->sub_module = "events";
                                            $newSMS->sub_module_id = $newEvent->id;
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($abiType == "Custom SMS") {
                                                    /*if ($sms_status==1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }*/
                                                } else if ($abiType == "push") {
                                                    $login = Login::where([
                                                        'user_type' => "parent",
                                                        "user_id" => $sin_stud->parent_id
                                                    ])->first(['id']);
                                                    $fcm_devices = FCMDevice::where([
                                                        'login_id' => $login->id,
                                                        'status' => 1
                                                    ])->get(['registration_id']);
                                                    if ($fcm_devices->count() > 0) {
                                                        $details_new = [
                                                            'to' => [],
                                                            'title' => "Events",
                                                            'body' => $newSMS->message
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                }
                                            }

                                    }
                                }
                            }
                        }

                    }
                }
                elseif ($pub_type == "direct") {
                    $login = DB::table('logins')
                        ->where([
                            'unique_id' => $request->unique_id
                        ])->first();
                    if($login->user_type == "student") {
                        $section_studs = DB::table('admitted_students as ads')
                            ->join('academic_student_sessions as ass', 'ass.student_id', '=', 'ads.id')
                            ->where([
                                ['ass.session_id', $this->currentSessionId],
                                ['ass.status', "active"],
                                ['ass.deleted_at', null],
                                ['ads.status', "active"],
                                ['ads.deleted_at', null],
                                ['ads.id', $login->user_id],
                            ])
                            ->select('ads.id', 'ads.parent_id')
                            ->get();

                        foreach ($section_studs as $sin_stud) {
                            $type   =  $request->abiType;
                            foreach ($type as $abiType){
                                if($abiType == "email") {
                                    $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                    if ($details['toEmail'] <> null) {
                                        if($abiType <> null) {
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->parent_id,
                                                'user_type' => "parent",
                                            ])->first(['id']);
                                            if ($sent_to_login_id) {
                                                $newEmail = new SentMail;
                                                $newEmail->email_from = $user_from;
                                                $newEmail->email_to = $details['toEmail'];
                                                $newEmail->subject = $request->title;
                                                if($request->start_date == $request->end_date) {
                                                    if($request->start_time == $request->end_time) {
                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                    else{
                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                }
                                                else{
                                                    $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                                /*$newEmail->attachment = $details['file_name'];*/
                                                $newEmail->type = "Custom Email";
                                                $newEmail->email_from_id = Auth::id();
                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                $newEmail->save();
                                            }
                                        }
                                    }
                                }
                                else {
                                    $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                    if ($details['toSMS'] <> null) {
                                        if (Auth::user()->user_type == "super_admin") {
                                            $user_from = "super_admin";
                                        } else {
                                            $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                        }
                                        if ($abiType <> null) {
                                            $newSMS = new SentSMS;
                                            $newSMS->sms_from = $this->smsFrom;;
                                            $newSMS->sms_to = $details['toSMS'];
                                            $newSMS->type = $abiType;
                                            if($request->start_date == $request->end_date) {
                                                if($request->start_time == $request->end_time) {
                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                                else{
                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                            }
                                            else{
                                                $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            $newSMS->sms_from_id = Auth::id();
                                            $sent_to_login_id = Login::where([
                                                'user_id' => $sin_stud->parent_id,
                                                'user_type' => "parent",
                                            ])->first(['id']);
                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                            $newSMS->module = "events";
                                            $newSMS->sub_module = "events";
                                            $newSMS->sub_module_id = $newEvent->id;
                                            if (!SentSMS::where([
                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                'message'  => $newSMS->message
                                            ])->exists()) {
                                                $newSMS->save();
                                                if ($abiType == "Custom SMS") {
                                                    /*if ($sms_status==1) {
                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                    }*/
                                                } else if ($abiType == "push") {
                                                    $loginPush = Login::where([
                                                        'user_type' => "parent",
                                                        "user_id" => $sin_stud->parent_id
                                                    ])->first(['id']);
                                                    $fcm_devices = FCMDevice::where([
                                                        'login_id' => $loginPush->id,
                                                        'status' => 1
                                                    ])->get(['registration_id']);
                                                    if ($fcm_devices->count() > 0) {
                                                        $details_new = [
                                                            'to' => [],
                                                            'title' => "Events",
                                                            'body' => $newSMS->message
                                                        ];
                                                        $device_to = [];
                                                        foreach ($fcm_devices as $device) {
                                                            $device_to[] = $device->registration_id;
                                                        }
                                                        $details_new['to'] = $device_to;
                                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                    }
                                                } else {
                                                }
                                            }
                                        }
                                    }
                                }
                            }

                        }
                    }
                    elseif ($login->user_type == "teacher"){
                        $type   =  $request->abiType;
                        foreach ($type as $abiType) {
                            if ($abiType == "email") {
                                $details['toEmail'] = MyHelper::getUserContactDetail("teacher", $login->user_id, "email");
                                if ($details['toEmail'] <> null) {
                                    if ($abiType <> null) {
                                        $sent_to_login_id = Login::where([
                                            'user_id' => $login->user_id,
                                            'user_type' => "teacher",
                                        ])->first(['id']);
                                        if ($sent_to_login_id) {
                                            $newEmail = new SentMail;
                                            $newEmail->email_from = $user_from;
                                            $newEmail->email_to = $details['toEmail'];
                                            $newEmail->subject = $request->title;
                                            if ($request->start_date == $request->end_date) {
                                                if ($request->start_time == $request->end_time) {
                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                } else {
                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                            } else {
                                                $newEmail->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            /*$newEmail->attachment = $details['file_name'];*/
                                            $newEmail->type = "Custom Email";
                                            $newEmail->email_from_id = Auth::id();
                                            $newEmail->email_to_id = $sent_to_login_id->id;
                                            $newEmail->save();
                                        }
                                    }
                                }
                            }
                            else {
                                $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $login->user_id, "phone");
                                if ($details['toSMS'] <> null) {
                                    if ($abiType <> null) {
                                        $newSMS = new SentSMS;
                                        $newSMS->sms_from = $this->smsFrom;;
                                        $newSMS->sms_to = $details['toSMS'];
                                        $newSMS->type = $abiType;
                                        if ($request->start_date == $request->end_date) {
                                            if ($request->start_time == $request->end_time) {
                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            } else {
                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                        } else {
                                            $newSMS->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                        }
                                        $newSMS->sms_from_id = Auth::id();
                                        $sent_to_login_id = Login::where([
                                            'user_id' => $login->user_id,
                                            'user_type' => "teacher",
                                        ])->first(['id']);
                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                        $newSMS->module = "events";
                                        $newSMS->sub_module = "events";
                                        $newSMS->sub_module_id = $newEvent->id;
                                        if (!SentSMS::where([
                                            'sms_to_id' => $newSMS->sms_to_id,
                                            'message' => $newSMS->message
                                        ])->exists()) {
                                            $newSMS->save();
                                            if ($abiType == "sms") {
                                                /*if ($sms_status==1) {
                                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                }*/
                                            } else if ($abiType == "push") {
                                                $login = Login::where([
                                                    'user_type' => "teacher",
                                                    "user_id" => $login->user_id
                                                ])->first(['id']);
                                                $fcm_devices = FCMDevice::where([
                                                    'login_id' => $login->id,
                                                    'status' => 1
                                                ])->get(['registration_id']);
                                                if ($fcm_devices->count() > 0) {
                                                    $details_new = [
                                                        'to' => [],
                                                        'title' => "Events",
                                                        'body' => $newSMS->message
                                                    ];
                                                    $device_to = [];
                                                    foreach ($fcm_devices as $device) {
                                                        $device_to[] = $device->registration_id;
                                                    }
                                                    $details_new['to'] = $device_to;
                                                    PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                }
                                            } else {
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }
                    elseif ($login->user_type == "staff"){
                        $type   =  $request->abiType;
                        foreach ($type as $abiType){
                            if($abiType == "email") {
                                $details['toEmail'] = MyHelper::getUserContactDetail("staff", $login->user_id, "email");
                                if ($details['toEmail'] <> null) {
                                    if($abiType <> null) {
                                        $sent_to_login_id = Login::where([
                                            'user_id' => $login->user_id,
                                            'user_type' => "staff",
                                        ])->first(['id']);
                                        if ($sent_to_login_id) {
                                            $newEmail = new SentMail;
                                            $newEmail->email_from = $user_from;
                                            $newEmail->email_to = $details['toEmail'];
                                            $newEmail->subject = $request->title;
                                            if ($request->start_date == $request->end_date) {
                                                if ($request->start_time == $request->end_time) {
                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                } else {
                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                            } else {
                                                $newEmail->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            /*$newEmail->attachment = $details['file_name'];*/
                                            $newEmail->type = "Custom Email";
                                            $newEmail->email_from_id = Auth::id();
                                            $newEmail->email_to_id = $sent_to_login_id->id;
                                            $newEmail->save();
                                        }
                                    }
                                }
                            }
                            else {
                                $details['toSMS'] = MyHelper::getUserContactDetail("staff", $login->user_id, "phone");
                                if ($details['toSMS'] <> null) {
                                    if($abiType <> null) {
                                        $newSMS = new SentSMS;
                                        $newSMS->sms_from = $this->smsFrom;;
                                        $newSMS->sms_to = $details['toSMS'];
                                        $newSMS->type = $abiType;
                                        if($request->start_date == $request->end_date) {
                                            if($request->start_time == $request->end_time) {
                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            else{
                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                        }
                                        else{
                                            $newSMS->message =  '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                        }
                                        $newSMS->sms_from_id = Auth::id();
                                        $sent_to_login_id = Login::where([
                                            'user_id' => $login->user_id,
                                            'user_type' => "staff",
                                        ])->first(['id']);
                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                        $newSMS->module = "events";
                                        $newSMS->sub_module = "events";
                                        $newSMS->sub_module_id = $newEvent->id;
                                        if (!SentSMS::where([
                                            'sms_to_id'=> $newSMS->sms_to_id,
                                            'message'  => $newSMS->message
                                        ])->exists()) {
                                            $newSMS->save();
                                            if ($abiType == "sms") {
                                                /*if ($sms_status==1) {
                                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                }*/
                                            } else if ($abiType == "push") {
                                                $login = Login::where([
                                                    'user_type' => "staff",
                                                    "user_id" => $login->user_id
                                                ])->first(['id']);
                                                $fcm_devices = FCMDevice::where([
                                                    'login_id' => $login->id,
                                                    'status' => 1
                                                ])->get(['registration_id']);
                                                if ($fcm_devices->count() > 0) {
                                                    $details_new = [
                                                        'to' => [],
                                                        'title' => "Events",
                                                        'body' => $newSMS->message
                                                    ];
                                                    $device_to = [];
                                                    foreach ($fcm_devices as $device) {
                                                        $device_to[] = $device->registration_id;
                                                    }
                                                    $details_new['to'] = $device_to;
                                                    PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                }
                                            } else {
                                            }
                                        }
                                    }
                                }
                            }
                        }
                    }

                }
                if ($pub_type !== "all" && $pub_type !== "direct") {
                        /*foreach ($section_ids as $sec_id) {*/
                    $classes = $request->class_sections;
                    foreach ($classes as $cls) {
                        $sections = MyHelper::academic('sections', $this->currentSessionId, $cls);
                        foreach ($sections as $sec) {
                            $section_ids[] = $sec->id;
                        }
                    }
                        if ($students || $parents) {
                            if ($request->Select_Student == "Class_Section_students") {
                                $section_studs = DB::table('admitted_students as ads')
                                    ->join('academic_student_sessions as ass', 'ass.student_id', '=', 'ads.id')
                                    ->where([
                                        ['ass.session_id', $this->currentSessionId],
                                        ['ass.status', "active"],
                                        ['ass.deleted_at', null],
                                        ['ads.status', "active"],
                                        ['ads.deleted_at', null],
                                        //['ass.section_id', $sec_id]
                                    ])
                                    ->whereIn('ads.id', $request->students)
                                    ->select('ads.id', 'ads.parent_id')
                                    ->get();

                                foreach ($section_studs as $sin_stud) {
                                    $type   =  $request->abiType;
                                    foreach ($type as $abiType){
                                        if($abiType == "email") {
                                            if ($students) {
                                                $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                                if ($details['toEmail'] <> null) {
                                                    if($abiType <> null) {
                                                        $sent_to_login_id = Login::where([
                                                            'user_id' => $sin_stud->id,
                                                            'user_type' => "student",
                                                        ])->first(['id']);
                                                        if ($sent_to_login_id) {
                                                            $newEmail = new SentMail;
                                                            $newEmail->email_from = $user_from;
                                                            $newEmail->email_to = $details['toEmail'];
                                                            $newEmail->subject = $request->title;
                                                            if($request->start_date == $request->end_date) {
                                                                if($request->start_time == $request->end_time) {
                                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                                else{
                                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                            }
                                                            else{
                                                                $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                            /*$newEmail->attachment = $details['file_name'];*/
                                                            $newEmail->type = "Custom Email";
                                                            $newEmail->email_from_id = Auth::id();
                                                            $newEmail->email_to_id = $sent_to_login_id->id;
                                                            $newEmail->save();
                                                        }
                                                    }
                                                }
                                                else{
                                                    if (!$parents) {
                                                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                        if ($details['toEmail'] <> null) {
                                                            if($abiType <> null) {
                                                                $sent_to_login_id = Login::where([
                                                                    'user_id' => $sin_stud->parent_id,
                                                                    'user_type' => "parent",
                                                                ])->first(['id']);
                                                                if ($sent_to_login_id) {
                                                                    $newEmail = new SentMail;
                                                                    $newEmail->email_from = $user_from;
                                                                    $newEmail->email_to = $details['toEmail'];
                                                                    $newEmail->subject = $request->title;
                                                                    if($request->start_date == $request->end_date) {
                                                                        if($request->start_time == $request->end_time) {
                                                                            $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                        }
                                                                        else{
                                                                            $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                        }
                                                                    }
                                                                    else{
                                                                        $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                    }
                                                                    /*$newEmail->attachment = $details['file_name'];*/
                                                                    $newEmail->type = "Custom Email";
                                                                    $newEmail->email_from_id = Auth::id();
                                                                    $newEmail->email_to_id = $sent_to_login_id->id;
                                                                    $newEmail->save();
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            if ($parents) {
                                                $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                if ($details['toEmail'] <> null) {
                                                    if($abiType <> null) {
                                                        $sent_to_login_id = Login::where([
                                                            'user_id' => $sin_stud->parent_id,
                                                            'user_type' => "parent",
                                                        ])->first(['id']);
                                                        if ($sent_to_login_id) {
                                                            $newEmail = new SentMail;
                                                            $newEmail->email_from = $user_from;
                                                            $newEmail->email_to = $details['toEmail'];
                                                            $newEmail->subject = $request->title;
                                                            if($request->start_date == $request->end_date) {
                                                                if($request->start_time == $request->end_time) {
                                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                                else{
                                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                            }
                                                            else{
                                                                $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                            /*$newEmail->attachment = $details['file_name'];*/
                                                            $newEmail->type = "Custom Email";
                                                            $newEmail->email_from_id = Auth::id();
                                                            $newEmail->email_to_id = $sent_to_login_id->id;
                                                            $newEmail->save();
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                        else {
                                            if ($students) {
                                                $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                                if ($details['toSMS'] <> null) {
                                                    if (Auth::user()->user_type == "super_admin") {
                                                        $user_from = "super_admin";
                                                    } else {
                                                        $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                                    }

                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from = $this->smsFrom;;
                                                    $newSMS->sms_to = $details['toSMS'];
                                                    $newSMS->type = $abiType;
                                                    if($request->start_date == $request->end_date) {
                                                        if($request->start_time == $request->end_time) {
                                                            $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                        else{
                                                            $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                    }
                                                    else{
                                                        $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id = Login::where([
                                                        'user_id' => $sin_stud->id,
                                                        'user_type' => "student",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    $newSMS->module = "events";
                                                    $newSMS->sub_module = "events";
                                                    $newSMS->sub_module_id = $newEvent->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "Custom SMS") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Events",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }

                                                }
                                                else{
                                                    if (!$parents) {
                                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                        if ($details['toSMS'] <> null) {
                                                            $newSMS = new SentSMS;
                                                            $newSMS->sms_from = $this->smsFrom;
                                                            $newSMS->sms_to = $details['toSMS'];
                                                            $newSMS->type = $abiType;
                                                            if($request->start_date == $request->end_date) {
                                                                if($request->start_time == $request->end_time) {
                                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                                else{
                                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                            }
                                                            else{
                                                                $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                            $newSMS->sms_from_id = Auth::id();
                                                            $sent_to_login_id = Login::where([
                                                                'user_id' => $sin_stud->parent_id,
                                                                'user_type' => "parent",
                                                            ])->first(['id']);
                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                            $newSMS->module = "events";
                                                            $newSMS->sub_module = "events";
                                                            $newSMS->sub_module_id = $newEvent->id;
                                                            if (!SentSMS::where([
                                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                                'message'  => $newSMS->message
                                                            ])->exists()) {
                                                                $newSMS->save();
                                                                if ($abiType == "Custom SMS") {
                                                                    /*if ($sms_status==1) {
                                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                    }*/
                                                                } else if ($abiType == "push") {
                                                                    $login = Login::where([
                                                                        'user_type' => "parent",
                                                                        "user_id" => $sin_stud->parent_id
                                                                    ])->first(['id']);
                                                                    $fcm_devices = FCMDevice::where([
                                                                        'login_id' => $login->id,
                                                                        'status' => 1
                                                                    ])->get(['registration_id']);
                                                                    if ($fcm_devices->count() > 0) {
                                                                        $details_new = [
                                                                            'to' => [],
                                                                            'title' => "Events",
                                                                            'body' => $newSMS->message
                                                                        ];
                                                                        $device_to = [];
                                                                        foreach ($fcm_devices as $device) {
                                                                            $device_to[] = $device->registration_id;
                                                                        }
                                                                        $details_new['to'] = $device_to;
                                                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                                    }
                                                                } else {
                                                                }
                                                            }

                                                        }
                                                    }
                                                }
                                            }
                                            if ($parents) {
                                                $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                if ($details['toSMS'] <> null) {
                                                    $newSMS = new SentSMS;
                                                    $newSMS->sms_from = $this->smsFrom;
                                                    $newSMS->sms_to = $details['toSMS'];
                                                    $newSMS->type = $abiType;
                                                    if($request->start_date == $request->end_date) {
                                                        if($request->start_time == $request->end_time) {
                                                            $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                        else{
                                                            $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                    }
                                                    else{
                                                        $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                    }
                                                    $newSMS->sms_from_id = Auth::id();
                                                    $sent_to_login_id = Login::where([
                                                        'user_id' => $sin_stud->parent_id,
                                                        'user_type' => "parent",
                                                    ])->first(['id']);
                                                    $newSMS->sms_to_id = $sent_to_login_id->id;
                                                    $newSMS->module = "events";
                                                    $newSMS->sub_module = "events";
                                                    $newSMS->sub_module_id = $newEvent->id;
                                                    if (!SentSMS::where([
                                                        'sms_to_id'=> $newSMS->sms_to_id,
                                                        'message'  => $newSMS->message
                                                    ])->exists()) {
                                                        $newSMS->save();
                                                        if ($abiType == "Custom SMS") {
                                                            /*if ($sms_status==1) {
                                                                otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                            }*/
                                                        } else if ($abiType == "push") {
                                                            $login = Login::where([
                                                                'user_type' => "parent",
                                                                "user_id" => $sin_stud->parent_id
                                                            ])->first(['id']);
                                                            $fcm_devices = FCMDevice::where([
                                                                'login_id' => $login->id,
                                                                'status' => 1
                                                            ])->get(['registration_id']);
                                                            if ($fcm_devices->count() > 0) {
                                                                $details_new = [
                                                                    'to' => [],
                                                                    'title' => "Events",
                                                                    'body' => $newSMS->message
                                                                ];
                                                                $device_to = [];
                                                                foreach ($fcm_devices as $device) {
                                                                    $device_to[] = $device->registration_id;
                                                                }
                                                                $details_new['to'] = $device_to;
                                                                PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                            }
                                                        } else {
                                                        }
                                                    }

                                                }
                                            }
                                        }
                                    }
                                }
                            }
                            elseif($request->Select_Student == "All_students"){
                                $section_studs = DB::table('admitted_students as ads')
                                    ->join('academic_student_sessions as ass', 'ass.student_id', '=', 'ads.id')
                                    ->where([
                                        ['ass.session_id', $this->currentSessionId],
                                        ['ass.status', "active"],
                                        ['ass.deleted_at', null],
                                        ['ads.status', "active"],
                                        ['ads.deleted_at', null],

                                    ])
                                    ->whereIn('ads.section_id',$section_ids)
                                    ->select('ads.id', 'ads.parent_id', 'ads.section_id')
                                    ->get();

                            //    dd($section_studs);

                                foreach ($section_studs as $sin_stud) {
                                    $check_active   =   MyHelper::retrieveUserStatus("student",$sin_stud->id);
                                    if($check_active->status=="active") {
                                        $type   =  $request->abiType;
                                        foreach ($type as $abiType){
                                            if($abiType == "email") {
                                                if ($students) {
                                                    $details['toEmail'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "email");
                                                    if ($details['toEmail'] <> null) {
                                                        if($abiType <> null) {
                                                            $sent_to_login_id = Login::where([
                                                                'user_id' => $sin_stud->id,
                                                                'user_type' => "student",
                                                            ])->first(['id']);
                                                            if ($sent_to_login_id) {
                                                                $newEmail = new SentMail;
                                                                $newEmail->email_from = $user_from;
                                                                $newEmail->email_to = $details['toEmail'];
                                                                $newEmail->subject = $request->title;
                                                                if($request->start_date == $request->end_date) {
                                                                    if($request->start_time == $request->end_time) {
                                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                    }
                                                                    else{
                                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                    }
                                                                }
                                                                else{
                                                                    $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                                /*$newEmail->attachment = $details['file_name'];*/
                                                                $newEmail->type = "Custom Email";
                                                                $newEmail->email_from_id = Auth::id();
                                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                                $newEmail->save();
                                                            }
                                                        }
                                                    }
                                                    else{
                                                        if (!$parents) {
                                                            $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                            if ($details['toEmail'] <> null) {
                                                                if($abiType <> null) {
                                                                    $sent_to_login_id = Login::where([
                                                                        'user_id' => $sin_stud->parent_id,
                                                                        'user_type' => "parent",
                                                                    ])->first(['id']);
                                                                    if ($sent_to_login_id) {
                                                                        $newEmail = new SentMail;
                                                                        $newEmail->email_from = $user_from;
                                                                        $newEmail->email_to = $details['toEmail'];
                                                                        $newEmail->subject = $request->title;
                                                                        if($request->start_date == $request->end_date) {
                                                                            if($request->start_time == $request->end_time) {
                                                                                $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                            }
                                                                            else{
                                                                                $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                            }
                                                                        }
                                                                        else{
                                                                            $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                        }
                                                                        /*$newEmail->attachment = $details['file_name'];*/
                                                                        $newEmail->type = "Custom Email";
                                                                        $newEmail->email_from_id = Auth::id();
                                                                        $newEmail->email_to_id = $sent_to_login_id->id;
                                                                        $newEmail->save();
                                                                    }
                                                                }
                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                            else {
                                                if ($students) {
                                                    $details['toSMS'] = MyHelper::getUserContactDetail("student", $sin_stud->id, "phone");
                                                    if ($details['toSMS'] <> null) {
                                                        if (Auth::user()->user_type == "super_admin") {
                                                            $user_from = "super_admin";
                                                        } else {
                                                            $user_from = MyHelper::getUserContactDetail(Auth::user()->user_type, Auth::user()->user_id, "phone");
                                                        }

                                                        $newSMS = new SentSMS;
                                                        $newSMS->sms_from = $this->smsFrom;;
                                                        $newSMS->sms_to = $details['toSMS'];
                                                        $newSMS->type = $abiType;
                                                        if($request->start_date == $request->end_date) {
                                                            if($request->start_time == $request->end_time) {
                                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                            else{
                                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                        }
                                                        else{
                                                            $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                        $newSMS->sms_from_id = Auth::id();
                                                        $sent_to_login_id = Login::where([
                                                            'user_id' => $sin_stud->id,
                                                            'user_type' => "student",
                                                        ])->first(['id']);
                                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                                        $newSMS->module = "events";
                                                        $newSMS->sub_module = "events";
                                                        $newSMS->sub_module_id = $newEvent->id;
                                                        if (!SentSMS::where([
                                                            'sms_to_id'=> $newSMS->sms_to_id,
                                                            'message'  => $newSMS->message
                                                        ])->exists()) {
                                                            $newSMS->save();
                                                            if ($abiType == "Custom SMS") {
                                                                /*if ($sms_status==1) {
                                                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                }*/
                                                            } else if ($abiType == "push") {
                                                                $login = Login::where([
                                                                    'user_type' => "parent",
                                                                    "user_id" => $sin_stud->parent_id
                                                                ])->first(['id']);
                                                                $fcm_devices = FCMDevice::where([
                                                                    'login_id' => $login->id,
                                                                    'status' => 1
                                                                ])->get(['registration_id']);
                                                                if ($fcm_devices->count() > 0) {
                                                                    $details_new = [
                                                                        'to' => [],
                                                                        'title' => "Events",
                                                                        'body' => $newSMS->message
                                                                    ];
                                                                    $device_to = [];
                                                                    foreach ($fcm_devices as $device) {
                                                                        $device_to[] = $device->registration_id;
                                                                    }
                                                                    $details_new['to'] = $device_to;
                                                                    PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                                }
                                                            } else {
                                                            }
                                                        }

                                                    }
                                                    else{
                                                        if (!$parents) {
                                                            $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                            if ($details['toSMS'] <> null) {
                                                                $newSMS = new SentSMS;
                                                                $newSMS->sms_from = $this->smsFrom;
                                                                $newSMS->sms_to = $details['toSMS'];
                                                                $newSMS->type = $abiType;
                                                                if($request->start_date == $request->end_date) {
                                                                    if($request->start_time == $request->end_time) {
                                                                        $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                    }
                                                                    else{
                                                                        $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                    }
                                                                }
                                                                else{
                                                                    $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                                $newSMS->sms_from_id = Auth::id();
                                                                $sent_to_login_id = Login::where([
                                                                    'user_id' => $sin_stud->parent_id,
                                                                    'user_type' => "parent",
                                                                ])->first(['id']);
                                                                $newSMS->sms_to_id = $sent_to_login_id->id;
                                                                $newSMS->module = "events";
                                                                $newSMS->sub_module = "events";
                                                                $newSMS->sub_module_id = $newEvent->id;
                                                                if (!SentSMS::where([
                                                                    'sms_to_id'=> $newSMS->sms_to_id,
                                                                    'message'  => $newSMS->message
                                                                ])->exists()) {
                                                                    $newSMS->save();
                                                                    if ($abiType == "Custom SMS") {
                                                                        /*if ($sms_status==1) {
                                                                            otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                        }*/
                                                                    } else if ($abiType == "push") {
                                                                        $login = Login::where([
                                                                            'user_type' => "parent",
                                                                            "user_id" => $sin_stud->parent_id
                                                                        ])->first(['id']);
                                                                        $fcm_devices = FCMDevice::where([
                                                                            'login_id' => $login->id,
                                                                            'status' => 1
                                                                        ])->get(['registration_id']);
                                                                        if ($fcm_devices->count() > 0) {
                                                                            $details_new = [
                                                                                'to' => [],
                                                                                'title' => "Events",
                                                                                'body' => $newSMS->message
                                                                            ];
                                                                            $device_to = [];
                                                                            foreach ($fcm_devices as $device) {
                                                                                $device_to[] = $device->registration_id;
                                                                            }
                                                                            $details_new['to'] = $device_to;
                                                                            PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                                        }
                                                                    } else {
                                                                    }
                                                                }

                                                            }
                                                        }
                                                    }
                                                }
                                            }
                                        }
                                    }
                                }

                            }
                            if ($parents) {
                                if ($request->Select_Student == "Class_Section_students"){
                                    $section_studs = DB::table('admitted_students as ads')
                                        ->join('academic_student_sessions as ass', 'ass.student_id', '=', 'ads.id')
                                        ->where([
                                            ['ass.session_id', $this->currentSessionId],
                                            ['ass.status', "active"],
                                            ['ass.deleted_at', null],
                                            ['ads.status', "active"],
                                            ['ads.deleted_at', null],
                                            //['ass.section_id', $sec_id]
                                        ])
                                        ->whereIn('ads.id', $request->students)
                                        ->select('ads.id', 'ads.parent_id')
                                        ->get();
                                    foreach ($section_studs as $sin_stud) {
                                        $type   =  $request->abiType;
                                        foreach ($type as $abiType){
                                            if($abiType == "email") {
                                                    $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                    if ($details['toEmail'] <> null) {
                                                        if($abiType <> null) {
                                                            $sent_to_login_id = Login::where([
                                                                'user_id' => $sin_stud->parent_id,
                                                                'user_type' => "parent",
                                                            ])->first(['id']);
                                                            if ($sent_to_login_id) {
                                                                $newEmail = new SentMail;
                                                                $newEmail->email_from = $user_from;
                                                                $newEmail->email_to = $details['toEmail'];
                                                                $newEmail->subject = $request->title;
                                                                if($request->start_date == $request->end_date) {
                                                                    if($request->start_time == $request->end_time) {
                                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                    }
                                                                    else{
                                                                        $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                    }
                                                                }
                                                                else{
                                                                    $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                                /*$newEmail->attachment = $details['file_name'];*/
                                                                $newEmail->type = "Custom Email";
                                                                $newEmail->email_from_id = Auth::id();
                                                                $newEmail->email_to_id = $sent_to_login_id->id;
                                                                $newEmail->save();
                                                            }
                                                        }
                                                    }

                                            }
                                            else {
                                                    $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                    if ($details['toSMS'] <> null) {
                                                        $newSMS = new SentSMS;
                                                        $newSMS->sms_from = $this->smsFrom;
                                                        $newSMS->sms_to = $details['toSMS'];
                                                        $newSMS->type = $abiType;
                                                        if($request->start_date == $request->end_date) {
                                                            if($request->start_time == $request->end_time) {
                                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                            else{
                                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                        }
                                                        else{
                                                            $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                        }
                                                        $newSMS->sms_from_id = Auth::id();
                                                        $sent_to_login_id = Login::where([
                                                            'user_id' => $sin_stud->parent_id,
                                                            'user_type' => "parent",
                                                        ])->first(['id']);
                                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                                        $newSMS->module = "events";
                                                        $newSMS->sub_module = "events";
                                                        $newSMS->sub_module_id = $newEvent->id;
                                                        if (!SentSMS::where([
                                                            'sms_to_id'=> $newSMS->sms_to_id,
                                                            'message'  => $newSMS->message
                                                        ])->exists()) {
                                                            $newSMS->save();
                                                            if ($abiType == "Custom SMS") {
                                                                /*if ($sms_status==1) {
                                                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                }*/
                                                            } else if ($abiType == "push") {
                                                                $login = Login::where([
                                                                    'user_type' => "parent",
                                                                    "user_id" => $sin_stud->parent_id
                                                                ])->first(['id']);
                                                                $fcm_devices = FCMDevice::where([
                                                                    'login_id' => $login->id,
                                                                    'status' => 1
                                                                ])->get(['registration_id']);
                                                                if ($fcm_devices->count() > 0) {
                                                                    $details_new = [
                                                                        'to' => [],
                                                                        'title' => "Events",
                                                                        'body' => $newSMS->message
                                                                    ];
                                                                    $device_to = [];
                                                                    foreach ($fcm_devices as $device) {
                                                                        $device_to[] = $device->registration_id;
                                                                    }
                                                                    $details_new['to'] = $device_to;
                                                                    PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                                }
                                                            } else {
                                                            }
                                                        }

                                                    }

                                            }
                                        }
                                    }

                                }
                                elseif($request->Select_Student == "All_students"){
                                    $sections = \App\models\Section::where(['classid' => $request->class_sections])->get();
                                    foreach ($sections as $sec_key=>$sec){
                                        $section_studs = DB::table('admitted_students as ads')
                                            ->join('academic_student_sessions as ass', 'ass.student_id', '=', 'ads.id')
                                            ->where([
                                                ['ass.session_id', $this->currentSessionId],
                                                ['ass.status', "active"],
                                                ['ass.deleted_at', null],
                                                ['ads.status', "active"],
                                                ['ads.deleted_at', null],
                                                ['ass.section_id', $sec->id]
                                            ])
                                            ->select('ads.id', 'ads.parent_id')
                                            ->get();
                                        $sections[$sec_key]->studs = $section_studs;
                                    }
                                    //dd($sections);
                                    foreach ($sections as $section) {
                                        foreach ($section->studs as $sin_stud) {
                                            $check_active   =   MyHelper::retrieveUserStatus("student",$sin_stud->id);
                                            if($check_active->status=="active") {
                                                $type   =  $request->abiType;
                                                foreach ($type as $abiType){
                                                    if($abiType == "email") {
                                                        $details['toEmail'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "email");
                                                        if ($details['toEmail'] <> null) {
                                                            if($abiType <> null) {
                                                                $sent_to_login_id = Login::where([
                                                                    'user_id' => $sin_stud->parent_id,
                                                                    'user_type' => "parent",
                                                                ])->first(['id']);
                                                                if ($sent_to_login_id) {
                                                                    $newEmail = new SentMail;
                                                                    $newEmail->email_from = $user_from;
                                                                    $newEmail->email_to = $details['toEmail'];
                                                                    $newEmail->subject = $request->title;
                                                                    if($request->start_date == $request->end_date) {
                                                                        if($request->start_time == $request->end_time) {
                                                                            $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                        }
                                                                        else{
                                                                            $newEmail->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                        }
                                                                    }
                                                                    else{
                                                                        $newEmail->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                    }
                                                                    /*$newEmail->attachment = $details['file_name'];*/
                                                                    $newEmail->type = "Custom Email";
                                                                    $newEmail->email_from_id = Auth::id();
                                                                    $newEmail->email_to_id = $sent_to_login_id->id;
                                                                    $newEmail->save();
                                                                }
                                                            }
                                                        }

                                                    }
                                                    else {
                                                        $details['toSMS'] = MyHelper::getUserContactDetail("parent", $sin_stud->parent_id, "phone");
                                                        if ($details['toSMS'] <> null) {
                                                            $newSMS = new SentSMS;
                                                            $newSMS->sms_from = $this->smsFrom;
                                                            $newSMS->sms_to = $details['toSMS'];
                                                            $newSMS->type = $abiType;
                                                            if($request->start_date == $request->end_date) {
                                                                if($request->start_time == $request->end_time) {
                                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                                else{
                                                                    $newSMS->message = '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                                }
                                                            }
                                                            else{
                                                                $newSMS->message =  '<h3>' . '<b>' . 'Dear Parents & Students,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                            }
                                                            $newSMS->sms_from_id = Auth::id();
                                                            $sent_to_login_id = Login::where([
                                                                'user_id' => $sin_stud->parent_id,
                                                                'user_type' => "parent",
                                                            ])->first(['id']);
                                                            $newSMS->sms_to_id = $sent_to_login_id->id;
                                                            $newSMS->module = "events";
                                                            $newSMS->sub_module = "events";
                                                            $newSMS->sub_module_id = $newEvent->id;
                                                            if (!SentSMS::where([
                                                                'sms_to_id'=> $newSMS->sms_to_id,
                                                                'message'  => $newSMS->message
                                                            ])->exists()) {
                                                                $newSMS->save();
                                                                if ($abiType == "Custom SMS") {
                                                                    /*if ($sms_status==1) {
                                                                        otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                                    }*/
                                                                } else if ($abiType == "push") {
                                                                    $login = Login::where([
                                                                        'user_type' => "parent",
                                                                        "user_id" => $sin_stud->parent_id
                                                                    ])->first(['id']);
                                                                    $fcm_devices = FCMDevice::where([
                                                                        'login_id' => $login->id,
                                                                        'status' => 1
                                                                    ])->get(['registration_id']);
                                                                    if ($fcm_devices->count() > 0) {
                                                                        $details_new = [
                                                                            'to' => [],
                                                                            'title' => "Events",
                                                                            'body' => $newSMS->message
                                                                        ];
                                                                        $device_to = [];
                                                                        foreach ($fcm_devices as $device) {
                                                                            $device_to[] = $device->registration_id;
                                                                        }
                                                                        $details_new['to'] = $device_to;
                                                                        PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                                    }
                                                                } else {
                                                                }
                                                            }

                                                        }

                                                    }
                                                }
                                            }
                                        }
                                    }
                                }
                            }
                        }
                        //}
                }
                //student-parent end

                if ($teachers) {
                    //teachers start
                    if ($pub_type == "all") {
                        $all_teachers = Teacher::where('status', 'active')->get();
                    } else {
                        $all_teachers = Teacher::where('status', 'active')
                            ->whereIn('id', $request->teachers)
                            ->get();
                    }
                    foreach ($all_teachers as $sin_tea) {
                        $type   =  $request->abiType;
                        foreach ($type as $abiType){
                            if($abiType == "email") {
                                $details['toEmail'] = MyHelper::getUserContactDetail("teacher", $sin_tea->id, "email");
                                if ($details['toEmail'] <> null) {
                                    if($abiType <> null) {
                                        $sent_to_login_id = Login::where([
                                            'user_id' => $sin_tea->id,
                                            'user_type' => "teacher",
                                        ])->first(['id']);
                                        if ($sent_to_login_id) {
                                            $newEmail = new SentMail;
                                            $newEmail->email_from = $user_from;
                                            $newEmail->email_to = $details['toEmail'];
                                            $newEmail->subject = $request->title;
                                            if($request->start_date == $request->end_date) {
                                                if($request->start_time == $request->end_time) {
                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                                else{
                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                            }
                                            else{
                                                $newEmail->message =  '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            /*$newEmail->attachment = $details['file_name'];*/
                                            $newEmail->type = "Custom Email";
                                            $newEmail->email_from_id = Auth::id();
                                            $newEmail->email_to_id = $sent_to_login_id->id;
                                            $newEmail->save();
                                        }
                                    }
                                }
                            }
                            else {
                                $details['toSMS'] = MyHelper::getUserContactDetail("teacher", $sin_tea->id, "phone");
                                if ($details['toSMS'] <> null) {
                                    if($abiType <> null) {
                                        $newSMS = new SentSMS;
                                        $newSMS->sms_from = $this->smsFrom;;
                                        $newSMS->sms_to = $details['toSMS'];
                                        $newSMS->type = $abiType;
                                        if($request->start_date == $request->end_date) {
                                            if($request->start_time == $request->end_time) {
                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            else{
                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                        }
                                        else{
                                            $newSMS->message =  '<h3>' . '<b>' . 'Dear Teacher,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                        }
                                        $newSMS->sms_from_id = Auth::id();
                                        $sent_to_login_id = Login::where([
                                            'user_id' => $sin_tea->id,
                                            'user_type' => "teacher",
                                        ])->first(['id']);
                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                        $newSMS->module = "events";
                                        $newSMS->sub_module = "events";
                                        $newSMS->sub_module_id = $newEvent->id;
                                        if (!SentSMS::where([
                                            'sms_to_id'=> $newSMS->sms_to_id,
                                            'message'  => $newSMS->message
                                        ])->exists()) {
                                            $newSMS->save();
                                            if ($abiType == "sms") {
                                                /*if ($sms_status==1) {
                                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                }*/
                                            } else if ($abiType == "push") {
                                                $login = Login::where([
                                                    'user_type' => "teacher",
                                                    "user_id" => $sin_tea->id
                                                ])->first(['id']);
                                                $fcm_devices = FCMDevice::where([
                                                    'login_id' => $login->id,
                                                    'status' => 1
                                                ])->get(['registration_id']);
                                                if ($fcm_devices->count() > 0) {
                                                    $details_new = [
                                                        'to' => [],
                                                        'title' => "Events",
                                                        'body' => $newSMS->message
                                                    ];
                                                    $device_to = [];
                                                    foreach ($fcm_devices as $device) {
                                                        $device_to[] = $device->registration_id;
                                                    }
                                                    $details_new['to'] = $device_to;
                                                    PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                }
                                            } else {
                                            }
                                        }
                                    }
                                }
                            }
                        }

                    }
                    //teachers end
                }

                if ($staffs) {
                    //staff start
                    if ($pub_type == "all") {
                        $all_staffs = DynamicFieldUser::where([
                            'status' => 'active',
                            'user_type' => 'staff',
                        ])
                            ->get();
                    } else {
                        $all_staffs = DynamicFieldUser::where([
                            'status' => 'active',
                            'user_type' => 'staff',
                        ])
                            ->whereIn('id', $request->staffs)
                            ->get();
                    }
                    foreach ($all_staffs as $sin_staff) {
                        $type   =  $request->abiType;
                        foreach ($type as $abiType){
                            if($abiType == "email") {
                                $details['toEmail'] = MyHelper::getUserContactDetail("staff", $sin_staff->id, "email");
                                if ($details['toEmail'] <> null) {
                                    if($abiType <> null) {
                                        $sent_to_login_id = Login::where([
                                            'user_id' => $sin_staff->id,
                                            'user_type' => "staff",
                                        ])->first(['id']);
                                        if ($sent_to_login_id) {
                                            $newEmail = new SentMail;
                                            $newEmail->email_from = $user_from;
                                            $newEmail->email_to = $details['toEmail'];
                                            $newEmail->subject = $request->title;
                                            if ($request->start_date == $request->end_date) {
                                                if ($request->start_time == $request->end_time) {
                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                } else {
                                                    $newEmail->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                                }
                                            } else {
                                                $newEmail->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            /*$newEmail->attachment = $details['file_name'];*/
                                            $newEmail->type = "Custom Email";
                                            $newEmail->email_from_id = Auth::id();
                                            $newEmail->email_to_id = $sent_to_login_id->id;
                                            $newEmail->save();
                                        }
                                    }
                                }
                            }
                            else {
                                $details['toSMS'] = MyHelper::getUserContactDetail("staff", $sin_staff->id, "phone");
                                if ($details['toSMS'] <> null) {
                                    if($abiType <> null) {
                                        $newSMS = new SentSMS;
                                        $newSMS->sms_from = $this->smsFrom;;
                                        $newSMS->sms_to = $details['toSMS'];
                                        $newSMS->type = $abiType;
                                        if($request->start_date == $request->end_date) {
                                            if($request->start_time == $request->end_time) {
                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'at' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                            else{
                                                $newSMS->message = '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to'. ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                            }
                                        }
                                        else{
                                            $newSMS->message =  '<h3>' . '<b>' . 'Dear Staff,' . '</b>' . '</h3>' . '<br>' . '<br>' . ' ' . '<b>' . $request->title . ' ' . 'start from' . ' ' . Carbon::parse($request->start_date)->format('d M, Y') . ' ' . Carbon::parse($request->start_time)->format('g:i A') . ' ' . 'to' . ' ' . Carbon::parse($request->end_date)->format('d M, Y') . ' ' . Carbon::parse($request->end_time)->format('g:i A') . '</b>' . '<br>' . '<br>' . $request->description;
                                        }
                                        $newSMS->sms_from_id = Auth::id();
                                        $sent_to_login_id = Login::where([
                                            'user_id' => $sin_staff->id,
                                            'user_type' => "staff",
                                        ])->first(['id']);
                                        $newSMS->sms_to_id = $sent_to_login_id->id;
                                        $newSMS->module = "events";
                                        $newSMS->sub_module = "events";
                                        $newSMS->sub_module_id = $newEvent->id;
                                        if (!SentSMS::where([
                                            'sms_to_id'=> $newSMS->sms_to_id,
                                            'message'  => $newSMS->message
                                        ])->exists()) {
                                            $newSMS->save();
                                            if ($abiType == "sms") {
                                                /*if ($sms_status==1) {
                                                    otpJob::dispatch($details)->delay(now()->addSeconds(5));
                                                }*/
                                            } else if ($abiType == "push") {
                                                $login = Login::where([
                                                    'user_type' => "staff",
                                                    "user_id" => $sin_staff->id
                                                ])->first(['id']);
                                                $fcm_devices = FCMDevice::where([
                                                    'login_id' => $login->id,
                                                    'status' => 1
                                                ])->get(['registration_id']);
                                                if ($fcm_devices->count() > 0) {
                                                    $details_new = [
                                                        'to' => [],
                                                        'title' => "Events",
                                                        'body' => $newSMS->message
                                                    ];
                                                    $device_to = [];
                                                    foreach ($fcm_devices as $device) {
                                                        $device_to[] = $device->registration_id;
                                                    }
                                                    $details_new['to'] = $device_to;
                                                    PushNotificationJob::dispatch($details_new, $newSMS->module, $newSMS->sub_module, $newSMS->sub_module_id, $newSMS->id)->delay(now()->addSeconds(5));
                                                }
                                            } else {
                                            }
                                        }
                                    }
                                }
                            }
                        }

                    }
                    //staff end
                }


                if ($request->type == "private") {
                    $len = sizeof($request->ticket_name);
                    for ($i = 0; $i < $len; $i++) {
                        $ticket = new EventTicket();
                        $ticket->event_id = $newEvent->id;

                        foreach ($request->ticket_name as $key => $title) {
                            if ($key == $i) {
                                $ticket->title = $title;
                            }
                        }
                        foreach ($request->ticket_price as $key => $price) {
                            if ($key == $i) {
                                $ticket->price = $price;
                            }
                        }
                        foreach ($request->t_min_atnd as $key => $min) {
                            if ($key == $i) {
                                $ticket->min_attendees = $min;
                            }
                        }
                        foreach ($request->t_max_atnd as $key => $max) {
                            if ($key == $i) {
                                $ticket->max_attendees = $max;
                            }
                        }
                        foreach ($request->tic_type as $key => $type) {
                            if ($key == $i) {
                                $ticket->ticket_type = $type;
                            }
                        }
                        $ticket->status = 1;
                        $ticket->save();

                    }
                }

              /*  DB::commit();*/
                return redirect()->back()->with('success', "Event Created Successfully");
                /*toast('Event Created Successfully','success')->autoclose(10000);
                return redirect(route('events'));*/
            } else {
                return redirect()->back()->with('error', "Something went wrong");
                /*print('error');
                toast('Something went wrong! Please try again','error')->autoclose(10000);
                return redirect(route('events'));*/
            }
        /*}
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }*/
    }


    //method to view event page
    public function index($id=null)
    {
        $retrieveEvent = null;
        $ticket = null;
        if ($id<>null)
        {
            $retrieveEvent = Event::findOrFail($id);
            $ticket = EventTicket::where(['event_id' => $id, 'status' => 1])->get();
            $detail = MyHelper::allTeachersStaffs();
            $login_user_type_id =   Login::findOrFail($retrieveEvent->organiser,['user_type','user_id']);
            $retrieveEvent->id_type =   $login_user_type_id->user_id.":".$login_user_type_id->user_type;
//            dd($detail,$retrieveEvent);
        }

        $events      =   [];
        $allEvents   =   Event::orderBy('start_date','ASC')->get();
        $category = Eventcategory::where('status', 1)->get();
        foreach ($allEvents as $singleEvent)
        {
            $events[]  =  Calendar::event(
                "$singleEvent->title",
                false,
                "$singleEvent->start_date".'T'."$singleEvent->start_time",
                "$singleEvent->end_date".'T'."$singleEvent->end_time",
                "event"."$singleEvent->id",
                [
                    'url' => route('events',$singleEvent->id),
                    'color' =>  $singleEvent->event_color
                ]
            );
        }

        $calendar   =   \Calendar::addEvents($events)
            ->setOPtions([
                'firstday' => 1
            ])->setCallbacks([

            ]);
//        dd($calendar);

       /* return view('events.events',[
            'calendar'      => $calendar,
            'retrieveEvent' => $retrieveEvent,
            'category'      => $category,
            'ticket'        => $ticket,
            'allEvents'     => $allEvents
        ]);*/
        $allClasses         =   MyHelper::academic("classes",$this->currentSessionId,null);
        $allTeachers        =   (object)MyHelper::allUsers("teachers");
        $allStaffs          =   (object)MyHelper::allUsers("staffs");
        $checkDate  =   Carbon::now()->format('Y-m-d');
        $todays_events  =   Event::where('status','active')->whereDate('start_date','<=', $checkDate)
            ->whereDate('end_date','>=', $checkDate)
            ->get();
//        dd($todays_events);
        $allDepartments                   =  Department::where('status','active')->orderBy('name','ASC')->get();
        $allCourses                =  AcademicCourse::where('status','active')->orderBy('name','ASC')->get();
        $allSpecialization                =  AcademicSpecialization::where('status','active')->orderBy('name','ASC')->get();
        return view('events.events_new',[
            'calendar'      => $calendar,
            'retrieveEvent' => $retrieveEvent,
            'category'      => $category,
            'ticket'        => $ticket,
            'allEvents'     => $allEvents,
            'allClasses'    =>  $allClasses,
            'allTeachers'   =>  $allTeachers,
            'allStaffs'     =>  $allStaffs,
            'todays_events' =>  $todays_events,
            'allDepartments'    =>  $allDepartments,
            'allCourses'    =>  $allCourses,
            'allSpecialization' =>  $allSpecialization
        ]);
    }


    //save event category
    public function saveEventCategory(Request $request)
    {
        $newCategory = new EventCategory();
        $newCategory->category = $request->category;
        $newCategory->status = 1;
        $category = EventCategory::where('status',1)->get();
        if($newCategory->save())
        {
            $category = EventCategory::where('status',1)->get();
            return response([
                'category' => $category,
                'status' => 'success'
            ]);
        }
        else
        {
            $category = EventCategory::where('status',1)->get();
            return response([
                'category' => $category,
                'status' => 'fail'
            ]);
        }
    }

    //register for event --non admin side
    public function registerEvent()
    {
        $events = Event::where('status','active')->get();

        $confirmed = DB::table('events')
            ->join('event_tickets','event_tickets.event_id','=','events.id')
            ->join('event_attendees','event_attendees.ticket_id','=','event_tickets.id')
            ->where([
                'events.status' => 'active',
                'event_attendees.status' => 1,
                'event_tickets.status' => 1
            ])
            ->select('events.id as eventId','event_attendees.*')
            ->get();

        $outsider = DB::table('events')
            ->join('outsider_event_attendees','outsider_event_attendees.event_id','=','events.id')
            ->where([
                'events.status' => 'active',
                'outsider_event_attendees.status' => 1,
            ])
            ->select('events.id as eventId','outsider_event_attendees.*')
            ->get();

        // dd($confirmed);
        $data = ['events' => $events,'confirmed' => $confirmed, 'outsider' => $outsider];

        return view('events.register_events',$data);

    }

    public function getTicketsAjax(Request $request)
    {
        $tickets = EventTicket::where(['event_id' => $request->id,'status' => 1, 'ticket_type' => "private"])->get();

        $data = ['tickets' => $tickets];

        return $data;
    }

    public function inviteAttendees(Request $request)
    {
        if($request->type == "student")
        {
            return MyHelper::getUser('students');
        }
        elseif($request->type == "teacher")
        {
            return MyHelper::getUser('teachers');
        }
        elseif($request->type == "staff")
        {
            return MyHelper::getUser('staffs');
        }
        else
        {
            return "error";
        }

    }

    //save attendees
    public function saveAttendees(Request $request)
    {

        if($request->exists('studentAttendees'))
        {
            $keys = array_keys($request->studentAttendees);

            for($i = 0; $i < count($keys); $i++)
            {

                foreach($request->studentAttendees[$keys[$i]] as $key => $value)
                {
                    $newAttendee = new EventAttendee();

                    foreach($request->ticketId as $key => $tic)
                    {
                        if($i == $key)
                        {
                            $newAttendee->ticket_id = $tic;
                            $event = EventTicket::where(['id' => $tic])->first();
                        }
                    }

                    $newAttendee->attendee_id = $value;
                    $newAttendee->event_id = $event->event_id;
                    $newAttendee->attendee_status = 'expected';

                    $ticket = EventTicket::where(['id' => $newAttendee->ticket_id])->first();

                    if($ticket->price == 0 || $ticket->price == null)
                    {
                        $newAttendee->payment_status = null;
                    }
                    else
                    {
                        $newAttendee->payment_status = 'not paid';
                    }

                    $newAttendee->attendee_type = 'students';
                    $newAttendee->status = 1;

                    $newAttendee->save();

                }


            }

        }


        if($request->exists('teacherAttendees'))
        {
            $keys = array_keys($request->teacherAttendees);

            for($i = 0; $i < count($keys); $i++)
            {

                foreach($request->teacherAttendees[$keys[$i]] as $key => $value)
                {
                    $newAttendee = new EventAttendee();

                    foreach($request->ticketId as $key => $tic)
                    {
                        if($i == $key)
                        {
                            $newAttendee->ticket_id = $tic;
                            $event = EventTicket::where(['id' => $tic])->first();
                        }
                    }

                    $newAttendee->attendee_id = $value;
                    $newAttendee->event_id = $event->event_id;
                    $newAttendee->attendee_status = 'expected';

                    $ticket = EventTicket::where(['id' => $newAttendee->ticket_id])->first();

                    if($ticket->price == 0 || $ticket->price == null)
                    {
                        $newAttendee->payment_status = null;
                    }
                    else
                    {
                        $newAttendee->payment_status = 'not paid';
                    }

                    $newAttendee->attendee_type = 'teachers';
                    $newAttendee->status = 1;

                    $newAttendee->save();

                }


            }
        }


        if($request->exists('staffAttendees'))
        {
            $keys = array_keys($request->staffAttendees);

            for($i = 0; $i < count($keys); $i++)
            {

                foreach($request->staffAttendees[$keys[$i]] as $key => $value)
                {
                    $newAttendee = new EventAttendee();

                    foreach($request->ticketId as $key => $tic)
                    {
                        if($i == $key)
                        {
                            $newAttendee->ticket_id = $tic;
                            $event = EventTicket::where(['id' => $tic])->first();
                        }
                    }

                    $newAttendee->attendee_id = $value;
                    $newAttendee->event_id = $event->event_id;
                    $newAttendee->attendee_status = 'expected';

                    $ticket = EventTicket::where(['id' => $newAttendee->ticket_id])->first();

                    if($ticket->price == 0 || $ticket->price == null)
                    {
                        $newAttendee->payment_status = null;
                    }
                    else
                    {
                        $newAttendee->payment_status = 'not paid';
                    }

                    $newAttendee->attendee_type = 'staffs';
                    $newAttendee->status = 1;

                    $newAttendee->save();

                }

            }
        }

        toast('Invitation sent successfully','success')->autoclose(10000);
        return redirect()->back();

    }

    //attendee form
    public function attendeeForm()
    {
        $event = Event::where('status','active')->get();
        $data = ['event' => $event];

        return view('events.attendee_forrm', $data);
    }

    //get open ticket
    public function getOpenTicketAjax(Request $request)
    {
        // dd($request->all());

        $eventTicket = EventTicket::where(['event_id' => $request->id,'ticket_type' => 'open','status' => 1])->get();

        return $eventTicket;
    }

    //save outside attendee
    public function saveOutsider(Request $request)
    {
        // dd($request->all());
        $outsider = new OutsiderEventAttendee();
        $outsider->name = $request->name;
        $outsider->email = $request->email;
        $outsider->phone = $request->phone;
        $outsider->address = $request->address;
        $outsider->event_id = $request->event;
        $outsider->ticket_id = $request->ticket;
        $outsider->attendee_status = 'expected';
        $outsider->status = 1;
        $outsider->save();

        return redirect()->back();

    }

    //list attendee
    public function ListAllAttendee($eventId,$type)
    {
        $event = Event::where('id',$eventId)->first();
        $ticket = EventTicket::where('event_id',$eventId)->get();

        if($type == "all")
        {
            $attendee = DB::table('events')
                ->join('event_tickets','event_tickets.event_id','=','events.id')
                ->join('event_attendees','event_attendees.ticket_id','=','event_tickets.id')
                ->where([
                    'events.status' => 'active',
                    'event_attendees.status' => 1,
                    'event_tickets.status' => 1
                ])
                ->select('events.id as eventId','event_attendees.*','event_tickets.title as ticketName')
                ->get();

            $outsider = DB::table('events')
                ->join('outsider_event_attendees','outsider_event_attendees.event_id','=','events.id')
                ->where([
                    'events.status' => 'active',
                    'outsider_event_attendees.status' => 1,
                    'outsider_event_attendees.event_id' => $eventId,
                ])
                ->select('events.id as eventId','outsider_event_attendees.*')
                ->get();
        }
        else
        {
            $attendee = DB::table('events')
                ->join('event_tickets','event_tickets.event_id','=','events.id')
                ->join('event_attendees','event_attendees.ticket_id','=','event_tickets.id')
                ->where([
                    'events.status' => 'active',
                    'event_attendees.status' => 1,
                    'event_tickets.status' => 1,
                    'event_attendees.attendee_status' => $type
                ])
                ->select('events.id as eventId','event_attendees.*','event_tickets.title as ticketName')
                ->get();

            $outsider = DB::table('events')
                ->join('outsider_event_attendees','outsider_event_attendees.event_id','=','events.id')
                ->where([
                    'events.status' => 'active',
                    'outsider_event_attendees.status' => 1,
                    'outsider_event_attendees.event_id' => $eventId,
                    'outsider_event_attendees.attendee_status' => $type
                ])
                ->select('events.id as eventId','outsider_event_attendees.*')
                ->get();
        }


        $data = [
            'attendee' => $attendee,
            'outsider' => $outsider,
            'event'    => $event,
            'id'       => $eventId,
            'ticket'   => $ticket
        ];

        // dd($data);

        return view('events.list_attendee',$data);
    }

    //change attendee status
    public function changeAttendeestatus(Request $request)
    {
        $attendee = EventAttendee::where(['id' => $request->id])->first();
        $attendee->attendee_status = $request->status;
        if($request->status == "rejected")
        {
            if($attendee->save())
            {
                return response([
                    'status' => 'success',
                    'attendee_status' => 'rejected'
                ]);
            }
            else
            {
                return response([
                    'status' => 'fail'
                ]);
            }
        }
        elseif($request->status == "confirmed")
        {
            if($attendee->save())
            {
                return response([
                    'status' => 'success',
                    'attendee_status' => 'confirmed'
                ]);
            }
            else
            {
                return response([
                    'status' => 'fail'
                ]);
            }
        }

    }

    public function changeOutsiderAttendeeStatus(Request $request)
    {
        $attendee = OutsiderEventAttendee::where(['id' => $request->id])->first();
        $attendee->attendee_status = $request->status;
        if($request->status == "rejected")
        {
            if($attendee->save())
            {
                return response([
                    'status' => 'success',
                    'attendee_status' => 'rejected'
                ]);
            }
            else
            {
                return response([
                    'status' => 'fail'
                ]);
            }
        }
        elseif($request->status == "confirmed")
        {
            if($attendee->save())
            {
                return response([
                    'status' => 'success',
                    'attendee_status' => 'confirmed'
                ]);
            }
            else
            {
                return response([
                    'status' => 'fail'
                ]);
            }
        }

    }

    //attendee
    public function myEvents()
    {
        $student = AdmittedStudent::where('status','active')->pluck('id')->first();

        $event = DB::table('events')
            ->join('event_attendees','event_attendees.event_id','=','events.id')
            ->join('event_categories','event_categories.id','=','events.category')
            ->where([
                'event_attendees.attendee_id' => $student,
                'event_attendees.attendee_type' => 'students',
            ])
            ->select('events.*','event_attendees.ticket_id','event_attendees.attendee_status','event_categories.category as cat')
            ->get();
        $ticket = EventTicket::where(['status' => 1])->get();

        $data = ['event' => $event,'ticket' => $ticket];
        //dd($data);

       // return view('events.events_student',$data);
        return view('events.events_student_new',$data);

    }

    //question
    public function feedbackQuestion()
    {
        $question = EventQuestion::where(['status' => 1])->get();

        $option = EventQuestionOption::where(['status' => 1])->get();

        $data = ['question' => $question, 'option' => $option];

        /*return view('events.question',$data);*/
        return view('events.question_new',$data);
    }

    //save question
    public function saveQuestion(Request $request)
    {
        // dd($request->all());
        $request->validate([
            'type' => 'required|in:objective,descriptive',

        ]);

        if($request->type == "objective")
        {
            $request->validate([
                'option.*' => 'required',
                'question' => 'required'
            ]);
        }
        elseif ($request->type == "descriptive")
        {
            $request->validate([
                'desquestion' => 'required'
            ]);
        }

        $question = new EventQuestion();
        $question->question_type = $request->type;
        if($request->type == "objective")
        {
            $question->question = $request->question;
        }
        elseif ($request->type == "descriptive")
        {
            $question->question = $request->desquestion;
        }

        $question->status = 1;

        if($question->save())
        {
            if($request->type == "objective")
            {
                foreach ($request->option as $key => $value)
                {
                    $option = new EventQuestionOption();
                    $option->question_id = $question->id;
                    $option->option = $value;
                    $option->status = 1;
                    $option->save();
                }
                toast('Question saved successfully','success')->autoclose(10000);
                return redirect()->back();
            }
            elseif($request->type == "descriptive")
            {
                toast('Question saved successfully','success')->autoclose(10000);
                return redirect()->back();
            }
        }
        else
        {
            toast('Something went wrong. Please try again','error')->autoclose(10000);
            return redirect()->back();
        }
    }

    //delete question
    public function deleteQuestion(Request $request)
    {
        $request->validate([
            'questionId' => 'required|exists:event_questions,id'
        ]);

        if(!EventQuestionAssign::where(['question_id' => $request->questionId, 'status' => 1])->exists())
        {
            $getQuestion = EventQuestion::where(['id'=> $request->questionId,'status' => 1])->first();
            $getQuestion->delete();

            if($getQuestion->question_type == "descriptive")
            {
                return response([
                    'status' => 'deleted'
                ]);

//                return redirect()->back()->with('success','Question deleted successfully');
            }
            elseif($getQuestion->question_type == "objective")
            {
                $getOption = EventQuestionOption::where(['question_id' => $request->questionId,'status' => 1])->get();

                foreach ($getOption as $option)
                {
                    $option->delete();
                }

                return response([
                    'status' => 'deleted'
                ]);
//                return redirect()->back()->with('success','Question deleted successfully');
            }
        }
        else
        {
            return response([
                'status' => 'assigned'
            ]);

//            return redirect()->back()->with('fail','Cannot delete!! Question assigned to training.');
        }


    }

    //assign question to event page
    public function assignQuestionPage($id)
    {
        $question = EventQuestion::where(['status' => 1])->get();
        $option = EventQuestionOption::where(['status' => 1])->get();
        $assignedQuestion = EventQuestionAssign::where(['event_id' => $id])->get();

        $data = [
            'question' => $question,
            'option' => $option,
            'event_id' => $id,
            'assignedQuestion' => $assignedQuestion
        ];

        return view('events.assign_question_feedback',$data);
    }

    //assign question to event
    public function assignQuestionEvent(Request $request)
    {
        if(Event::where(['id' => $request->event_id,'status' => 'active'])->exists())
        {
            if(EventQuestion::where(['id' => $request->ques_id, 'status' => 1])->exists())
            {
                if(!EventQuestionAssign::where(['event_id' => $request->event_id,'status' => 1,'question_id' => $request->ques_id])->exists())
                {
                    $assignQuestion = new EventQuestionAssign();
                    $assignQuestion->event_id = $request->event_id;
                    $assignQuestion->question_id = $request->ques_id;
                    $assignQuestion->status = 1;

                    if($assignQuestion->save())
                    {
                        return response([
                            'status' => 'success',
                            'msg' => 'assigned',
                            'id' => $assignQuestion->id
                        ]);
                    }
                    else
                    {
                        return response([
                            'status' => 'fail',
                            'msg' => 'could not assign'
                        ]);
                    }
                }
                else
                {
                    return response([
                        'status' => 'fail',
                        'msg' => 'already assigned question to event'
                    ]);
                }

            }
            else
            {
                return response([
                    'status' => 'fail',
                    'msg' => 'no question found'
                ]);
            }
        }
        else
        {
            return response([
                'status' => 'fail',
                'msg' => 'no event found'
            ]);
        }

    }

    //delete assigned question to event
    public function deleteAssignedQuestion(Request $request)
    {
        //dd($request->all());
        if(EventQuestionAssign::where(['id' => $request->ques_id,'status' => 1])->exists())
        {
            $assignQuestion = EventQuestionAssign::where(['id' => $request->ques_id,'status' => 1])->first();
            $assignQuestion->delete();

            return response([
                'status' => 'success',
                'msg' => 'deleted'
            ]);
        }
        else
        {
            return response([
                'status' => 'fail',
                'msg' => 'no question found'
            ]);
        }
    }

    //preview
    public function previewFeedbackForm($id)
    {
        $questions = DB::table('event_question_assigns')
            ->join('event_questions','event_questions.id','=','event_question_assigns.question_id')
            ->where(['event_question_assigns.event_id' => $id,'event_question_assigns.status' => 1])
            ->select('event_questions.*')
            ->get();

        $event = Event::where('id',$id)->first();

        $options = DB::table('event_question_assigns')
            ->join('event_questions','event_questions.id','=','event_question_assigns.question_id')
            ->join('event_question_options','event_question_options.question_id','=','event_questions.id')
            ->where(['event_question_assigns.event_id' => $id,'event_question_assigns.status' => 1])
            ->select('event_question_options.*')
            ->get();

        $data = ['questions' => $questions,'event' => $event, 'options' => $options];

        return view('events.feedback_preview',$data);

    }

    //feedback form
    public function feedbackFormAttendee($id)
    {
        $questions = DB::table('event_question_assigns')
            ->join('event_questions','event_questions.id','=','event_question_assigns.question_id')
            ->where(['event_question_assigns.event_id' => $id,'event_question_assigns.status' => 1])
            ->select('event_questions.*')
            ->get();

        $event = Event::where('id',$id)->first();

        $options = DB::table('event_question_assigns')
            ->join('event_questions','event_questions.id','=','event_question_assigns.question_id')
            ->join('event_question_options','event_question_options.question_id','=','event_questions.id')
            ->where(['event_question_assigns.event_id' => $id,'event_question_assigns.status' => 1])
            ->select('event_question_options.*')
            ->get();

        $data = ['questions' => $questions,'event' => $event, 'options' => $options];

        return view('events.feedback_form',$data);
    }

    //submit feedback
    public function submitFeedbackAttendee(Request $request)
    {
//        dd($request->all());
        $option = $request->option;

        $student = AdmittedStudent::where('status','active')->pluck('id')->first();

        foreach($option as $key => $value)
        {
            if(!EventFeedbackAttendee::where(['attendee_id' => '22', 'feedback_question_id' => $value['ques']])->exists())
            {
                $feedback = new EventFeedbackAttendee();
                $feedback->attendee_id = $student;   //fixed
                $feedback->option_id = $value['ans'];
                $feedback->feedback_question_id = $value['ques'];
                $feedback->status = 1;

                $feedback->save();
            }
            else
            {
                toast('Cannot submit feedback twice','error')->autoclose(10000);
                return redirect()->back();
            }


        }

        foreach($request->ans as $key => $x)
        {
            if(!EventFeedbackAttendee::where(['attendee_id' => '22', 'feedback_question_id' => $x['ques']])->exists())
            {
                $feedback = new EventFeedbackAttendee();
                $feedback->attendee_id = $student;   //fixed
                $feedback->feedback_question_id =  $x['ques'];
                $feedback->feedback = $x['fed'];
                $feedback->status = 1;

                $feedback->save();
            }
            else
            {
                toast('Cannot submit feedback twice','error')->autoclose(10000);
                return redirect()->back();
            }

        }

        toast('feedback submitted successfully','success')->autoclose(10000);
        return redirect()->back();

    }

    //display attendee feedback
    public function displayAttendeeFeedback(Request $request)
    {
        $student = AdmittedStudent::where('status','active')->pluck('id')->first();

        $feedbackObj = DB::table('event_feedback_attendees')
            ->join('event_questions','event_questions.id','=','event_feedback_attendees.feedback_question_id')
            ->join('event_question_options','event_question_options.id','=','event_feedback_attendees.option_id')
            ->where([
                'event_feedback_attendees.attendee_id' => $request->id,
                'event_feedback_attendees.status' => 1,
                'event_questions.question_type' => 'objective'
            ])
            ->select(
                'event_feedback_attendees.*',
                'event_questions.question',
                'event_questions.question_type',
                'event_question_options.option',
                'event_question_options.question_id as opQuesId'
            )
            ->get();

        $feedbackDes = DB::table('event_feedback_attendees')
            ->join('event_questions','event_questions.id','=','event_feedback_attendees.feedback_question_id')
            ->where([
                'event_feedback_attendees.attendee_id' => $request->id,
                'event_feedback_attendees.status' => 1,
                'event_questions.question_type' => 'descriptive'
            ])
            ->select(
                'event_feedback_attendees.*',
                'event_questions.question',
                'event_questions.question_type'
            )
            ->get();

        $data = ['feedbackObj' => $feedbackObj,'feedbackDes' => $feedbackDes];

        return $data;
    }

    public function eventCalendar(Request $request){
        $events      =   [];
        $allEvents   =   Event::orderBy('start_date','ASC')->get();
        foreach ($allEvents as $singleEvent)
        {
            $events[]  =  Calendar::event(
                "$singleEvent->title",
                false,
                "$singleEvent->start_date".'T'."$singleEvent->start_time",
                "$singleEvent->end_date".'T'."$singleEvent->end_time",
                "event"."$singleEvent->id",
                [
                    'url' => route('events',$singleEvent->id),
                    'color' =>  $singleEvent->event_color
                ]
            );
        }
        $calendar   =   \Calendar::addEvents($events)
            ->setOPtions([
                'firstday' => 1
            ])->setCallbacks([

            ]);
        $checkDate  =   Carbon::now()->format('Y-m-d');
        $todays_events  =   Event::where('status','active')->whereDate('start_date','<=', $checkDate)
            ->whereDate('end_date','>=', $checkDate)
            ->get();
        $events_month =   EventCategory::join('events as eve','event_categories.id','=','eve.category_id')
            ->whereMonth('eve.start_date', Carbon::now()->month)
            ->whereYear('eve.start_date', Carbon::now()->year)
            ->get(['eve.title','event_categories.category','eve.start_time','eve.end_time','eve.start_date','eve.end_date']);

        $events_week =   EventCategory::join('events as eve','event_categories.id','=','eve.category_id')
            ->whereBetween('eve.start_date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->whereYear('eve.start_date', Carbon::now()->year)
            ->whereMonth('eve.start_date', Carbon::now()->month)
            ->get(['eve.title','event_categories.category','eve.start_time','eve.end_time','eve.start_date','eve.end_date']);
        //dd($events_month);

        $todays_holiday  =   Holiday::where('status','active')
            ->whereDate('date','<=', $checkDate)
            ->whereDate('end_date','>=', $checkDate)
            ->get();

        $holiday_week  =   Holiday::where('status','active')
            ->whereBetween('date', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()])
            ->whereYear('date', Carbon::now()->year)
            ->whereMonth('date', Carbon::now()->month)
            ->get();

        $holiday_month  =   Holiday::where('status','active')
            ->whereYear('date', Carbon::now()->year)
            ->whereMonth('date', Carbon::now()->month)
            ->get();
       // dd($todays_holiday);
        $allDepartments     =   MyHelper::academic("departments",$this->currentSessionId,null);
        $allCourses         =   MyHelper::academic("courses",$this->currentSessionId,null);
        $allSpecialization  =   MyHelper::academic("specializations",$this->currentSessionId,null);
        $allClasses         =   MyHelper::academic("classes",$this->currentSessionId,null);
        $allTeachers        =   (object)MyHelper::allUsers("teachers");
        $allStaffs          =   (object)MyHelper::allUsers("staffs");

        return view('events.event_calendar',[
            'calendar' => $calendar,
            'allEvents'     => $allEvents,
            'todays_events'  => $todays_events,
            'events_month'  => $events_month,
            'events_week'  => $events_week,
            'todays_holiday'  => $todays_holiday,
            'holiday_week'  => $holiday_week,
            'holiday_month'  => $holiday_month,
            'allDepartments'  => $allDepartments,
            "allCourses"           =>  $allCourses,
            "allSpecialization"    =>  $allSpecialization,
            "allClasses"           =>  $allClasses,
            "allTeachers"          =>  $allTeachers,
            "allStaffs"            =>  $allStaffs,
        ]);
    }
}
