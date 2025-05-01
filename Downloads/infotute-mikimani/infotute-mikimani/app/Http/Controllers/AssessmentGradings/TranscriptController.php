<?php

namespace App\Http\Controllers\AssessmentGradings;

use App\models\AssessmentGradings\GradePeriod;
use App\models\AssessmentGradings\GradeSetting;
use App\models\AssessmentGradings\StudentAssessmentGradeValue;
use App\models\AssessmentGradings\Transcript;
use App\models\AssessmentGradings\TranscriptDynamicOption;
use App\models\AssessmentGradings\TranscriptFixedOption;
use App\models\DynamicField;
use App\models\Students\AdmittedStudent;
use App\models\Students\StudentInsert;
use App\models\Subject;
use App\Services\MyHelper;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Vinkla\Hashids\Facades\Hashids;

class TranscriptController extends Controller{

    public function getTranscriptScoreFormat(Request $request){
        return response()->json([
            'format'    =>  "A"
        ]);
    }

    public function updateTranscript(Request $request){
        $transcriptId   =   Hashids::decode($request->transcript_id)[0];
        //dd($request->all());
        DB::beginTransaction();
        try{
            if (Transcript::findOrFail($transcriptId)->exists()){
                $allFixedOptions     =   explode(',',$request->allSelected);
                $allDynamicOptions   =   explode(',',$request->allSelectedDynamic);

                //retrieve transcript detail
                $updateTranscript  =   Transcript::findOrFail($transcriptId);
                $updateTranscript->transcript_name =   $request->transcript_name;
                $updateTranscript->update();

                //delete existing
                TranscriptFixedOption::where('fk_transcript_id',$transcriptId)->delete();
                //save static options
                foreach ($allFixedOptions as $key=>$value){
                    $newStaticOption   =   new TranscriptFixedOption;
                    $newStaticOption->fk_transcript_id  =   $transcriptId;
                    $newStaticOption->option_name       =   $value;
                    $newStaticOption->save();
                }

                //delete existing
                TranscriptDynamicOption::where('fk_transcript_id',$transcriptId)->delete();
                //save dynamic options
                foreach ($allDynamicOptions as $key=>$value){
                    $newDynamicOption   =   new TranscriptDynamicOption;
                    $newDynamicOption->fk_transcript_id     =   $transcriptId;
                    $newDynamicOption->fk_dynamic_field_id  =   $value;
                    $newDynamicOption->save();
                }

                DB::commit();
                return redirect()->back()->with('success','Transcript has been updated successfully');
            }
            else{
                return redirect()->back()->with('success','Transcript does not exist');
            }
        }
        catch (\Exception $e){
            DB::rollBack();
        }
    }

