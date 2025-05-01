<?php

namespace App\Http\Controllers\Academic;

use App\models\AcademicProcess\AcademicSession;
use App\models\AcademicSession\SessionClass;
use App\models\AcademicSession\SessionRange;
use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\GradeSetup;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Vinkla\Hashids\Facades\Hashids;

class AcademicController extends Controller{

    public function __construct(){
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            return $next($request);
        });
    }

    public function deleteSession(Request $request){
        $request->validate([
            'session_id'     =>  'required|exists:academic_sessions,id',
        ]);
        DB::beginTransaction();
        try{
            if (!SessionClass::where([
                'acc_session_id'    =>  $request->session_id
            ])->exists()) {
                AcademicSession::destroy($request->session_id);
                DB::commit();
                return response()->json([
                    'status' => 'success',
                    'message' => 'Session delete successful'
                ]);
            }
            else{
                return response()->json([
                    'status' => 'error',
                    'message' => 'Data exist for this session'
                ]);
            }
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'   =>  'error',
                'message'  =>  'Session delete unsuccessful'
            ]);
        }
    }

    public function retrieveSessionDetail(Request $request){
        //dd($request->all());
        if (!SessionClass::where([
            'acc_session_id'    =>  $request->session_id
        ])->exists()) {
            $sessDetail = AcademicSession::findOrFail($request->session_id, ['id', 'session_name', 'start_date', 'end_date']);
            $sessDetail->start_date = Carbon::parse($sessDetail->start_date)->format('m/d/Y');
            $sessDetail->end_date = Carbon::parse($sessDetail->end_date)->format('m/d/Y');
            return response()->json([
                'status' => 'success',
                'sessDetail' => $sessDetail
            ]);
        }
        else{
            return response()->json([
                'status' => 'error',
                'message' => 'Data exist for this session'
            ]);
        }
    }

    public function updateSession(Request $request){
        //dd($request->all());
        $request->validate([
            'session_id'     =>  'required|exists:academic_sessions,id',
            'session_name'   =>  'required|unique:academic_sessions,session_name,'.$request->session_id,
            'start_date'     =>  'required|date',
            'end_date'       =>  'required|date|after:start_date',
        ]);
        if (!SessionClass::where([
            'acc_session_id'    =>  $request->session_id
        ])->exists()) {
            //check start and end date falls between
            $allSessions = AcademicSession::where([
                ['status', '=', 'active'],
                ['id', '<>', $request->session_id],
            ])->orderBy('start_date', 'ASC')->get(['session_name', 'start_date', 'end_date']);
            foreach ($allSessions as $k => $sin) {
                if ((Carbon::parse($request->start_date)->between(Carbon::parse($sin->start_date), Carbon::parse($sin->end_date))) || (Carbon::parse($request->end_date)->between(Carbon::parse($sin->start_date), Carbon::parse($sin->end_date)))) {
                    return redirect()->back()->with('error', 'Session start/end date conflicts with session name ' . $sin->session_name);
                }
            }
            DB::beginTransaction();
            try {
                $updateSession = AcademicSession::findOrFail($request->session_id);
                $updateSession->session_name = $request->session_name;
                $updateSession->start_date = Carbon::parse($request->start_date)->format('Y-m-d');
                $updateSession->end_date = Carbon::parse($request->end_date)->format('Y-m-d');
                $updateSession->update();
                DB::commit();
                return redirect()->back()->with('success', 'Session updated successful');
            } catch (\Exception $e) {
                DB::rollBack();
                return redirect()->back()->with('error', $e->getMessage());
            }
        }
        else{
            return redirect()->back()->with('error', 'Data exists for this session');
        }
    }

    public function saveSession(Request $request){
        //dd($request->all());
        $request->validate([
           'session_name'   =>  'required|unique:academic_sessions,session_name,max:12',
           'start_date'     =>  'required|date',
           'end_date'       =>  'required|date|after:start_date',
        ]);
        //check start and end date falls between
        $allSessions    =   AcademicSession::where('status','active')->orderBy('start_date','ASC')->get(['session_name','start_date','end_date']);
        foreach ($allSessions as $k=>$sin){
            if ((Carbon::parse($request->start_date)->between(Carbon::parse($sin->start_date),Carbon::parse($sin->end_date)))||(Carbon::parse($request->end_date)->between(Carbon::parse($sin->start_date),Carbon::parse($sin->end_date)))){
                return redirect()->back()->with('error','Session start/end date conflicts with session name '.$sin->session_name);
            }
        }
//        dd('aa');
//        dd($request->all());
        DB::beginTransaction();
        try{
            $saveSession    =   new AcademicSession;
            $saveSession->session_name  =   $request->session_name;
            $saveSession->start_date    =   Carbon::parse($request->start_date)->format('Y-m-d');
            $saveSession->end_date      =   Carbon::parse($request->end_date)->format('Y-m-d');
            $saveSession->save();
            DB::commit();
            return redirect()->back()->with('success','Session saved successful');
        }
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error','Session saved unsuccessful');
        }
    }

    public function academicSession(){
        $allSessions    =   AcademicSession::where('status','active')->orderBy('start_date','DESC')->get(['id','session_name','start_date','end_date']);
      /*  return view('academic.sessions',[
            'allSessions'   =>  $allSessions
        ]); */
        return view('academic.sessions_new',[
            'allSessions'   =>  $allSessions
        ]);
    }

    public function gradeSetupPeriods(Request $request){
//        dd($request->all());
        $grade_setup_id =   [];
        if ($request->exists('grade_setup_id')) {
            foreach ($request->grade_setup_id as $suId) {
                $grade_setup_id[] = Hashids::decode($suId)[0];
            }
//        dd($grade_setup_id);
            $grade_periods = GradeSetup::join('grade_periods as gp', 'grade_setups.id', 'gp.gr_setup_id')
                ->whereIn('gp.gr_setup_id', $grade_setup_id)
                ->where([
                    'gp.deleted_at' => null,
                    'grade_setups.deleted_at' => null,
                ])->get(['gp.id as gpid', 'gp.name', 'grade_setups.name as gsu_name']);
//        dd($grade_periods);
//        $grade_periods  =   GradePeriod::whereIn('gr_setup_id',$grade_setup_id)->get(['id as gpid','name']);
            $encode_grade_periods = MyHelper::hashDBIds(['gpid'], $grade_periods);
//        dd($encode_grade_periods[0]->gpid);
            return response()->json([
                'status' => 'success',
                'data' => [
                    'encode_grade_periods' => $encode_grade_periods
                ]
            ]);
        }
        else{
            return response()->json([
                'status' => 'error',
                'message'   =>  'Please select atleast one grade setup'
            ]);
        }
    }

    public function saveSessionRange(Request $request){
//        dd($request->all());
        $newRange   =   new SessionRange();
        $newRange->acc_sess_id  =   $this->currentSessionId;
        $newRange->name         =   $request->name;
        $newRange->partial         =   $request->partial;
        $newRange->start_date   =   $request->start_date;
        $newRange->end_date     =   $request->end_date;
        $newRange->save();
        return redirect()->back()->with('success','Save Successful');
    }

}
