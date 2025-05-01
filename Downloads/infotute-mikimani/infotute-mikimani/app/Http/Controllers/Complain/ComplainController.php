<?php

namespace App\Http\Controllers\Complain;

use App\models\AcademicProcess\AcademicCourse;
use App\models\AcademicProcess\AcademicSpecialization;
use App\models\Clas;
use App\models\Complain\Complain;
use App\models\Complain\ComplainCategory;
use App\models\Complain\ComplainCategoryHead;
use App\models\Department;
use App\models\GroupType;
use App\models\Section;
use App\models\Teachers\Teacher;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Pagination\Paginator;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use RealRashid\SweetAlert\Toaster;
use Vinkla\Hashids\Facades\Hashids;
use RealRashid\SweetAlert\Facades\Alert;

class ComplainController extends Controller
{
    //get complain category page
    public function complainCategory()
    {
        $category = ComplainCategory::all();

        $complainCat = DB::table('complain_categories')
            ->join('complain_category_heads','complain_category_heads.category_id','=','complain_categories.id')
            ->where('complain_category_heads.status',1)
            ->select('complain_category_heads.user_type','complain_category_heads.user_type_id','complain_category_heads.category_id')
            ->get();

        $data = ['complainCat' => $complainCat,'category' => $category];

    //    return view('complain.complain_category',$data);
        return view('complain.complain_category_new',$data);
    }

    //save complain category
    public function saveComplainCategory(Request $request)
    {
        $request->validate([
            'ComplainCat' => 'required|min:3|max:200'
        ]);

        if(!ComplainCategory::where(['complain_category'=>$request->x])->exists())
        {
            $complainCat = new ComplainCategory();
            $complainCat->complain_category = $request->ComplainCat;
            $complainCat->status = 1;
            if($complainCat->save())
            {
                toast('Complain Category Saved Successfully','success')->autoclose(10000);
               return redirect()->route('complain-category');
            }
        }
        else
        {
            toast('Something went wrong! Please try again','error')->autoclose(10000);
            return redirect()->route('complain-category')->with('message','Category could not be saved');
        }
    }

    //edit complain category
    public function editComplainCategory(Request $request)
    {
        $request->validate([
            'uId'          => 'required|exists:complain_categories,id',
            'categoryName' => 'required|min:3|max:200'
        ]);

        if(ComplainCategory::where(['id'=>$request->uId,'status'=>1])->exists())
        {
            $editCategory = ComplainCategory::where(['id'=>$request->uId,'status'=>1])->first();
            $editCategory->complain_category = $request->categoryName;
            if($editCategory->update())
            {
                toast('Category Edited Successfully','success')->autoclose(10000);
                return redirect()->route('complain-category');
            }
            else
            {
                toast('Category could not be edited','error')->autoclose(10000);
                return redirect()->route('complain-category')->with('message','Category could not be edited');
            }
        }
    }

    //get teachers or staff to assign as head to complain category
    //helper class
    public function getAllUsers($type,$id)
    {
//        dd($type);
        if ($type=="staff"){
            $myType =   "staffs";
        }
        else{
            $myType =   "teachers";
        }
        $details = MyHelper::allUsers($myType);
        $detailsTeacher= ComplainCategoryHead::where(['category_id' => $id,'user_type' => $type,'status' => 1])->get();

        $data = ['details' => $details,'detailsTeacher' => $detailsTeacher];
        return $data;
    }

