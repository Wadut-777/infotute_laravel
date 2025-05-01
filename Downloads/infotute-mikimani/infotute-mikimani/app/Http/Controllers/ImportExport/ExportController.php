<?php

namespace App\Http\Controllers\ImportExport;

use App\Exports\PreAdmissionExport;
use App\Exports\StaffExport;
use App\Exports\TeacherExport;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;
use App\Exports\StudentsExport;

class ExportController extends Controller{

    public function __construct(){
        $this->middleware(function ($request, $next) {
        // fetch session and use it in entire class with constructor
    //            dd(Session::get('acc_session'));
        $this->currentSessionId = Session::get('acc_session');
    //            dd(Session::get('acc_session'),$this->currentSessionId);
        if ( $this->currentSessionId==null){
    //                dd('inside if');
            $this->currentSessionId = MyHelper::currentSessionId();
        }
        $this->user  =   Auth::id();
        if ($this->user<>null) {
            MyHelper::checkOnline($this->user);
        }
    //            dd($next($request));
    //            dd(Session::get('acc_session'),$this->currentSessionId);
        return $next($request);
    });
    }

    public function partialExport(Request $request){
        //dd($request->all());
        $stringDyIds  =  $request->dyfi;
        $type         =  $request->type;
        $dyIds        =  array_map('intval', explode(',',$stringDyIds));
        //dd($dyIds);
        $sample  =  $request->mytype;
        ob_end_clean();
        if ($type=="staff"){
            return Excel::download(new StaffExport($sample,$dyIds),'staffs.xlsx');
        }
        elseif ($type=="student"){
            return Excel::download(new StudentsExport($sample,$dyIds,$this->currentSessionId),'students.xlsx');
        }
        elseif ($type=="pre-admission"){
            return Excel::download(new PreAdmissionExport($sample,$dyIds),'preadmission.xlsx');
        }
        elseif ($type=="teacher"){
            return Excel::download(new TeacherExport($sample,$dyIds),'teachers.xlsx');
        }
        else{
            dd('others');
        }
    }

    public function export(){
    //    return view('importexport.export');
        return view('importexport.export_new');
    }

    public function staffExport(Request $request){
        //dd($request->all());
        $sample  =  $request->mytype;
        ob_end_clean();
        return Excel::download(new StaffExport($sample,null),'staffs.xlsx');
    }

    public function teacherExport(Request $request){
        $sample  =  $request->mytype;
        ob_end_clean();
        return Excel::download(new TeacherExport($sample,null),'teachers.xlsx');
    }

    public function preAdmissionExport(Request $request){
        $sample  =  $request->mytype;
        ob_end_clean();
        return Excel::download(new PreAdmissionExport($sample,null),'preadmission.xlsx');
    }

    public function studentExport(Request $request){
        $sample  =  $request->mytype;
        ob_end_clean();
        return Excel::download(new StudentsExport($sample,null,$this->currentSessionId),'students.xlsx');
    }

}
