<?php

namespace App\Http\Controllers\Badges;

use App\Login;
use App\models\AcademicProcess\AcademicSession;
use App\models\AssessmentGradings\Assessment;
use App\models\Badges\Badge;
use App\models\Badges\BadgeAutoIssue;
use App\models\Badges\BadgeManualIssue;
use App\models\Badges\BadgesAssign;
use App\models\CustomTemplate\CustomTemplate;
use App\models\GroupType;
use App\models\Parents\ParentGuardian;
use App\models\Section;
use App\models\Students\AdmittedStudent;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Vinkla\Hashids\Facades\Hashids;

class BadgesController extends Controller{

    public function __construct(){
//        $this->currentSessionId   =   MyHelper::currentSessionId();
        $this->middleware(function ($request, $next) {
            // fetch session and use it in entire class with constructor
            $this->currentSessionId = Session::get('acc_session');
            if ( $this->currentSessionId==null){
                $this->currentSessionId = MyHelper::currentSessionId();
            }
            return $next($request);
        });
    }

    public function deleteBadge(Request $request){
        //dd($request->all());
        $badgeId    =   Hashids::decode($request->badge_id)[0];
        //check if exist
        if (Badge::findOrFail($badgeId)->exists()){
            //check if assigned


            $retrieveBadge  =   Badge::findOrFail($badgeId);
            $imageName      =   $retrieveBadge->image_name;
            $retrieveBadge->deleted_at    =   now();
            $retrieveBadge->update();

            return response()->json([
                'status'    =>  'success',
            ]);
        }
        else{
            return response()->json([
                'status'    =>  'error',
                'message'   =>  'Badge not found.'
            ]);
        }

    }

    public function updateBadge(Request $request){
        //dd($request->all());
        $request->validate([
            'badgeName'         =>  'required',
            'badgeVersion'      =>  'required',
            'badgeLanguage'     =>  'required',
            'badgeDescription'  =>  'required',
        ]);
        if ($request->badgeExpiry=='1'){
            $request->validate([
                'badgeExpiryDate'   =>  'required'
            ]);
        }
        $badgeId    =   Hashids::decode($request->badgeId)[0];
        if (Badge::findOrFail($badgeId)->exists()){
            DB::beginTransaction();
            try{
                $updateBadge  =   Badge::findOrFail($badgeId);
                $updateBadge->badge_name      =   $request->badgeName;
                $updateBadge->version         =   $request->badgeVersion;
                $updateBadge->language        =   $request->badgeLanguage;
                $updateBadge->description     =   $request->badgeDescription;
                if ($request->badgeImage){
                    //delete previous
                    Storage::delete('public/Badges/'.$updateBadge->image_name);

                    //start Doc
                    $filenameWithExt    =   $request->file('badgeImage')->getClientOriginalName();
                    $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
                    $extension          =   $request->file('badgeImage')->getClientOriginalExtension();
                    $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
                    $license_doc_path   =   $request->file('badgeImage')->storeAs('public/Badges/',$fileNameToStore);
                    //end Doc

                    $updateBadge->image_name      =   $fileNameToStore;
                }
                //$updateBadge->expiry          =   $request->badgeExpiry;
                if ($request->badgeExpiry=='1'){
                    $updateBadge->expiry_date     =   $request->badgeExpiryDate;
                }
                else{
                    $updateBadge->expiry_date     =   null;
                }

                $updateBadge->update();

                DB::commit();
                return redirect()->back()->with('success','Badge has been updated successfully');
            }
            catch (\Exception $e){
                DB::rollback();
                return redirect()->back()->with('error','Something went wrong');
            }
        }
        else{
            return redirect()->back()->with('error','Badge not found');
        }

    }