    public function printTranscriptDetails(Request $request){
        $transcriptId    =   Hashids::decode($request->transcriptId)[0];
        $studentId       =   Hashids::decode($request->studentId)[0];

        $studentDetail   =   AdmittedStudent::findorfail($studentId);
        $studentSectionClass    =   DB::table('classes as cls')
                                    ->join('sections as sec','sec.classid','=','cls.id')
                                    ->where('sec.id',$studentDetail->section_id)
                                    ->select('sec.name as secName','cls.name as clsName')
                                    ->first();

        $studentFirstNameDynamicFieldId   =  DynamicField::where('field_id','student_first_name')->first();
        $studentLastNameDynamicFieldId    =  DynamicField::where('field_id','student_last_name')->first();

        $studentFirstName   =   StudentInsert::where([
            'student_id'        =>  $studentId,
            'dynamic_field_id'  =>  $studentFirstNameDynamicFieldId->id,
        ])->first();
        $studentLastName   =   StudentInsert::where([
            'student_id'        =>  $studentId,
            'dynamic_field_id'  =>  $studentLastNameDynamicFieldId->id,
        ])->first();


        $fixedOptions         =   [];
        $fixedOptionsValue    =   [];
        $dynamicOptions       =   [];
        $dynamicOptionsValue  =   [];

        $checkTranscript    =   Transcript::findOrfail($transcriptId);
        if ($checkTranscript){
            $retrieveFixedOptions  =   TranscriptFixedOption::select('option_name')
                                       ->where('fk_transcript_id','=',$transcriptId)
                                       ->get();

            foreach ($retrieveFixedOptions as $value){
                array_push($fixedOptions,$value->option_name);
                $fixedOptionsValue[$value->option_name]   =   "aaa";
            }
            $fixedOptionsValue['studentName']    =   $studentFirstName->value." ".$studentLastName->value;
            $fixedOptionsValue['studentClass']   =   $studentSectionClass->clsName;
            $fixedOptionsValue['studentSection'] =   $studentSectionClass->secName;
            $fixedOptionsValue['studentRoll']    =   $studentDetail->roll_no;
            //dd($fixedOptionsValue);

            $retrieveDynamicOptions   =   TranscriptDynamicOption::where('fk_transcript_id',$transcriptId)->get();

            foreach ($retrieveDynamicOptions as $value){
                array_push($dynamicOptions,$value->fk_dynamic_field_id);

                //dynamic field values
                $dynamicFieldValues   =   StudentInsert::where([
                    'student_id'        =>  $studentId,
                    'dynamic_field_id'  =>  $value->fk_dynamic_field_id,
                ])->first();
                //echo($dynamicFieldValues);
                try{
                    $dynamicOptionsValue[(string)$value->fk_dynamic_field_id]  =  $dynamicFieldValues->value;
                }
                catch (\Exception $e){
                    $dynamicOptionsValue[(string)$value->fk_dynamic_field_id]  = "";
                }

            }

            $allDynamicFields   =   DB::table('dynamic_fields as df')
                                    ->join('dynamic_groups as dg','dg.id','=','df.dynamic_group_id')
                                    ->join('group_types as gt','gt.id','=','dg.group_type_id')
                                    ->where('group_type','=','student')
                                    ->select('df.id','df.label_name')
                                    ->get();

            /*$studentCoreSubjects        =   Subject::where([
                          'status'        =>  'active',
                          'subject_type'  =>  'Core',
                          'sectionid'     =>  $studentDetail->section_id,
            ])->get();*/
            $studentCoreSubjects        =   DB::table('subjects as sub')
                                            ->where([
                                                'status'        =>  'active',
                                                'subject_type'  =>  'Core',
                                                //'sectionid'     =>  $studentDetail->section_id,
                                            ])->get();
            $studentElectiveSubjects    =   DB::table('subjects as sub')
                                            ->join('elective_subjects_allocations as esa','sub.id','=','esa.subject_id')
                                            ->where([
                                                'status'            =>  'active',
                                                'student_id'        =>  $studentId,
                                                'sub.subject_type'  =>  'Elective',
                                            ])
                                            ->select('sub.*')
                                            ->get();

            $allStudentSubjects    =   $studentCoreSubjects->merge($studentElectiveSubjects);
            //dd($allStudentSubjects);

            $gradeSetting      =   GradeSetting::first();
            $gradePeriod       =   GradePeriod::where('status','active')->get();
            $gradePeriodTotal  =   GradePeriod::where('status','active')->sum('weight');
            $gradeValues       =   DB::table('grades as g')
                                ->join('grade_values as gv','g.id','=','gv.grade_id')
                                ->where([
                                    'g.status'      =>  'active',
                                    'g.deleted_at'  =>  null
                                ])
                                ->select('gv.grade_id','gv.min_value','gv.max_value','gv.grade_point','gv.grade_letter','gv.hex_color_value')
                                ->get();
            //dd($gradePeriodTotal);

            if ($gradeSetting->grade_period ==  0){
                //TODO assessments(all, class, section, core subjects, elective subjects)
                //for (all) assessments
                $allAssessments = DB::table('assessments as a')
                    ->where('a.overall_count', '=', 1)
                    ->where('a.applies_to', '=', 'all')
                    ->where('a.published', '=', 1)
                    ->select('*','a.name as assName')
                    ->get()
                    ->toArray();

                //for (subject) assessments
                $subjectAssessments = DB::table('assessments as a')
                    ->join('assessment_applies as aa', 'a.id', 'aa.assessment_id')
                    ->join('subjects as sub', 'sub.id', 'aa.type_id')
                    ->where('a.overall_count', '=', 1)
                    ->where('a.applies_to', '=', 'subject')
                    //->orWhere('a.applies_to', '=', 'all')
                    ->where('a.published', '=', 1)
                    ->select('*','a.name as assName')
                    ->get()
                    ->toArray();

                //for (section) assessment

                $sectionAssessments = DB::table('sections as sec')
                    ->join('assessment_applies as aa', 'sec.id', 'aa.type_id')
                    ->join('assessments as a', 'a.id', 'aa.assessment_id')
                    //->join('subjects as sub', 'sub.sectionid', '=','sec.id')
                    //->where('sub.sectionid','=','aa.type_id')
                    ->where('a.overall_count', '=', 1)
                    ->where('a.applies_to', '=', 'section')
                    ->where('a.published', '=', 1)
                    ->where('aa.type_id.', '=', $studentDetail->section_id)
                    //->select('*')
                    ->select('*','sub.id as subId','a.name as assName')
                    ->get()
                    ->toArray();

                $assessmentScore    =   StudentAssessmentGradeValue::where([
                            'student_id'  =>  $studentId,
                            'status'      =>  'active'
                ])->get();

            }
            else{
                //TODO assessments(all, class, section, core subjects, elective subjects)
                //for (all) assessments
                $allAssessments = DB::table('assessments as a')
                                    ->where('a.overall_count', '=', 1)
                                    ->where('a.applies_to', '=', 'all')
                                    ->where('a.published', '=', 1)
                                    ->select('*')
                                    ->get()
                                    ->toArray();

                //for (subject) assessments
                /*$subjectAssessments = DB::table('assessments as a')
                                    ->join('assessment_applies as aa', 'a.id', 'aa.assessment_id')
                                    ->join('subjects as sub', 'sub.id', 'aa.type_id')
                                    ->where('sub.id','=','aa.type_id')
                                    ->where('a.overall_count', '=', 1)
                                    ->where('a.applies_to', '=', 'subject')
                                    //->orWhere('a.applies_to', '=', 'all')
                                    ->where('a.published', '=', 1)
                                    ->select('*')
                                    ->get()
                                    ->toArray();*/

                $subjectAssessments = DB::table('assessments as a')
                                    ->join('assessment_applies as aa', 'a.id', 'aa.assessment_id')
                                    ->join('subjects as sub', 'sub.id', 'aa.type_id')
                                    ->where('a.overall_count', '=', 1)
                                    ->where('a.applies_to', '=', 'subject')
                                    //->orWhere('a.applies_to', '=', 'all')
                                    ->where('a.published', '=', 1)
                                    ->select('*','a.name as assName')
                                    ->get()
                                    ->toArray();

                //for (section) assessment
                /*$sectionAssessments = DB::table('assessments as a')
                                    ->join('assessment_applies as aa', 'a.id', 'aa.assessment_id')
                                    ->join('subjects as sub', 'sub.id', '=','aa.type_id')
                                    ->where('sub.sectionid','=','aa.type_id')
                                    ->where('a.overall_count', '=', 1)
                                    ->where('a.applies_to', '=', 'section')
                                    ->where('a.published', '=', 1)
                                    ->select('*')
                                    ->get()
                                    ->toArray();*/

                $sectionAssessments = DB::table('sections as sec')
                                    ->join('assessment_applies as aa', 'sec.id', 'aa.type_id')
                                    ->join('assessments as a', 'a.id', 'aa.assessment_id')
//                                    ->join('subjects as sub', 'sub.sectionid', '=','sec.id')
                                    //->where('sub.sectionid','=','aa.type_id')
                                    ->where('a.overall_count', '=', 1)
                                    ->where('a.applies_to', '=', 'section')
                                    ->where('a.published', '=', 1)
                                    //->select('*')
                                    ->select('*','sub.id as subId','a.name as assName')
                                    ->get()
                                    ->toArray();

                $assessmentScore    =   StudentAssessmentGradeValue::where([
                    'student_id'  =>  $studentId,
                    'status'      =>  'active'
                ])->get();
            }

            //dd($sectionAssessments);

            return response()->json([
                'dynamicOptions'        =>  $dynamicOptions,
                'fixedOptions'          =>  $fixedOptions,
                'template_name'         =>  $checkTranscript->template_type,
                'transcript_name'       =>  $checkTranscript->transcript_name,
                'fixedOptionsValue'     =>  $fixedOptionsValue,
                'dynamicOptionsValue'   =>  $dynamicOptionsValue,
                'allDynamicFields'      =>  $allDynamicFields,
                'gradeSetting'          =>  $gradeSetting,
                'gradePeriod'           =>  $gradePeriod,
                'allAssessments'        =>  $allAssessments,
                'subjectAssessments'    =>  $subjectAssessments,
                'sectionAssessments'    =>  $sectionAssessments,
                'allStudentSubjects'    =>  $allStudentSubjects,
                'assessmentScore'       =>  $assessmentScore,
                'gradeValues'           =>  $gradeValues,
                'gradePeriodTotal'      =>  $gradePeriodTotal,
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Transcript does not exist',
            ]);
        }
    }

