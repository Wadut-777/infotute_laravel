<?php

namespace App\Http\Controllers\Library;

use App\Imports\LibraryMemberOutsidersImport;
use App\Login;
use App\models\DynamicField;
use App\models\Library\BookIssueMaster;
use App\models\Library\BookWishList;
use App\models\Library\LibraryMember;
use App\models\Library\LibraryMemberOutsider;
use App\models\Students\AdmittedStudent;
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
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\MessageBag;
use Maatwebsite\Excel\Facades\Excel;
use Vinkla\Hashids\Facades\Hashids;

class LibraryMemberMgmtController extends Controller
{
    public function __construct(){
//        $this->currentSessionId =   null;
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

        /*if (MyHelper::currentAcademicSessionId()<>null){
            $this->currentSessionId = Session::get('acc_session');
            dd($this->currentSessionId);
        }
        else {
            $this->currentSessionId = MyHelper::currentSessionId();
        }*/
//        dd($this->currentSessionId);
//        dd(session::get('acc_session'));


    }

    public function viewLibraryMemberListANY(Request $request)
    {
        if ($request->memberTypeFilter<>null){
            $type   =   $request->memberTypeFilter;
        }
        else {
            $type = "teachers";
        }
        if ($type=="teachers") {
            /* For listing out */
            $teacherLMList = LibraryMember::where('library_members.lm_type', 'teacher');

        }
        elseif ($type=="students") {
//            dd($request->all());
//            $studentLMList = LibraryMember::where('library_members.lm_type', 'student');
            $studentLMList    =   DB::table('academic_student_sessions as ass')
                                    ->join('admitted_students as ads','ass.id','=','ads.session_id')
                                    ->join('library_members as lm','ads.id','=','lm.lm_ref_id')
                                    ->where([
                                        'ass.session_id'    =>  $this->currentSessionId,
                                        'lm.lm_type'    =>  "student",
                                        'ads.section_id'    =>  $request->section,
                                        'ass.deleted_at'    =>  null,
                                        'ads.deleted_at'    =>  null,
                                        'lm.deleted_at'    =>  null,
                                    ])
                                    ->get();


            $allClasses =   MyHelper::academic('classes',$this->currentSessionId);
            if ($request->exists('clas')) {
                $allSections = MyHelper::academic('sections', $this->currentSessionId, $request->clas);
            }
            else{
                $allSections = [];
            }
            $classId    =   null;
            $sectionId    =   null;
            $data['allClasses'] =  $allClasses;
            $data['allSections'] =  $allSections;
            $data['classId'] =  $request->clas;
            $data['sectionId'] =  $request->section;
        }
        else {

            $outsiderLMList = LibraryMember::join('library_member_outsiders as lmo', function ($join) {
                $join->on('lmo.lmo_id', 'library_members.lm_ref_id')->where('library_members.lm_type', 'library_member_outsiders');
            })
                ->select('lmo.*', 'library_members.*');
        }
//        dd($request->all());
//        dd($studentLMList);

        // add search condition
        if($request->filled('searchTerm'))
        {
            switch ($type)
            {
                case 'teachers':

                    if($request->searchBy == 'member_id')
                    {
                        $teacherLMList = $teacherLMList->where('lm_unique_id','LIKE',"%$request->searchTerm%");
                    }
                    $fieldsToReturn = ['teacher_inserts.teacher_id'];
                    $fieldsToSearch = [];
                    if($request->searchBy == 'member_name')
                    {
                        $fieldsToSearch[] = 'teacher_first_name';
                        $fieldsToSearch[] = 'teacher_last_name';
                    }
                    if($request->searchBy == 'contact_number')
                    {
                        $fieldsToSearch[] = 'teacher_phone';
                    }
                    if($request->searchBy == 'email')
                    {
                        $fieldsToSearch[] = 'teacher_email';
                    }

                    if(!empty($fieldsToSearch))
                    {
                        $teacherSearchedIds = MyHelper::searchDynamicFieldContent('teacher_inserts','dynamic_field_id',$fieldsToSearch,$request->searchTerm,$fieldsToReturn);
                        $teacherLMList->whereIn('lm_ref_id',$teacherSearchedIds->toArray());
                    }
                    break;

                case 'library_member_outsiders':

                    if($request->searchBy == 'member_id')
                    {
                        $outsiderLMList = $outsiderLMList->where('lm_unique_id','LIKE',"%$request->searchTerm%");
                    }
                    if($request->searchBy == 'member_name')
                    {
                        $outsiderLMList = $outsiderLMList->where('lmo_full_name','LIKE',"%$request->searchTerm%");
                    }
                    if($request->searchBy == 'contact_number')
                    {
                        $outsiderLMList = $outsiderLMList->where('lmo_contact_number','LIKE',"%$request->searchTerm%");
                    }
                    if($request->searchBy == 'email')
                    {
                        $outsiderLMList = $outsiderLMList->where('lmo_email','LIKE',"%$request->searchTerm%");
                    }
                    break;

                case 'students':

                    if($request->searchBy == 'member_id')
                    {
                        $studentLMList = $studentLMList->where('lm_unique_id','LIKE',"%$request->searchTerm%");
                    }
                    $fieldsToReturn = ['student_inserts.student_id'];
                    $fieldsToSearch = [];
                    if($request->searchBy == 'member_name')
                    {
                        $fieldsToSearch[] = 'student_first_name';
                        $fieldsToSearch[] = 'student_last_name';
                    }
                    if($request->searchBy == 'contact_number')
                    {
                        $fieldsToSearch[] = 'student_phone';
                    }
                    if($request->searchBy == 'email')
                    {
                        $fieldsToSearch[] = 'student_email';
                    }

                    if(!empty($fieldsToSearch))
                    {
                        $teacherSearchedIds = MyHelper::searchDynamicFieldContent('student_inserts','dynamic_field_id',$fieldsToSearch,$request->searchTerm,$fieldsToReturn);

//                    dd($teacherSearchedIds->toArray());
                        $studentLMList->whereIn('lm_ref_id',$teacherSearchedIds->toArray());
                    }
                    break;
                case 'staffs':

//                default:
            }

        }

        if ($type=="teachers") {
            $teacherIDObject = $teacherLMList->pluck('lm_ref_id');
            //dd($teacherIDObject);
            $teacherLMList = MyHelper::attachTeacherInfoToCollection('lm_ref_id', $teacherIDObject, $teacherLMList)->paginate(10);
            $teacherToExclude = [];
            foreach ($teacherLMList as $key=>$tLM)
            {
                $teachers = MyHelper::singleUserDetail($tLM->lm_ref_id, $tLM->lm_type);
                $teacherToExclude[] = $tLM->lm_ref_id;
                $teacherLMList[$key]->first_name = $teachers['first_name'];
                $teacherLMList[$key]->last_name = $teachers['last_name'];
                $teacherLMList[$key]->phone = $teachers['phone'];
                $teacherLMList[$key]->email = $teachers['email'];
                $teacherLMList[$key]->photo = $teachers['photo_thumbnail'];
            }
            $teacherList   =    MyHelper::allUsers('teachers');
           // dd($teacherLMList);
        }
        elseif ($type=="students") {
            $studentIDObject = $studentLMList->pluck('lm_ref_id');
            $studentLMList = MyHelper::attachStudentInfoToCollection('lm_ref_id', $studentIDObject, $studentLMList);
//            dd($studentLMList);
            $studentToExclude = [];
            foreach ($studentLMList as $sLM)
            {
                $studentToExclude[] = $sLM->lm_ref_id;
            }
            if ($request->exists('section')) {
                $studentList = MyHelper::allUsers('students_min', $this->currentSessionId, null, $request->section);
            }
            else{
                $studentList    =   [];
            }
//            dd($studentList['details'][0]);

        }
        else{
            $outsiderLMList = $outsiderLMList->paginate(10);
            $outsiderToExclude = [];
            foreach ($outsiderLMList as $oLM)
            {
                $outsiderToExclude[] = $oLM->lm_ref_id;
            }
        }
        /* End for listing out*/

        /* For select box */



        /*$teacherList = Teacher::join('teacher_inserts as ti','ti.teacher_id','teachers.id')
            ->whereNotIn('ti.teacher_id',$teacherToExclude)
            ->select('teachers.id','teachers.teacher_ID')
            ->groupBy('teachers.id');

        $teacherList = MyHelper::attachTeacherInfoToCollection('id',$teacherList->pluck('id'),$teacherList->get());
        */

//        dd($teacherList);
        /*$studentList = AdmittedStudent::join('student_inserts as si','si.student_id','admitted_students.id')
            ->join('sections as s','s.id','admitted_students.section_id')
            ->join('classes as c','c.id','s.classid')
            ->whereNotIn('admitted_students.id',$studentIDObject)
            //->whereNotIn('admitted_students.id',$teacherIDObject)
            ->select('admitted_students.id as lm_ref_id','c.name as class_name','s.name as section_name')
            ->groupBy('admitted_students.id');
//        dd($studentList->get());
        $studentList = MyHelper::attachStudentInfoToCollection('id',$studentList->pluck('lm_ref_id'),$studentList->get());*/

//        dd($studentList['details']);
        /* End for select box */

        switch ($type)
        {
            case 'teachers':
                $data['teacherLMList'] = MyHelper::hashDBIds(['id'],$teacherLMList);
                $data['selectedMemberType'] = 'teachers';
                break;
            case 'library_member_outsiders':
                $data['outsiderLMList'] = MyHelper::hashDBIds(['lmo_id'],$outsiderLMList);
                $data['selectedMemberType'] = 'library_member_outsiders';
                break;
            case 'students':
                $data['selectedMemberType'] = 'students';
                $data['studentLMList'] = MyHelper::hashDBIdsNew(['id'],$studentLMList);
                break;

        }

//        $data['studentList'] = MyHelper::hashDBIds(['id'],$studentList);
//        $data['teacherList'] = MyHelper::hashDBIds(['id'],$teacherList);

        if ($type=="teachers"){
            $data['teacherList'] = $teacherList;
        }
        elseif ($type=="students"){
            if ($request->exists('section')) {
                $data['studentList'] = $studentList['details'];
            }
            else{
                $data['studentList'] = [];
            }
        }
        else{

        }
        $data['type']   =   $type;
      //  return view('library.members.index',$data);
        return view('library.members.index_new',$data);
    }