    public function assignBadgeCriteria(Request $request){
        //dd($request->all());
        if (($request->automatic=='on')||($request->manualCheck=='on')){
            if ($request->has('automatic')){
                $request->validate([
                    'selectedAssessment'  =>  'required',
                    'minGrade'            =>  'required|numeric',
                ]);
            }
            if ($request->has('manualCheck')){
                $request->validate([
                    'manual'    =>  'required'
                ]);
            }

            DB::beginTransaction();
            try{
                $bagdeId    =   Hashids::decode($request->badgeId)[0];
                //delete previous
                if (BadgeAutoIssue::where('fk_badge_id',$bagdeId)->exists()){
                    BadgeAutoIssue::where('fk_badge_id',$bagdeId)->delete();
                }
                //delete previous
                if (BadgeManualIssue::where('fk_badge_id',$bagdeId)->exists()){
                    BadgeManualIssue::where('fk_badge_id',$bagdeId)->delete();
                }

                if ($request->has('automatic')){
                    foreach ($request->selectedAssessment as $index=>$assId){
                        $saveAutoCriteria   =   new BadgeAutoIssue;
                        $saveAutoCriteria->fk_badge_id          =   $bagdeId;
                        $saveAutoCriteria->fk_assessment_id     =   $assId;
                        $saveAutoCriteria->min_assessment_score =   $request->minGrade;
                        $saveAutoCriteria->save();
                    }
                }
                if ($request->has('manualCheck')){
                    foreach ($request->manual as $index=>$manualValue){
                        $saveManualCriteria =   new BadgeManualIssue;
                        $saveManualCriteria->fk_badge_id  =   $bagdeId;
                        $saveManualCriteria->issue_by     =   $manualValue;
                        $saveManualCriteria->save();
                    }
                }

                DB::commit();
                return redirect()->back()->with('success','Criteria assigned successfully.');
            }
            catch (\Excetion $e){
                DB::rollBack();
                return redirect()->back()->with('error','Something went wrong');
            }
        }
        else{
            return redirect()->back()->with('error','Please select Atleast one criteria');
        }

    }

    public function saveBadge(Request $request){
        //dd($request->all());
        $request->validate([
            'templateName'         =>  'required',
//            'badgeVersion'      =>  'required',
//            'badgeLanguage'     =>  'required',
            'templateDescription'  =>  'required',
//            'badgeImage'        =>  'required',
        ]);
        if ($request->badgeExpiry=='1'){
            $request->validate([
                'badgeExpiryDate'   =>  'required'
            ]);
        }
        DB::beginTransaction();
        try{

            /*//start Doc
            $filenameWithExt    =   $request->file('badgeImage')->getClientOriginalName();
            $filename           =   pathinfo($filenameWithExt,PATHINFO_FILENAME);
            $extension          =   $request->file('badgeImage')->getClientOriginalExtension();
            $fileNameToStore    =   $filename.'_'.time().'.'.$extension;
            $license_doc_path   =   $request->file('badgeImage')->storeAs('public/Badges/',$fileNameToStore);
            //end Doc*/
            if (!Badge::where([
                'type'  =>  $request->type,
                'badge_name'  =>   $request->templateName,
                'acc_sess_id'   =>  $this->currentSessionId
            ])->exists()) {

                $saveBadge = new Badge;
                $saveBadge->badge_name = $request->templateName;
                $saveBadge->version = "v1";
                $saveBadge->language = "eng";
                $saveBadge->description = $request->templateDescription;
                $saveBadge->image_name = "sample.jpg";
                $saveBadge->expiry_date = $request->badgeExpiryDate;
                $saveBadge->type = $request->type;
                $saveBadge->acc_sess_id = $this->currentSessionId;
                $saveBadge->save();

                DB::commit();
                return redirect()->back()->with('success', "$request->type has been created successfully");
            }
            else{
                DB::rollback();
                return redirect()->back()->with('error', "$request->templateName Already exists");
            }
        }
        catch (\Exception $e){
            DB::rollback();
            return redirect()->back()->with('error',$e->getMessage().":".$e->getLine());
        }

    }