    public function allStaticValues(){
        return $data  = [
            'studentRoll'  =>  'MCA001'
        ];
    }

    public function getTranscriptDetails(Request $request){
//        dd($request->all());
        if ($request->transcriptId<>null) {
            $transcriptId = Hashids::decode($request->transcriptId)[0];
        }
        else{
            $transcriptId = Transcript::latest()->first()->id;
        }
        $allValues  =   [];
        if ($request->exists('std')){
            $stdDetail  =   (object)MyHelper::singleUserDetail($request->std,'student');
//            dd($stdDetail);
            $allValues =   [
                            'studentName' =>   $stdDetail->first_name." ".$stdDetail->last_name,
                            'studentClass' =>   $stdDetail->class_code,
                            'studentSection' =>   $stdDetail->section_code,
                            'studentRoll' =>   $stdDetail->roll_number,
                            'studentPhoto' =>   $stdDetail->photo
                        ];
        }
//        dd($allValues);

        $fixedOptions    =   [];
        $dynamicOptions  =   [];

        $checkTranscript    =   Transcript::findOrfail($transcriptId);
        if ($checkTranscript){
            $retrieveFixedOptions     =   TranscriptFixedOption::select('option_name')
                                            ->where('fk_transcript_id','=',$transcriptId)
                                            ->get();

            foreach ($retrieveFixedOptions as $value){
                array_push($fixedOptions,$value->option_name);
            }

            $retrieveDynamicOptions   =   TranscriptDynamicOption::where('fk_transcript_id',$transcriptId)->get();

            foreach ($retrieveDynamicOptions as $value){
                array_push($dynamicOptions,$value->fk_dynamic_field_id);
            }

            $allDynamicFields   =   DB::table('dynamic_fields as df')
                ->join('dynamic_groups as dg','dg.id','=','df.dynamic_group_id')
                ->join('group_types as gt','gt.id','=','dg.group_type_id')
                ->where('group_type','student')
                ->select('df.id','df.label_name')
                ->get();

            return response()->json([
                'dynamicOptions'    =>  $dynamicOptions,
                'fixedOptions'      =>  $fixedOptions,
                'template_name'     =>  $checkTranscript->template_type,
                'transcript_name'   =>  $checkTranscript->transcript_name,
                'allDynamicFields'  =>  $allDynamicFields,
                'allValues'         =>  $allValues
            ]);

        }
        else{
            return response()->json([
                'status'    =>  'fail',
                'message'   =>  'Transcript does not exist',
            ]);
        }
    }