    //post assign/retract head to complain category
    public function assignHeadComplainCategory(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'id'       => 'required|exists:complain_categories,id',
            'userType' => 'required|in:teacher,staff',
//            'userId*' => 'required'
        ]);

        $getUser = ComplainCategoryHead::where(['status'=>1,'user_type'=>$request->userType,'category_id'=>$request->id])->get();

        foreach ($getUser as $head)
        {
            $head->delete();
        }

        if($request->userId != null)
        {
            foreach ($request->userId as $user)
            {
                $addHead = new ComplainCategoryHead();
                $addHead->category_id = $request->id;
                $addHead->user_type = $request->userType;
                $addHead->user_type_id = $user;
                $addHead->status = 1;

                $addHead->save();
            }
        }

        toast('Category Head Assigned Successfully','success')->autoclose(10000);

        return redirect()->route('complain-category');

    }

    //enable/disable complain category
    public function enableDisableCategory(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'id' => 'required|exists:complain_categories,id'
        ]);

        $getCategoryCheck = ComplainCategory::where(['id'=>$request->id])->pluck('status')->first();

        if($getCategoryCheck == 1)
        {
            $getCategory = ComplainCategory::where(['id'=>$request->id,'status'=>1])->first();
            $getCategory->status = 0;
            if($getCategory->update())
            {
                return response()->json([
                    'status' => 'disable'
                ]);
            }
        }
        elseif ($getCategoryCheck == 0)
        {
            $getCategory = ComplainCategory::where(['id'=>$request->id,'status'=>0])->first();
            $getCategory->status = 1;
            if($getCategory->update())
            {
                return response()->json([
                    'status' => 'enable'
                ]);
            }
        }
        else
        {
            return response()->json([
                'status' => 'fail'
            ]);
        }


    }

    //get all complaints
    public function getAllComplains($id=null)
    {

        $complainCategory = ComplainCategory::where('status',1)->get();
        if (Auth::user()->user_type=="super_admin"){
            $complain = DB::table('complains')
                ->join('complain_categories', 'complain_categories.id', '=', 'complains.complain_category_id')
                ->where([
                    'complains.status' => 1,
                ])
                ->select('complains.*', 'complain_categories.complain_category')
                ->orderByDesc('updated_at')
                ->get();
            $complain  =   $this->paginate(collect($complain));
        }
        else {
            $complain = DB::table('complains')
                ->join('complain_categories', 'complain_categories.id', '=', 'complains.complain_category_id')
                ->where([
                    'complains.status' => 1,
                    'complains.complain_by_type' => Auth::user()->user_type,
                    'complains.complain_by_type_id' => Auth::user()->user_id
                ])
                ->select('complains.*', 'complain_categories.complain_category')
                ->orderByDesc('updated_at')
                ->get();
            $complain  =   $this->paginate(collect($complain));
        }

        if ($id !== null){
            $id   = Hashids::decode($id)[0];
            $dept = Department::findOrFail($id);
            $allClass = Clas::where('departmentid',$id)->orderBy('name', 'asc')->get();

         /*   return view('complain.all_complains',[
                'allClass' => $allClass,
                'deptt'    => $dept,
                'complainCategory' => $complainCategory,
                'allComplain' => $complain
            ]);  */

            return view('complain.all_complains_new',[
                'allClass' => $allClass,
                'deptt'    => $dept,
                'complainCategory' => $complainCategory,
                'allComplain' => $complain
            ]);
        }
        else{
            $allClass = Clas::where('status','=','active')->orderBy('name', 'asc')->get();
            $allCourse = AcademicCourse::where('status','active')->orderBy('name','ASC')->get();

         /*   return view('complain.all_complains',[
                'allClasses' => $allClass,
                'allCourses' => $allCourse,
                'complainCategory' => $complainCategory,
                'allComplain' => $complain
            ]);  */
            return view('complain.all_complains_new',[
                'allClasses' => $allClass,
                'allCourses' => $allCourse,
                'complainCategory' => $complainCategory,
                'allComplain' => $complain
            ]);
        }


//        return view('complain.all_complains',$data);
    }

    //get complain form // not used
    public function complainForm($id=null)
    {
        $complainCategory = ComplainCategory::where('status',1)->get();

        if ($id !== null){
            $id   = Hashids::decode($id)[0];
            $dept = Department::findOrFail($id);
            $allClass = Clas::where('departmentid',$id)->orderBy('name', 'asc')->get();

            return view('complain.add_complain',[
                'allClass' => $allClass,
                'deptt'    => $dept,
                'complainCategory' => $complainCategory
            ]);
        }
        else{
            $allClass = Clas::where('status','=','active')->orderBy('name', 'asc')->get();
            $allCourse = AcademicCourse::where('status','active')->orderBy('name','ASC')->get();

            return view('complain.add_complain',[
                'allClasses' => $allClass,
                'allCourses' => $allCourse,
                'complainCategory' => $complainCategory
            ]);
        }

    }

    //post complain
    public function addComplainPost(Request $request)
    {

//        dd($request->all());
//        dd($request->all(),Auth::user()->user_type,Auth::user()->id);

//        $request->validate([
//            'user_type'   => 'required|in:parents,staffs,students,teachers',
//            'user'        => 'required',
//            'complainCat' => 'required|exists:complain_categories,id',
//            'title'       => 'required|min:3|max:200',
//            'description' => 'required|min:3|min:2000'
//        ]);

        do
        {
            $category = ComplainCategory::where('id',$request->complainCat)->first();
            $random = mt_rand(1000,9990);
            $words = explode(" ", $category->complain_category);
            $acronym = "";
/*
            foreach ($words as $w) {
                $acronym .= $w[0];
            }
            $unique_id = $acronym.'/'.Carbon::today()->format('dmY').'/'.$random;*/
            $unique_id = $random;

        }while(Complain::where('unique_id',$unique_id)->exists());

        $addComplain = new Complain();
        $addComplain->unique_id = $unique_id;
        $addComplain->user_type = $request->user_type;
        $addComplain->user_type_id = $request->user;
        $addComplain->title = $request->title;
        $addComplain->description = $request->description;
        if($request->file == "")
        {

        }
        else
        {
            //extension
            $filenameWithExt = $request->file('file')->getClientOriginalName();
            //get file name
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            //get file extension
            $extension = $request->file('file')->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
            //upload image to public/Images folder
            $path = $request->file('file')->storeAs('public/complain', $fileNameToStore);

            //image name
            $addComplain->attachment = $fileNameToStore;
        }

        $addComplain->complain_by_type = Auth::user()->user_type;
        $addComplain->complain_by_type_id = Auth::user()->user_id;
        $addComplain->complain_status = 0;
        $addComplain->status = 1;
        $addComplain->visible = 0;
        $addComplain->complain_category_id = $request->complainCat;

        $addComplain->save();

        return redirect()->back()->with('success','Complain save successfull');
        /*Alert::success('Success', 'Complain Saved')->autoclose(10000);
        return redirect()->route('all-complain');*/
    }

    //get class, course when student or parents selected //complain form
    public function retrieveBaseClass(Request $request)
    {
//        dd($request->all());
        if ($request->exists('course_id'))
        {
            $allSpecial  =  AcademicSpecialization::where('course_id','=',$request->course_id)->get(['id','name']);
            $spe         =  0;
            $allClass    =  null;

            if (count($allSpecial) > 0)
            {
                $spe  =  1;
            }
            else
            {
                $allClass  =  Clas::where([
                    ['type','=','course'],
                    ['type_id','=',$request->course_id],
                ])->orderBy('name','ASC')->get(['id','name']);
            }

            return response()->json([
                'spe'         =>  $spe,
                'allSpecial'  =>  $allSpecial,
                'allClass'    =>  $allClass,
            ]);
        }
        elseif($request->exists('special_id'))
        {
            $allClass  =  Clas::where([
                ['type','=','specialization'],
                ['type_id','=',$request->special_id],
            ])->orderBy('name','ASC')->get(['id','name']);

            return response()->json([
                'allClass' => $allClass,
            ]);
        }
        else
        {
            $allClass  =  Clas::where([
                ['type_id','=',null],
            ])->orderBy('name','ASC')->get(['id','name']);

            return response()->json([
                'allClass' => $allClass,
            ]);
        }
    }

    //method to get section based on class
    public function retrieveSection(Request $request){
        $allSection = Section::where('classid', $request->ClasId)->orderBy('name', 'asc')->get();
        $classSubjects  =  DB::table('subjects as sub')
            ->join('academic_link_subject_classes as clsSub','sub.id','=','clsSub.subject_id')
            ->where([
                ['clsSub.class_id','=', $request->ClasId],
                ['sub.status','=','active'],
                ['sub.deleted_at','=',null],
                ['clsSub.status','=','active'],
                ['clsSub.deleted_at','=',null],
            ])
            ->select('sub.id as id','sub.name as name')
            ->orderBy('name','ASC')
            ->get();
        return response()->json([
            'allSection'     =>  $allSection,
            'classSubjects'  =>  $classSubjects
        ]);
    }

    //get student/parents for complain form
    public function displayStudent(Request $request)
    {
         return MyHelper::getStudentList($request->SecId);
    }

    //get teachers and staff for complain list
    public function getTeachers($type)
    {
        if($type == "teachers")
        {
            $allTeachers    =   Teacher::where([
                ['status','=','active'],
                ['deleted_at','=',null],
            ])->select('id','teacher_ID')->get();
            $teacherGroupTypeID    =  GroupType::where('group_type','teacher')->first();
            $teacherFirstNameDFid  =  DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_first_name')
                ->select('df.id')
                ->first();
            $teachersFirstName=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherFirstNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $teacherLastNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_last_name')
                ->select('df.id')
                ->first();
            $teachersLastName=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherLastNameDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $teacherPhoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_phone')
                ->select('df.id')
                ->first();
            $teacherPhoneNumbers=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherPhoneNoDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $teacherEmailDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_email')
                ->select('df.id')
                ->first();
            $teacherEmails=DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherEmailDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $teacherPhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$teacherGroupTypeID->id)
                ->where('df.field_id','teacher_photo')
                ->select('df.id')
                ->first();
            $teacherPhotos  =  DB::table('teachers as t')
                ->join('teacher_inserts as ti','t.id','ti.teacher_id')
                ->where('dynamic_field_id',$teacherPhotoDFid->id)
                ->select('ti.teacher_id','ti.value')
                ->get();
            $details  =  [];
            foreach ($allTeachers as $abi=>$single){
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['id_no']       =  $single->teacher_ID;
                $single_user['first_name']  =  null;
                $single_user['last_name']   =  null;
                $single_user['phone']       =  null;
                $single_user['email']       =  null;
                $single_user['photo']       =  null;
                foreach ($teachersFirstName as $tal=>$first){
                    if ($single->id==$first->teacher_id){
                        $single_user['first_name']  =  $first->value;
                    }
                }
                foreach ($teachersLastName as $tal=>$last){
                    if ($single->id==$last->teacher_id){
                        $single_user['last_name']  =  $last->value;
                    }
                }
                foreach ($teacherPhoneNumbers as $tal=>$phone){
                    if ($single->id==$phone->teacher_id){
                        $single_user['phone']  =  $phone->value;
                    }
                }
                foreach ($teacherEmails as $tal=>$email){
                    if ($single->id==$email->teacher_id){
                        $single_user['email']  =  $email->value;
                    }
                }
                foreach ($teacherPhotos as $tal=>$photo){
                    if ($single->id==$photo->teacher_id){
                        $single_user['photo']  =  $photo->value;
                    }
                }
                $details[]  =  $single_user;
            }
            return $details;
        }
        elseif ($type == "staffs")
        {
            $applications  =  DB::table('dynamic_field_users as as')
                ->where([
                    ['user_type','=','staff'],
                    ['status','=','active'],
                    ['deleted_at','=',null]
                ])
                ->select('*')
                ->get();
            $groupTypeID  =  GroupType::where('group_type','staff')->first();
            $staffFirstNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_first_name')
                ->select('df.id')
                ->first();
            $staffFirstName=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffFirstNameDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $staffLastNameDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_last_name')
                ->select('df.id')
                ->first();
            $staffLastName=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffLastNameDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $staffPhoneNoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_phone')
                ->select('df.id')
                ->first();
            $staffPhoneNumbers=DB::table('dynamic_field_users as as')
                ->join('dynamic_field_user_datas as si','as.id','si.user_id')
                ->where('dynamic_field_id',$staffPhoneNoDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $staffEmailDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_email')
                ->select('df.id')
                ->first();
            $staffEmails=DB::table('dynamic_field_users as as')
                ->join('dynamic_field_user_datas as si','as.id','si.user_id')
                ->where('dynamic_field_id',$staffEmailDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $staffPhotoDFid=DB::table('dynamic_groups as dg')
                ->join('dynamic_fields as df','dg.id','df.dynamic_group_id')
                ->where('dg.group_type_id',$groupTypeID->id)
                ->where('df.field_id','staff_photo')
                ->select('df.id')
                ->first();
            $staffPhotos=DB::table('dynamic_field_users as ads')
                ->join('dynamic_field_user_datas as si','ads.id','si.user_id')
                ->where('dynamic_field_id',$staffPhotoDFid->id)
                ->select('si.user_id','si.value')
                ->get();
            $details  =  [];
            foreach ($applications as $abi=>$single){
                $single_user  =  [];
                $single_user['id']          =  $single->id;
                $single_user['id_no']       =  $single->user_identification_no;
                $single_user['first_name']  =  null;
                $single_user['last_name']   =  null;
                $single_user['phone']       =  null;
                $single_user['email']       =  null;
                $single_user['photo']       =  null;
                foreach ($staffFirstName as $tal=>$first){
                    if ($single->id==$first->user_id){
                        $single_user['first_name']  =  $first->value;
                    }
                }
                foreach ($staffLastName as $tal=>$last){
                    if ($single->id==$last->user_id){
                        $single_user['last_name']  =  $last->value;
                    }
                }
                foreach ($staffPhoneNumbers as $tal=>$phone){
                    if ($single->id==$phone->user_id){
                        $single_user['phone']  =  $phone->value;
                    }
                }
                foreach ($staffEmails as $tal=>$email){
                    if ($single->id==$email->user_id){
                        $single_user['email']  =  $email->value;
                    }
                }
                foreach ($staffPhotos as $tal=>$photo){
                    if ($single->id==$photo->user_id){
                        $single_user['photo']  =  $photo->value;
                    }
                }
                $details[]  =  $single_user;
            }
            return $details;
        }

    }

    //get complain details
    public function complainDetails($tid,$com,$id=null)
    {
        $complainCategory = ComplainCategory::where('status',1)->get();


        $complain = DB::table('complains')
            ->join('complain_categories','complain_categories.id','=','complains.complain_category_id')
            //->join('logins','logins.id','=','complains.complain_by_type_id')
            ->where(['complains.status'=>1,'complains.id'=>$tid])
            ->select('complains.*','complain_categories.complain_category')
            ->first();
//       dd($complain);

        $complainReference = Complain::where(['id'=>$complain->complain_reference_id])->pluck('unique_id')->first();

        if ($id !== null){
            $id   = Hashids::decode($id)[0];
            $dept = Department::findOrFail($id);
            $allClass = Clas::where('departmentid',$id)->orderBy('name', 'asc')->get();

         /*   return view('complain.complain_details',[
                'allClass' => $allClass,
                'deptt'    => $dept,
                'complainCategory' => $complainCategory,
                'complain' => $complain,
                'complainReference' => $complainReference
            ]); */
            return view('complain.complain_details_new',[
                'allClass' => $allClass,
                'deptt'    => $dept,
                'complainCategory' => $complainCategory,
                'complain' => $complain,
                'complainReference' => $complainReference,
                'com'   =>  $com
            ]);
        }
        else{
            $allClass = Clas::where('status','=','active')->orderBy('name', 'asc')->get();
            $allCourse = AcademicCourse::where('status','active')->orderBy('name','ASC')->get();

         /*   return view('complain.complain_details',[
                'allClasses' => $allClass,
                'allCourses' => $allCourse,
                'complainCategory' => $complainCategory,
                'complain' => $complain,
                'complainReference' => $complainReference
            ]); */
            return view('complain.complain_details_new',[
                'allClasses' => $allClass,
                'allCourses' => $allCourse,
                'complainCategory' => $complainCategory,
                'complain' => $complain,
                'complainReference' => $complainReference,
                'com'   =>  $com
            ]);
        }

//        $data = ['complain'=> $complain];
//
//        return view('complain.complain_details',$data);
    }

    //assign complain
    public function assignComplain(Request $request,$com)
    {
//        dd($request->all());
        if(Complain::where(['id' => $request->cid,'status' => 1])->exists())
        {
            if ($request->user_type=="teachers"){
                $type   =   "teacher";
            }
            elseif ($request->user_type=="staffs"){
                $type   =   "staff";
            }
            else{
                return redirect()->back()->with('error',"Invalid UserType");
            }
            $assign = Complain::where(['id' => $request->cid, 'status' => 1])->first();
            $assign->assign_user_type = $type;
            $assign->assign_user_type_id = $request->user;
            $assign->update();

            Alert::success('Success', 'Complain assigned successfully')->autoclose(10000);
            return redirect()->route('complain-details',[$request->cid,
                'com' => $com
                ]);

        }
    }

    //complain visible
    public function complainVisible(Request $request)
    {
        if(Complain::where(['id'=> $request->complainId,'status'=>1])->exists())
        {
            $visible = Complain::where(['id'=> $request->complainId,'status'=>1])->first();

            if($visible->visible == 0)
            {
                $visible->visible = 1;
                if($visible->update())
                {
                    return response([
                       'status' => 'success',
                       'op' => 'All Concerned'
                    ]);
                }
                else
                {
                    return response([
                        'status' => 'fail',
                    ]);
                }
            }
            elseif ($visible->visible == 1)
            {
                $visible->visible = 0;
                if($visible->update())
                {
                    return response([
                        'status' => 'success',
                        'op' => 'No'
                    ]);
                }
                else
                {
                    return response([
                        'status' => 'fail',
                    ]);
                }
            }
            else
            {
                return response([
                    'status' => 'error',
                ]);
            }
        }
    }

    //update complain status
    public function updateComplainStatus(Request $request)
    {
//        dd($request->all());
        if(Complain::where(['id'=> $request->cid,'status'=>1])->exists())
        {
            $stat = Complain::where(['id'=> $request->cid,'status'=>1])->first();
            $stat->complain_status = $request->status;
            $stat->update();

            Alert::success('Success', 'Complain status updated successfully')->autoclose(10000);
            return redirect()->route('complain-details',$request->cid);
        }
    }

    //give feedback
    public function complainFeedback(Request $request)
    {
//        dd($request->all());
        if(Complain::where(['id'=>$request->cid,'status'=>1,'complain_status'=>1])->exists())
        {
            $feedback = Complain::where(['id'=> $request->cid,'status'=>1,'complain_status' => 1])->first();
            $feedback->feedback = $request->feedback;
            $feedback->update();
            Alert::success('Success', 'Feedback Saved')->autoclose(10000);
            return redirect()->route('complain-details',$request->cid);
        }
    }

    //complain against a complain post
    public function complainAgainstComplain(Request $request)
    {

        do
        {
            $category = ComplainCategory::where('id',$request->complainCat)->first();
            $random = mt_rand(100,999);
            $words = explode(" ", $category->complain_category);
            $acronym = "";

            foreach ($words as $w) {
                $acronym .= $w[0];
            }
            $unique_id = $acronym.'/'.Carbon::today()->format('dmY').'/'.$random;

        }while(Complain::where('unique_id',$unique_id)->exists());

//        dd($request->all());
        $addComplain = new Complain();
        $addComplain->unique_id = $unique_id;
        $addComplain->user_type = $request->complainUser;
        $addComplain->user_type_id = $request->user;
        $addComplain->title = $request->title;
        $addComplain->description = $request->description;
        if($request->file == "")
        {

        }
        else
        {
            //extension
            $filenameWithExt = $request->file('file')->getClientOriginalName();
            //get file name
            $filename = pathinfo($filenameWithExt, PATHINFO_FILENAME);
            //get file extension
            $extension = $request->file('file')->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore = $filename . '_' . time() . '.' . $extension;
            //upload image to public/Images folder
            $path = $request->file('file')->storeAs('public/complain', $fileNameToStore);

            //image name
            $addComplain->attachment = $fileNameToStore;
        }

        $addComplain->complain_by_type = Auth::user()->user_type;
        $addComplain->complain_by_type_id = Auth::user()->id;
        $addComplain->complain_status = 0;
        $addComplain->status = 1;
        $addComplain->visible = 0;
        $addComplain->complain_category_id = $request->complainCat;
        $addComplain->complain_reference_id = $request->cid;

        $addComplain->save();

        Alert::success('Success', 'Complain Saved')->autoclose(10000);
        return redirect()->route('complain-details',$request->cid);
    }

    //give assessment
    public function complainAssessment(Request $request,$com)
    {
        if(Complain::where(['id'=>$request->cid,'status'=>1,'complain_status'=>0])->exists())
        {
            $feedback = Complain::where(['id'=> $request->cid,'status'=>1,'complain_status' => 0])->first();
            $feedback->assesment = $request->assessment;
            $feedback->update();

            Alert::success('Success', 'Assessment Saved')->autoclose(10000);
            return redirect()->route('complain-details',[$request->cid,
                'com' => $com
                ]);
        }
    }

    public function paginate($items, $perPage = 10, $page = null, $options = [])
    {
        $page = $page ?: (Paginator::resolveCurrentPage() ?: 1);
        $items = $items instanceof Collection ? $items : Collection::make($items);
        return new LengthAwarePaginator($items->forPage($page, $perPage), $items->count(), $perPage, $page, [
            'path' => Paginator::resolveCurrentPath()
        ]);
    }

    public function myComplains(){
        $complainCategory = ComplainCategory::where('status',1)->get();
        $my_complain = Complain::join('complain_categories', 'complain_categories.id', '=', 'complains.complain_category_id')
            ->where([
                'complains.complain_by_type' => Auth::user()->user_type,
                'complains.complain_by_type_id' => Auth::user()->user_id
            ])
            ->select('complains.*', 'complain_categories.complain_category')
            ->get();
        $my_complain  =   $this->paginate(collect($my_complain));
      // dd($my_complain);
        return view('complain.my_complains',[
            'my_complain' => $my_complain,
            'complainCategory' => $complainCategory
        ]);
    }

    public function assignComplains(){
        $assign_complain = Complain::join('complain_categories', 'complain_categories.id', '=', 'complains.complain_category_id')
            ->where([
                'complains.assign_user_type' => Auth::user()->user_type,
                'complains.assign_user_type_id' => Auth::user()->user_id
            ])
            ->select('complains.*', 'complain_categories.complain_category')
            ->get();
        $assign_complain  =   $this->paginate(collect($assign_complain));

        //   dd($assign_complain);
        return view('complain.assign_complains',[
            'assign_complain' => $assign_complain,
        ]);
    }

    public function complainManager(){
        $complain_manager = Complain::join('complain_category_heads as cat','complains.complain_category_id','=','cat.category_id')            ->join('complain_categories', 'complain_categories.id', '=', 'complains.complain_category_id')
            ->where([
            'cat.user_type' => Auth::user()->user_type,
            'cat.user_type_id' => Auth::user()->user_id
        ])
            ->select('complains.*', 'complain_categories.complain_category')
            ->get();
        $complain_manager  =   $this->paginate(collect($complain_manager));
        //dd($complain_manager);
        return view('complain.complain_manager',[
            'complain_manager' => $complain_manager
        ]);
    }
}