    public function registerLibraryMemberPOST(Request $request)
    {
//        dd($request->all());
        $request['memberName'] = MyHelper::decodePrefixedHashIdsArray($request->memberName);
//        dd( $request['memberName']);

        $request->validate([
            'memberName.*'         => 'required_without_all:bulkImportMembers,fullName,contactNumber,emailId,address',
            'fullName'             => 'required_without_all:memberName,bulkImportMembers',
            'contactNumber'        => 'required_without_all:memberName,bulkImportMembers',
            'emailId'              => 'required_without_all:memberName,bulkImportMembers',
            'address'              => 'required_without_all:memberName,bulkImportMembers',
            'outsiderPhoto'        => 'file|nullable|mimes:jpeg,png,jpg',
            'bulkImportMembers'    => 'required_without_all:memberName,fullName,contactNumber,emailId,address',
            'membershipExpiryDate' => 'required_without:bulkImportMembers|date|nullable',
            'membershipStatus'     => 'required_without:bulkImportMembers',
        ]);
        if ($request->exists('checkSingle')){
            $login_detail   =   Login::where('unique_id',$request->unique_id)->first();
//            dd($request->all(),$login_detail);
            if ($login_detail) {
                if (!LibraryMember::where([
                    'lm_type'   =>  $login_detail->user_type,
                    'lm_ref_id' =>  $login_detail->user_id
                ])->exists()) {
                    $lMDataToInsert[] = [
                        'lm_type' => $login_detail->user_type,
                        'lm_ref_id' => $login_detail->user_id,
                        'lm_unique_id' => $request->unique_id,
                        'lm_activation_date' => Carbon::now(),
                        'lm_expiry_date' => Carbon::parse($request->membershipExpiryDate)->format('Y-m-d'),
                        'lm_status' => $request->membershipStatus,
                        'created_at' => Carbon::now(),
                        'updated_at' => Carbon::now()
                    ];
                    if (LibraryMember::insert($lMDataToInsert)) {
                        return Redirect::back()->with('success', 'Registration Successful');
                    } else {
                        return Redirect::back()->with('error', 'Library Member registration failed!!! Please try again.');
                    }
                }
                else{
                    return Redirect::back()->with('error', 'User is already a member.');
                }
            }
            else{
                return Redirect::back()->with('error', 'Invalid Unique Id.');
            }
        }

        $lmMaxId = LibraryMember::max('lm_id');
        if(!empty($request['memberName']))
        {
            //{ insert into library_members} // check if already a library member
            $lMDataToInsert = [];
            foreach($request['memberName'] as $member)
            {
                $memberId = explode('_',$member)[1];  //lm_ref_id
//                dd($memberId);

                if(LibraryMember::where('lm_ref_id',$memberId)->exists())  // register only if not a library member
                {
                    /*toast('Already a Library Member.','error')->autoclose(10000);
                    return Redirect::back();*/
                }
                else
                {
                    $slNo = MyHelper::getDynamicId('library_member');
                    //$slNo = sprintf("%05d", ++$lmMaxId);
                    $memberType = explode('_',$member)[0];
                    switch ($memberType)
                    {
                        case 'teacher':
                            $memberType = 'teacher';
                            //$memberType = 'teachers';
                            $lmUniqueId = $lmUniqueId = MyHelper::retrieveUniqueId($memberType,$memberId);;
                            //$lmUniqueId = $slNo;
                            //$lmUniqueId = "LM-".Carbon::now()->format('Y')."/$slNo";
                            break;
                        default:
                            $memberType = 'student';
                            //$memberType = 'students';
                            $lmUniqueId = MyHelper::retrieveUniqueId($memberType,$memberId);
                            //$lmUniqueId = $slNo;
                            //$lmUniqueId = "LM-".Carbon::now()->format('Y')."/$slNo";
                            break;
                    }
                    $lMDataToInsert[] = [
                        'lm_type'            => $memberType,
                        'lm_ref_id'          => $memberId,
                        'lm_unique_id'       => $lmUniqueId,
                        'lm_activation_date' => Carbon::now(),
                        'lm_expiry_date'     => Carbon::parse($request->membershipExpiryDate)->format('Y-m-d'),
                        'lm_status'          => $request->membershipStatus,
                        'created_at'         => Carbon::now(),
                        'updated_at'         => Carbon::now()
                    ];
                }
            }

            if(LibraryMember::insert($lMDataToInsert))
            {
                // TODO :: send notification // email, sms, Dashboard
//                toast('Library Member registration successful.','success')->autoclose(10000);
                return Redirect::back()->with('success','Registration Successful');
            }
            else
            {
                //toast('Library Member registration failed!!! Please try again.','error')->autoclose(10000);
                return Redirect::back()->with('error','Library Member registration failed!!! Please try again.');
            }

        }
        elseif($request->hasFile('bulkImportMembers'))
        {
            if(!in_array($request->bulkImportMembers->getClientOriginalExtension(),['xlsx','xls','ods']))
            {
                return Redirect::back()->withErrors(['bulkImportMembers' => 'Invalid file for bulk import members. Please upload xlsx, xls or ods file only.']);
            }

            try
            {
//            // TODO :: Bulk import
                $libraryMemberImport = new LibraryMemberOutsidersImport();
                Excel::import($libraryMemberImport, $request->bulkImportMembers);
                if($libraryMemberImport->data['status'] === 'success')
                {
//                $generatedOutsidersIdArray = $importProcessed['generatedOutsidersIdArray'];
                    // TODO :: send notification // email, sms, Dashboard //
                    // TODO :: To this array $libraryMemberImport->data['generatedOutsidersIdArray']
                    return Redirect::back()->with(['success' => 'All Library Members are imported and registered successfully.']);
                }
                else
                {
                    toast('Failed to import library members data!!! Please try again.','error')->autoclose(10000);
                    return Redirect::back();
                }
            }
            catch (\Exception $e)
            {
//                dd($e);
                $failures = $e->failures();
                return Redirect::back()->withErrors($failures[0]->toArray());
            }

        }
        else
        {
            //{ insert into library_member_outsiders}
            $outsiderPhoto = '';
            if($request->hasFile('outsiderPhoto'))
            {
                $outsiderPhoto = uniqid().'.'.$request->outsiderPhoto->getClientOriginalExtension();
                if(!$request->file('outsiderPhoto')->storeAs('/public/library/member/outsider',$outsiderPhoto))
                {
                    toast('Failed to upload outsider photo!!! Please try again.','error')->autoclose(10000);
                    return Redirect::back();
                }
            }

            DB::beginTransaction();
            try{
                $outsideLibraryMember = new LibraryMemberOutsider();
                $outsideLibraryMember->lmo_full_name = $request->fullName;
                $outsideLibraryMember->lmo_contact_number = $request->contactNumber;
                $outsideLibraryMember->lmo_email = $request->emailId;
                $outsideLibraryMember->lmo_address = $request->address;
                $outsideLibraryMember->lmo_photo = $outsiderPhoto ? $outsiderPhoto : 'dummy_user.png';
                $outsideLibraryMember->lmo_status = 'active';
                $outsideLibraryMember->save();

                $slNo = sprintf("%05d", ++$lmMaxId);
                $lmUniqueId = "LM-".Carbon::now()->format('Y')."/$slNo";

                $libraryMember = new LibraryMember();
                $libraryMember->lm_type = 'library_member_outsiders';
                $libraryMember->lm_ref_id = $outsideLibraryMember->lmo_id;
                $libraryMember->lm_unique_id = $lmUniqueId;
                $libraryMember->lm_activation_date = Carbon::now();
                $libraryMember->lm_expiry_date = $request->membershipExpiryDate;
                $libraryMember->lm_status = $request->membershipStatus;
                $libraryMember->save();

                // TODO :: create login for library_member_outsiders on successful insert to library_member_outsiders
                // send notification // email, sms, Dashboard
            }catch (\Exception $e){
                dd($e);
                if($request->hasFile('outsiderPhoto') && isset($outsiderPhoto))
                {
                    Storage::delete('/public/library/member/outsider',$outsiderPhoto);
                }
                toast('Library Member registration failed!!! Please try again.','error')->autoclose(10000);
                return Redirect::back();
            }

            DB::commit();
            toast('Library Member registration successful.','success')->autoclose(10000);
            return Redirect::back();
        }

    }