    public function indexTranscript(){
        //dd(Hashids::decode(Hashids::encode(2))[0]);
        $allDynamicFields   =   DB::table('dynamic_fields as df')
                                ->join('dynamic_groups as dg','dg.id','=','df.dynamic_group_id')
                                ->join('group_types as gt','gt.id','=','dg.group_type_id')
                                ->where('group_type','student')
                                ->select('df.id','df.label_name')
                                ->get();
        //dd($allDynamicFields);

        //$allDynamicFields   =   DynamicField::orderBy('label_name','ASC')->get();

        $allTranscripts =   Transcript::where('status','active')->get();
        return view('assessment-gradings.transcripts.index-gradings',[
                'allDynamicFields'  =>  $allDynamicFields,
                'allTranscripts'    =>  $allTranscripts,
        ]);
    }

    public function saveCustomTranscript(Request $request){
        //dd($request->all());

        DB::beginTransaction();
        try{
            $allFixedOptions     =   explode(',',$request->allSelected);
            if ($request->allSelectedDynamic<>null){
                $allDynamicOptions   =   explode(',',$request->allSelectedDynamic);
            }

            //save transcript
            $saveNewTranscript  =   new Transcript;
            $saveNewTranscript->transcript_name =   $request->transcript_name;
            $saveNewTranscript->template_type   =   $request->template_name;
            $saveNewTranscript->save();

            //save static options
            foreach ($allFixedOptions as $key=>$value){
                $newStaticOption   =   new TranscriptFixedOption;
                $newStaticOption->fk_transcript_id  =   $saveNewTranscript->id;
                $newStaticOption->option_name       =   $value;
                $newStaticOption->save();
            }

            //save dynamic options
//            dd($request->allSelectedDynamic,$allDynamicOptions);
            if ($request->allSelectedDynamic<>null){
                foreach ($allDynamicOptions as $key=>$value){
                    $newDynamicOption   =   new TranscriptDynamicOption;
                    $newDynamicOption->fk_transcript_id     =   $saveNewTranscript->id;
                    $newDynamicOption->fk_dynamic_field_id  =   $value;
                    $newDynamicOption->save();
                }
            }
//            dd('success');
            DB::commit();
            return redirect()->back()->with('success','Transcript has been save successfully');
        }
        catch (\Exception $e){
            dd($e->getMessage());
            DB::rollBack();
            return redirect()->back()->with('error',$e->getMessage());
        }
    }

    public function transcriptTemplate2(){
        return view('assessment-gradings.transcripts.template2');
    }

    public function transcriptTemplate(){
        return view('assessment-gradings.transcripts.template');
    }

}