    public function badgesIndex(Request $request,$type){
//        dd($type);
        $allBadges                =   Badge::where([
            'type'  =>  $type,
            'acc_sess_id'   =>  $this->currentSessionId
        ])->get();
        $allAssessment            =   Assessment::get();
        $allBadgesAutoCriteria    =   BadgeAutoIssue::get();
        $allBadgesManualCriteria  =   BadgeManualIssue::get();
//        dd($allBadges);
        /*return view('badges.badges',[
            'allBadges'                =>  $allBadges,
            'allAssessment'            =>  $allAssessment,
            'allBadgesAutoCriteria'    =>  $allBadgesAutoCriteria,
            'allBadgesManualCriteria'  =>  $allBadgesManualCriteria,
        ]);*/
        return view('badges.badges_new',[
            'allBadges'                =>  $allBadges,
            'allAssessment'            =>  $allAssessment,
            'allBadgesAutoCriteria'    =>  $allBadgesAutoCriteria,
            'allBadgesManualCriteria'  =>  $allBadgesManualCriteria,
            'templateType'      =>  $type
        ]);
    }

    public function badgeDetail(Request $request){
        //dd($BadgeId);
        $tid    =   Hashids::decode($request->tid)[0];
        //dd($tid);
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
        $applicable =   $retrieveTemplate->applicable;
        if ($applicable=="student"){
            $classes    =   MyHelper::academic("classes",$this->currentSessionId);
            $sections   =   MyHelper::academic("sections",$this->currentSessionId);
            //dd($classes,$sections);
            /*  return view('custom_templates.custom_template_details',[
                  'classes'       =>  $classes,
                  'sections'      =>  $sections,
                  'applicable'    =>  $applicable,
                  'tid'           =>  $request->tid,
              ]); */
            return view('badges.badge_details',[
                'classes'       =>  $classes,
                'sections'      =>  $sections,
                'applicable'    =>  $applicable,
                'tid'           =>  $request->tid,
            ]);
        }
        elseif ($applicable=="teacher"){
            //dd('teacher');
            $applications   =   MyHelper::allUsers('teachers');
//            dd($applications);
            return view('custom_templates.custom_template_details_tea_staff',[
                'applications'           =>  $applications,
                'temp_id'               =>  $request->tid,
                'type'              =>  "Teachers"
            ]);

        }
        elseif ($applicable=="staff"){
            dd('staff');
        }
        else{
            dd('other');
        }
    }

    public function badgeSectionStudents(Request $request){
     //   dd($tid);
        $sectionId  =   Hashids::decode($request->sid)[0];
        $temp_id    =   $request->tid;
//        dd($sectionId);
        $sectionStudents    =   MyHelper::allUsers('students',$this->currentSessionId,null,$sectionId);
        $students   =   $sectionStudents['details'];
        //dd($students);
        $tid    =   Hashids::decode($temp_id)[0];
        //dd($tid);
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
//        dd($retrieveTemplate);
        $assign = Login::join('badges_assigns','badges_assigns.user_id','logins.id')->get();
       // dd($assign);
        return view('badges.section_students',[
            'students' =>  $students,
            'temp_id'  =>  $temp_id,
            'section_id'  =>  $request->sid,
            'retrieveTemplate'  =>  $retrieveTemplate,
            'assign'  =>  $assign,
        ]);
    }

    public function badgeAssign(Request $request){
//        dd($request->all());
        $temp_id    =   $request->badge_id;
        $tid    =   Hashids::decode($temp_id)[0];
        //dd($tid);
      /*  $badge = Badge::where([
            'id' => $tid,
        ])->first();*/
      // dd($badge);

        $login = Login::where([
            'unique_id' => $request->user_id,
        ])->first();

       // dd($login);
        if (!BadgesAssign::where([
            'badge_id'=> $tid,
            'user_id'=> $login->id,
        ])->exists()) {
            $newassignbadge = new BadgesAssign();
            $newassignbadge->assigned_on = Carbon::now();
            $newassignbadge->badge_id = $tid;
            $newassignbadge->status = 'active';
            $newassignbadge->user_id = $login->id;
            //dd($newassignbadge);
            $newassignbadge->save();
            return response()->json([
                'status'=> "success",
                'message'   =>  "successful"
            ]);
        }
        else{
            return response()->json([
                'status'=> "error",
                'message'   =>  "already assigned"
            ]);
        }

    }