    public function getMemberNameByMemberTypeGET(Request $request)
    {
        dd($request->all());
    }

    public function searchLibraryMemberGET(Request $request)
    {
        //dd('aa');
        $memberIdList = LibraryMember::where('lm_unique_id','LIKE',"%$request->memberId%")->select('lm_unique_id as memberId')->get();

        $data = [
            'memberIdList' => $memberIdList
        ];
        return response()->json($data);
    }

    public function fetchMemberInfoByIdGET(Request $request)
    {
        $request->validate([
            'memberId' => 'required|exists:library_members,lm_unique_id'
        ]);

        $libraryMember = LibraryMember::where('lm_unique_id',$request->memberId)->first();

        $bookWishList = BookWishList::from('book_wish_lists as bwl')
            ->join('books as b','b.book_id','bwl.book_id')
            ->join('publishers as p','p.id','b.publisher_id')
            ->where('bwl.lm_id',$libraryMember->lm_id)
            ->select('b.book_id','bwl.book_copy_id','bwl.created_at as book_requested_on','book_needed_on','b.book_title','p.p_name as publisher_name')
            ->orderBy('book_needed_on', 'ASC')
            ->get();

        $bookIdArray = [];
        foreach ($bookWishList as $book)
        {
            $bookIdArray[] = $book->book_id;
        }

        $bookIdArray = array_unique($bookIdArray);

        $bookIdWiseAuthorCSV = MyHelper::bookIdWiseAuthorsCSV($bookIdArray);
        $data = [
//            'bookWishList'        => MyHelper::hashDBIds(['book_id','book_copy_id'],$bookWishList),
            'bookWishList'        => $bookWishList,
            'bookIdWiseAuthorCSV' => $bookIdWiseAuthorCSV,
            'details'             => MyHelper::getLibraryMemberDetailsById($request->memberId,'unique_id'),
        ];

//        dd($data);


//        return response()->json($data);
//
//        $data = MyHelper::getLibraryMemberDetailsById($request->memberId,'unique_id');

        return response()->json($data);
    }

