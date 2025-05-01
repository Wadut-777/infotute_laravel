<?php

namespace App\Http\Controllers\ImportExport;

use App\Imports\PreAdmissionImport;
use App\Imports\StaffImport;
use App\Imports\StudentImport;
use App\Imports\TeacherImport;
use App\models\ImportExport\ImportExportDynamicField;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;
use Maatwebsite\Excel\Facades\Excel;

class ImportController extends Controller{

    public function __construct(){
        /*$currentSession =   AcademicSession::where([
            ['status','active']
        ])
            ->whereDate('start_date','<=',Carbon::now())
            ->whereDate('end_date','>=',Carbon::now())
            ->first();
        $this->currentSessionId   =   $currentSession->id;*/
//        $this->currentSessionId   =   MyHelper::currentSessionId();
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            $this->user  =   Auth::id();
            MyHelper::checkOnline($this->user);
            return $next($request);
        });
    }

    public function partialImport(){
    //    return view('importexport.partial_import');

        return view('importexport.partial_import_new');
    }

    public function saveImport(Request $request){
        //dd($request->all());
        $request->validate([
            'import_type'   => 'required',
            'import_detail' => 'required',
            'import_file'   => 'required|mimes:xls,xlsx',
        ]);
//        dd($request->all());
        $det  =  $request->import_detail;

        $import_file  =  $request->file('import_file');
        $import_type  =  $request->import_type;
        $type  =  null;
        if ($import_type=="pre-admission"){
            $type  =  new PreAdmissionImport($det);
        }
        elseif ($import_type=="student"){
            $type  =  new StudentImport($det,$this->currentSessionId);
        }
        elseif ($import_type=="teacher"){
            $type  =  new TeacherImport($det);
        }
        elseif ($import_type=="staff"){
            $type  =  new StaffImport($det);
        }
        else{
            dd('other');
        }
       /* DB::beginTransaction();
        try{*/
            Excel::import($type, $import_file);
            DB::commit();
            $savedCount   =  $type->getRowCount();
            $unSavedRows  =  $type->getNotSavedCount();
//            dd($savedCount,$unSavedRows);
            $unSavedRowsString  =   implode(",",$unSavedRows);
            return redirect()->back()->with([
                'success'   =>  "$savedCount user saved, row(s) no $unSavedRowsString unable to save",
                'saved'     =>  $savedCount,
                'unSaved'   =>  $unSavedRows
            ]);
        /*}
        catch (\Exception $e){
            DB::rollBack();
            return redirect()->back()->with('error', $e->getMessage());
        }*/
    }

    public function import(){
   //     return view('importexport.import');
        return view('importexport.import_new');
    }

    public function saveImExDynamicFields(Request $request){
        //dd($request->all());
        $type  =  $request->set_name;
        DB::beginTransaction();
        try{
            $fields  =  $request->dyFields;
            foreach ($fields as $field){
                if (!ImportExportDynamicField::where([
                    ['dynamic_field_id','=',$field]
                ])->exists()){
                    $saveSel  =  new ImportExportDynamicField;
                    $saveSel->dynamic_field_id  =  $field;
                    $saveSel->save();
                }
            }
            $allDynamicFieldsOptional  =  DB::table('group_types as gt')
                ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
                ->where([
                    ['gt.group_type','=',$type],
                    ['fv.validator_name','=','optional'],
                ])
                ->select('df.id as dy_field_id')
                ->get();
            foreach ($allDynamicFieldsOptional as $key=>$myField){
                foreach ($fields as $field){
                    if ($field==$myField->dy_field_id){
                        unset($allDynamicFieldsOptional[$key]);
                    }
                }
            }

            $removeDyField  =  [];
            foreach ($allDynamicFieldsOptional as $myValue){
                $removeDyField[]  =  $myValue->dy_field_id;
            }
            //dd($removeDyField);
            ImportExportDynamicField::whereIn('dynamic_field_id',$removeDyField)->delete();

            DB::commit();
            return response()->json([
               'status'  =>  "success"
            ]);
        }
        catch (\Exception $e){
            DB::rollBack();
            return response()->json([
                'status'   =>  "error",
                'message'  =>  "Something went wrong"
            ]);
        }
    }

    public function getImExDynamicFields(Request $request){
        //dd($request->all());
        if ($request->set_name=="finance"){
            $type   =   "student";
        }
        else {
            $type = $request->set_name;
        }
        $allDynamicFieldsRequired  =  DB::table('group_types as gt')
                                        ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                                        ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                                        ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
                                        ->join('field_types as ft', 'ft.id', '=', 'df.field_type_id')
                                        ->where([
                                            ['gt.group_type','=',$type],
                                            ['fv.validator_name','=','required'],
                                            /*['ft.field_type','<>','file'],*/
                                            'dg.deleted_at'     =>  null,
                                            'df.deleted_at'     =>  null,
                                            'df.status'         =>  "active",
                                            'dg.status'         =>  "active",
                                        ])
                                        ->select('df.id as dy_field_id','df.label_name as dy_field_name','fv.validator_name as validation')
                                        ->get();

        $allDynamicFieldsOptional  =  DB::table('group_types as gt')
                                        ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                                        ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                                        ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
                                        ->join('field_types as ft', 'ft.id', '=', 'df.field_type_id')
                                        ->where([
                                            ['gt.group_type','=',$type],
                                            ['fv.validator_name','=','optional'],
                                            /*['ft.field_type','<>','file'],*/
                                            'dg.deleted_at'     =>  null,
                                            'df.deleted_at'     =>  null,
                                            'df.status'         =>  "active",
                                            'dg.status'         =>  "active",
                                        ])
                                        ->select('df.id as dy_field_id','df.label_name as dy_field_name','fv.validator_name as validation')
                                        ->get();

        $selectedDyFields  =  DB::table('group_types as gt')
                                        ->join('dynamic_groups as dg','gt.id','=','dg.group_type_id')
                                        ->join('dynamic_fields as df','dg.id','=','df.dynamic_group_id')
                                        ->join('field_validations as fv', 'df.field_validation_id', '=', 'fv.id')
                                        ->join('import_export_dynamic_fields as ie', 'df.id', '=', 'ie.dynamic_field_id')
                                        ->where([
                                            ['gt.group_type','=',$type],
                                            ['fv.validator_name','=','optional'],
                                            'dg.deleted_at'     =>  null,
                                            'df.deleted_at'     =>  null,
                                            'df.status'         =>  "active",
                                            'dg.status'         =>  "active",
                                        ])
                                        ->select('df.id as dy_field_id')
                                        ->get();
        $arraySelectedDyFields  =  [];
        foreach ($allDynamicFieldsOptional as $key=>$dyfield){
            $allDynamicFieldsOptional[$key]->selected  =  false;
            foreach ($selectedDyFields as $selfield){
                if ($dyfield->dy_field_id==$selfield->dy_field_id){
                    $allDynamicFieldsOptional[$key]->selected  =  true;
                    $arraySelectedDyFields[]  =  $selfield->dy_field_id;
                }
            }
        }

        //dd($allDynamicFieldsOptional);
        return response()->json([
            'status'            =>  'active',
            'allDynamicFieldsRequired'  =>  $allDynamicFieldsRequired,
            'allDynamicFieldsOptional'  =>  $allDynamicFieldsOptional,
            'selectedDyFields'          =>  $arraySelectedDyFields,
        ]);
    }

    public function imExSettings(){
    //    return view('importexport.settings');
        return view('importexport.settings_new');
    }

}