    public function searchStudent(Request $request,$tid){
      //  dd($BadgeId);
        //dd($request->all());
        $searchKey  =   $request->unique_id;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->unique_id,
                    'user_type'   =>  "student"
                ])->first();
               // dd($loginTable);
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student");
                }
            }
            else{
                //parents phone
                $parents    =   ParentGuardian::where('mobile','LIKE',"%{$searchKey}%")->get(['id']);
                foreach ($parents as $parent){
                    $students   =   AdmittedStudent::where('parent_id',$parent->id)->get(['id']);
                    foreach ($students as $student){
                        $login  =   Login::where([
                            'user_type' =>  "student",
                            'user_id' =>  $student->id,
                        ])->first();
                        if(!in_array($login->unique_id, $all_unique_ids, true)){
                            array_push($all_unique_ids, $login->unique_id);
                            $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student");
                        }
                    }
                }
//                    dd($parents);
//                    dd('phone');
            }
        }
        elseif (is_string($searchKey)){
            //student name
//            dd('string');
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $students   =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','=','si.student_id')
                ->where([
                    'ads.deleted_at'    =>  null,
                    'si.deleted_at'    =>  null,
                    'si.dynamic_field_id'    =>  $studentFirstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('ads.id','si.value')
                ->get();
//            dd($students);
            foreach ($students as $student) {
                $login = Login::where([
                    'user_type' => "student",
                    'user_id' => $student->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                }
            }
        }
        else{
            dd('other 2');
        }
//        dd($all_unique_ids);
//        dd($studentsArray);

        /*$studentDetails   =   MyHelper::singleUserDetail($student->id,"student");*/
       /* $currSessId       =   $this->currentSessionId;
        $sectionId        =   null;
        $classId          =   null;
        $show             =   0;
        $allSections      =   null;
        $allCourses       =   MyHelper::academic('courses',$currSessId);
        $allClasses       =   MyHelper::academic('classes',$currSessId);
        $allSession       =   AcademicSession::where('status','active')->get(['id','session_name']);*/
        //dd(array($studentDetails));
        $sectionId          =   AdmittedStudent::where([
            'id' => $loginTable->user_id
        ])->first();
        //dd($retrieveSectionID);

        $retrieveClassID = Section::where([
            'id' => $sectionId->section_id
        ])->first();
        //dd($retrieveClassID);

       /* $sectionId  =   Hashids::decode($request->sid)[0];*/
//        dd($sectionId);
        $sectionStudents    =   MyHelper::singleUserDetail($loginTable->user_id,"student");
        $students[]   =   $sectionStudents;
        //dd($students);
        $temp_id    =   $tid;
        $tid    =   Hashids::decode($temp_id)[0];
        //dd($tid);
        $retrieveTemplate   =   CustomTemplate::findOrFail($tid);
//        dd($retrieveTemplate);
        $assign = Login::join('badges_assigns','badges_assigns.user_id','logins.id')->get();

        return view("badges.section_students",[
           /* 'allSession'        =>  $allSession,*/
            'applications'      =>  $studentsArray,
//            'applications'      =>  array($studentDetails),
           /* 'selectedSessId'    =>  $currSessId,
            'allCourses'        =>  $allCourses,
            'allClasses'        =>  $allClasses,
            'show'              =>  $show,
            'classId'           =>  $classId,
            'sectionId'         =>  $sectionId,
            'allSections'       =>  $allSections,*/
            'unique_id'         =>  $request->unique_id,
            'students' =>  $students,
            'temp_id'  =>  $temp_id,
            'retrieveTemplate'  =>  $retrieveTemplate,
            'assign'  =>  $assign,
            'retrieveClassID'  =>  $retrieveClassID,
        ]);
    }

    public function searchStudents(Request $request){
        //dd($request->all());
        $searchKey  =   $request->search;
//        dd($searchKey);
        $all_unique_ids =   [];
        $studentsArray   =   [];
        if (is_numeric($searchKey)){
//            dd('number');
            //unique id
            if (in_array($searchKey, range(0000, 9999))){
//                    dd('unique id');
                $loginTable =   Login::where([
                    'unique_id'   =>  $request->search,
                    'user_type'   =>  "student"
                ])->first();
                if (!$loginTable){
                    return redirect()->back()->with([
                        'error' =>  "Invalid Unique Id"
                    ]);
                }
                if(!in_array($searchKey, $all_unique_ids, true)){
                    array_push($all_unique_ids, $searchKey);
                    $studentsArray[]    = MyHelper::singleUserDetail($loginTable->user_id,"student");
                }
            }
            else{
                //parents phone
                $parents    =   ParentGuardian::where('mobile','LIKE',"%{$searchKey}%")->get(['id']);
                foreach ($parents as $parent){
                    $students   =   AdmittedStudent::where('parent_id',$parent->id)->get(['id']);
                    foreach ($students as $student){
                        $login  =   Login::where([
                            'user_type' =>  "student",
                            'user_id' =>  $student->id,
                        ])->first();
                        if(!in_array($login->search, $all_unique_ids, true)){
                            array_push($all_unique_ids, $login->search);
                            $studentsArray[]    = MyHelper::singleUserDetail($student->id,"student");
                        }
                    }
                }
//                    dd($parents);
//                    dd('phone');
            }
        }
        elseif (is_string($searchKey)){
//            dd('string');
            //student name
//            dd('string');
            $studentGroupTypeID     =   GroupType::where('group_type','student')->first();
            $studentFirstNameDFid   =   DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$studentGroupTypeID->id)
                ->where('df.field_id','student_first_name')
                ->select('df.id')
                ->first();
//            dd($studentFirstNameDFid);
            $students   =   DB::table('admitted_students as ads')
                ->join('student_inserts as si','ads.id','=','si.student_id')
                ->where([
                    'ads.deleted_at'    =>  null,
                    'si.deleted_at'    =>  null,
                    'si.dynamic_field_id'    =>  $studentFirstNameDFid->id,
                ])
                ->where('value','LIKE',"%{$searchKey}%")
                ->select('ads.id','si.value')
                ->get();
//            dd($students);
            foreach ($students as $student) {
                $login = Login::where([
                    'user_type' => "student",
                    'user_id' => $student->id,
                ])->first();
                if (!in_array($login->unique_id, $all_unique_ids, true)) {
                    array_push($all_unique_ids, $login->unique_id);
                    $studentsArray[] = MyHelper::singleUserDetail($student->id, "student");
                }
            }
        }
        else{
            dd('other 2');
        }
//        dd($all_unique_ids);
//        dd($studentsArray);

        /*$studentDetails   =   MyHelper::singleUserDetail($student->id,"student");*/
        $currSessId       =   $this->currentSessionId;
        $sectionId        =   null;
        $classId          =   null;
        $show             =   0;
        $allSections      =   null;
        $allCourses       =   MyHelper::academic('courses',$currSessId);
        $allClasses       =   MyHelper::academic('classes',$currSessId);
        $allSession       =   AcademicSession::where('status','active')->get(['id','session_name']);
        //dd(array($studentDetails));
        /* return view("students.applications",[
             'allSession'        =>  $allSession,
             'applications'      =>  array($studentDetails),
             'selectedSessId'    =>  $currSessId,
             'allCourses'        =>  $allCourses,
             'allClasses'        =>  $allClasses,
             'show'              =>  $show,
             'classId'           =>  $classId,
             'sectionId'         =>  $sectionId,
             'allSections'       =>  $allSections,
             'unique_id'         =>  $request->unique_id,
         ]); */
        return response()->json($studentsArray);
    }
}