    //disable library member  // cannot delete if book issued or penalty
    public function deleteLibraryMember(Request $request)
    {
        $request->validate([
            'memId' => 'required|exists:library_members,lm_id'
        ]);

        if(LibraryMember::where('lm_id',$request->memId)->exists())
        {

            if(BookIssueMaster::where(['lm_id'=> $request->memId])->exists())
            {
                $getBookIssue = DB::table('book_issue_masters')
                    ->join('book_issues','book_issues.bim_id','=','book_issue_masters.bim_id')
                    ->where('book_issue_masters.lm_id',$request->memId)
                    ->groupBy('bim_unique_id')
                    ->get();

                foreach($getBookIssue as $issue)
                {
                    if($issue->bi_status == 'issued')
                    {
                        return response([
                            'status' => 'issued'
                        ]);
//                        return redirect()->back()->with('fail','Book Issued to member. Cannot Disable Member');
                    }
                    elseif($issue->bi_penalty !== 0)
                    {
                        if($issue->bi_penalty !== $issue->bi_penalty_paid)
                        {
                            return response([
                                'status' => 'penalty'
                            ]);
//                            return redirect()->back()->with('fail','Penalty pending for member. Cannot Disable Member');
                        }
                    }
                }

                $getMember = LibraryMember::where('lm_id',$request->memId)->first();
                $getMember->lm_status = 'disabled';
                if($getMember->update())
                {
                    return response([
                        'status' => 'disabled'
                    ]);
//                    return redirect()->back()->with('success','Member Disabled Successfully');
                }
                else
                {
                    return response([
                        'status' => 'failed'
                    ]);
//                    return redirect()->back()->with('fail','Something went wrong! Please try again.');
                }

            }
            else
            {
                $getMember = LibraryMember::where(['lm_id' => $request->memId,'lm_status' => 'active'])->first();
                $getMember->lm_status = 'disabled';
                if($getMember->update())
                {
                    return response([
                        'status' => 'disabled'
                    ]);
//                    return redirect()->back()->with('success','Member Disabled Successfully');
                }
                else
                {
                    return response([
                        'status' => 'failed'
                    ]);
//                    return redirect()->back()->with('fail','Something went wrong! Please try again.');
                }
            }
        }
        else
        {
            return response([
                'status' => 'exists'
            ]);
//            return redirect()->back()->with('fail','Member does not exists');
        }


    }

    //enable library member
    public function enableLibraryMember(Request $request)
    {
        $request->validate([
            'memId' => 'required|exists:library_members,lm_id'
        ]);

        if(LibraryMember::where(['lm_id'=>$request->memId,'lm_status' => 'disabled'])->exists())
        {
            $getMember = LibraryMember::where(['lm_id'=>$request->memId,'lm_status' => 'disabled'])->first();
            $getMember->lm_status = 'active';
            if($getMember->update())
            {
                return response([
                    'status' => 'enabled'
                ]);
//                return redirect()->back()->with('success','Member Enabled Successfully');
            }
            else
            {
                return response([
                    'status' => 'failed'
                ]);
//                return redirect()->back()->with('fail','Something went wrong! Please try again.');
            }
        }
    }

    //renew library member
    public function renewLibraryMember(Request $request)
    {
        $request->validate([
            'memId' => 'required|exists:library_members,lm_id'
        ]);

        $renew = LibraryMember::where('lm_id',$request->memId)->first();
        $renew->lm_expiry_date = $request->expDate;
        if($renew->update())
        {
            return redirect()->back()->with('success','MemberShip renewed successfully');
        }
        else
        {
            return redirect()->back()->with('success','Could not renew memberShip! Please try again');
        }

    }

    //book issue history of a member
    public function memberBookIssueHistory(Request $request)
    {
        $issueHistory = DB::table('book_issue_masters')
            ->join('book_issues','book_issues.bim_id','=','book_issue_masters.bim_id')
            ->join('book_copies','book_copies.book_copy_id','=','book_issues.book_copies_id')
            ->join('books','books.book_id','=','book_copies.book_id')
            ->where('book_issue_masters.lm_id',$request->id)
            ->select(
                'book_issues.*',
                'book_issue_masters.bim_unique_id',
                'book_issue_masters.lm_id',
                'books.book_title',
                'book_copies.book_copy_unique_id'
            )
            ->get();


        return response([
            'issueHistory' => $issueHistory,
            'status' => 'success'
        ]);

//        dd($issueHistory);

//        return view('library.members.member_book_issue_history',$data);
    }

    public function deleteMember(Request $request){
        if(BookIssueMaster::where('lm_id')->exists()){
            return response()->json([
                'status'  => 'error',
                'message' => 'Member issued a book',
            ]);
        }
        else{
            LibraryMember::where('lm_id',$request->member_id)->delete();
            return response()->json([
                'status'  => 'success',
                'message' => 'Member deleted successfully',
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

}
