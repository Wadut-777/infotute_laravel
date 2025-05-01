<?php

namespace App\Http\Controllers\TrainingPlacement;

use App\models\Clas;
use App\models\Department;
use App\models\Students\AdmittedStudent;
use App\models\TrainingPlacement\JobApplicant;
use App\models\TrainingPlacement\JobFeedback;
use App\models\TrainingPlacement\Training;
use App\models\TrainingPlacement\TrainingQuestionFeedback;
use App\models\TrainingPlacement\TrainingQuestionFeedbackOption;
use App\models\TrainingPlacement\JobApplicantInterview;
use App\models\TrainingPlacement\JobInterviewScheduler;
use App\models\TrainingPlacement\JobPost;
use App\models\TrainingPlacement\JobPostApplicable;
use App\models\TrainingPlacement\JobStudentFeedback;
use App\Services\MyHelper;
use Carbon\Carbon;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\DB;

class PlacementController extends Controller
{
    //manage placement
    public function managePlacement()
    {
        $department = Department::where('status','active')->get();
        $standard = Clas::where('status','active')->get();
        $jobPost = JobPost::where('status',1)->paginate(10);
        $applicable = JobPostApplicable::where('status', 1)->get();
        $details    =   [];
        foreach ($applicable as $app)
        {
            if($app->eligible_type == "dept")
            {
                $dept = Department::where(['id' => $app->eligible_type_id,'status' => 'active'])->select('name as deptName')->first();
            }
            elseif($app->eligible_type == "class")
            {

                $dept = DB::table('classes')
                    ->join('departments','departments.id','=','classes.departmentid')
                    ->where(['classes.id' => $app->eligible_type_id])
                    ->select('classes.name as className','departments.name as deptName')
                    ->first();
            }
            elseif ($app->eligible_type == "section")
            {
                $dept = DB::table('sections')
                    ->join('classes','classes.id','=','sections.classid')
                    ->join('departments','departments.id','=','classes.departmentid')
                    ->where(['sections.id' => $app->eligible_type_id])
                    ->select('section.name as sectionName','departments.name as deptName','classes.name as className')
                    ->first();
            }

            $eligible = [];
            $eligible["job_id"] = $app->job_id;
            $eligible["eligible_type"] = $app->eligible_type;
            if($app->eligible_type == "dept")
            {
                $eligible["department"] = $dept->deptName;
            }
            elseif ($app->eligible_type == "class")
            {
                $eligible["department"] = $dept->deptName;
                $eligible["class"] = $dept->className;
            }
            elseif ($app->eligible_type == "section")
            {
                $eligible["department"] = $dept->deptName;
                $eligible["class"] = $dept->className;
                $eligible["section"] = $dept->sectionName;
            }


            $details[] = $eligible;
        }

        $data = [
            'department' => $department,
            'jobPost'    => $jobPost,
            'details'    => $details,
            'standard'   => $standard
        ];

//        return view('TrainingPlacement.Placement.manage-placement',$data);
        return view('TrainingPlacement.Placement.manage-placement_new',$data);
    }


    //job post details ajax
    public function jobDetailAjax(Request $request)
    {
        $department = Department::where('status','active')->get();
        $jobPost = JobPost::where(['status'=>1,'id' => $request->id])->first();
        $applicable = JobPostApplicable::where(['status' => 1,'job_id' => $request->id])->get();
//        dd($applicable);
        $details = [];

        foreach ($applicable as $app)
        {
            if($app->eligible_type == "dept")
            {
                $dept = Department::where(['id' => $app->eligible_type_id,'status' => 'active'])->select('name as deptName')->first();
            }
            elseif ($app->eligible_type == "class")
            {
                $dept = DB::table('classes')
                    ->join('departments','departments.id','=','classes.departmentid')
                    ->where(['classes.id' => $app->eligible_type_id])
                    ->select('classes.name as className','departments.name as deptName')
                    ->first();
            }
            elseif ($app->eligible_type == "section")
            {
                $dept = DB::table('sections')
                    ->join('classes','classes.id','=','sections.classid')
                    ->join('departments','departments.id','=','classes.departmentid')
                    ->where(['sections.id' => $app->eligible_type_id])
                    ->select('section.name as sectionName','departments.name as deptName','classes.name as className')
                    ->first();
            }

            $eligible = [];

            $eligible["job_id"] = $app->job_id;
            $eligible["eligible_type"] = $app->eligible_type;
            if($app->eligible_type == "dept")
            {
                $eligible["department"] = $dept->deptName;
            }
            elseif ($app->eligible_type == "class")
            {
                $eligible["department"] = $dept->deptName;
                $eligible["class"] = $dept->className;
            }
            elseif ($app->eligible_type == "section")
            {
                $eligible["department"] = $dept->deptName;
                $eligible["class"] = $dept->className;
                $eligible["section"] = $dept->sectionName;
            }

            $details[] = $eligible;
        }

        $countD = count($details);

        $data = ['department' => $department, 'jobPost' => $jobPost, 'details' => $details, 'countArr' => $countD];

        return $data;
    }

    //save job post
    public function saveJobPost(Request $request)
    {
        $request->validate([
            'jobTitle'         => 'required|min:3|max:180',
            'salary'           => 'nullable',
            'jobQualification' => 'nullable',
            'jobLocation'      => 'nullable',
            'skills'           => 'nullable',
            'jobDescription'   => 'nullable'
        ]);

        do
        {
            $random = mt_rand(10,99);
            $unique_id = 'JP'.'/'.Carbon::today()->format('dmY').'/'.$random;

        }while(JobPost::where('unique_id',$unique_id)->exists());

        $post = new JobPost();
        $post->job_title     = $request->jobTitle;
        $post->unique_id     = $unique_id;
        $post->description   = $request->jobDescription;
        $post->qualification = $request->jobQualification;
        $post->salary_range  = $request->salary;
        $post->location      = $request->jobLocation;
        $post->key_skills    = $request->skills;
        $post->status        = 1;

        if($post->save())
        {
            toast('Job Post Saved Successfully','success')->autoclose(10000);
            return redirect()->back();
        }
        else
        {
            toast('Something went wrong! Please try again.','error')->autoclose(10000);
            return redirect()->back();
        }

    }

    //edit job post
    public function editJobPost(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'id'               => 'required|exists:job_posts,id',
            'jobTitle'         => 'required|min:3|max:180',
        ]);

        $post = JobPost::where(['id' => $request->id])->first();
        $post->job_title     = $request->jobTitle;
        $post->description   = $request->jobDescription;
        $post->qualification = $request->jobQualification;
        $post->salary_range  = $request->salary;
        $post->location      = $request->jobLocation;
        $post->key_skills    = $request->skills;

        if($post->update())
        {
            toast('Job Post Edited Successfully','success')->autoclose(10000);
            return redirect()->back();
        }
        else
        {
            toast('Something went wrong! Please try again.','error')->autoclose(10000);
            return redirect()->back();
        }
    }

    //save job applicable for
    public function jobPostApplicable(Request $request)
    {
        $request->validate([
            'jobId' => 'required|exists:job_posts,id',
            'eligibleType' => 'required|in:dept,class,section'
        ]);

        if($request->eligibleType == "dept")
        {
            $request->validate([
                'dept' => 'required|exists:departments,id',
            ]);
        }
        elseif ($request->eligibleType == "class")
        {
            $request->validate([
                'cls' => 'required|exists:classes,id',
            ]);
        }
        elseif ($request->eligibleType == "section")
        {
            $request->validate([
                'section' => 'required|exists:sections,id',
            ]);
        }

        $applicable = new JobPostApplicable();
        $applicable->job_id = $request->jobId;
        $applicable->eligible_type = $request->eligibleType;
        if($request->eligibleType == "dept")
        {
            $applicable->eligible_type_id = $request->dept;
        }
        elseif ($request->eligibleType == "class")
        {
            $applicable->eligible_type_id = $request->cls;
        }
        elseif ($request->eligibleType == "section")
        {
            $applicable->eligible_type_id = $request->section;
        }

        $applicable->status = 1;

        if($applicable->save())
        {
            toast('Job Post Applicable for saved','success')->autoclose(10000);
            return redirect()->back();
        }
        else
        {
            toast('Something went wrong! please try again','error')->autoclose(10000);
            return redirect()->back();
        }

    }

    //delete job post
    public function deleteJobPost(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'jobId' => 'required|exists:job_posts,id'
        ]);

        $deletePost = JobPost::where(['id' => $request->jobId,'status' => 1])->first();
        if($deletePost->delete())
        {
            return  response([
                'status' => 'deleted',
            ]);
        }
        else
        {
            return  response([
                'status' => 'failed',
            ]);
        }

//        return redirect()->back()->with('success','Job Post Deleted Successfully');
    }


    //student---------------


    //job list page
    public function jobPostPage()
    {
        $jobPost = JobPost::where('status',1)->paginate(10);
        $applicable = JobPostApplicable::where('status', 1)->get();
        $jobStatus = JobApplicant::where(['status' => 1, 'student_id' => 22])->get();
        // $interviewStatus =
        $details    =   [];
        foreach ($applicable as $app)
        {
            if($app->eligible_type == "dept")
            {
                $dept = Department::where(['id' => $app->eligible_type_id,'status' => 'active'])->select('name as deptName')->first();
            }
            elseif ($app->eligible_type == "class")
            {
                $dept = DB::table('classes')
                    ->join('departments','departments.id','=','classes.departmentid')
                    ->where(['classes.id' => $app->eligible_type_id])
                    ->select('classes.name as className','departments.name as deptName')
                    ->first();
            }
            elseif ($app->eligible_type == "section")
            {
                $dept = DB::table('sections')
                    ->join('classes','classes.id','=','sections.classid')
                    ->join('departments','departments.id','=','classes.departmentid')
                    ->where(['sections.id' => $app->eligible_type_id])
                    ->select('section.name as sectionName','departments.name as deptName','classes.name as className')
                    ->first();
            }

            $eligible = [];
            $eligible["job_id"] = $app->job_id;
            $eligible["eligible_type"] = $app->eligible_type;
            if($app->eligible_type == "dept")
            {
                $eligible["department"] = $dept->deptName;
            }
            elseif ($app->eligible_type == "class")
            {
                $eligible["department"] = $dept->deptName;
                $eligible["class"] = $dept->className;
            }
            elseif ($app->eligible_type == "section")
            {
                $eligible["department"] = $dept->deptName;
                $eligible["class"] = $dept->className;
                $eligible["section"] = $dept->sectionName;
            }


            $details[] = $eligible;
        }

        $data = ['jobPost' => $jobPost, 'details' => $details, 'jobStatus' => $jobStatus];

       /* return view('TrainingPlacement.Placement.job_post',$data);*/
        return view('TrainingPlacement.Placement.job_post_new',$data);
    }


    //apply for job
    public function applyForJob(Request $request)
    {

        $request->validate([
            'jobId' => 'required|exists:job_posts,id',
        ]);

        $student = AdmittedStudent::where('status','active')->pluck('id')->first();

        if(!JobApplicant::where(['student_id' => $student, 'job_id' => $request->jobId,'status' => 1])->exists())
        {
            $applicant = new JobApplicant();
            $applicant->student_id = $student;  //fixed
            $applicant->job_id = $request->jobId;

            //extension
            $filenameWithExt=$request->file('resume')->getClientOriginalName();
            //get file name
            $filename=pathinfo($filenameWithExt,PATHINFO_FILENAME);
            //get file extension
            $extension=$request->file('resume')->getClientOriginalExtension();
            //file name with date, to be stored in database
            $fileNameToStore=$filename.'_'.time().'.'.$extension;
            //upload image to public/Images folder
            $path=$request->file('resume')->storeAs('public/students/resume',$fileNameToStore);

            //image name
            $applicant->file=$fileNameToStore;
            $applicant->job_status = "applied";
            $applicant->status = 1;

            if($applicant->save())
            {
                toast('You have successfully applied for this job','success')->autoclose(10000);
                return redirect()->back();
            }
            else
            {
                toast('Something went wrong! Please try again','error')->autoclose(10000);
                return redirect()->back();
            }
        }
        else
        {
            toast('You have already applied for this job','error')->autoclose(10000);
            return redirect()->back();
        }

    }

    //job applicants
    public function getAllJobApplicants($id)
    {
        $jobApplicant = JobApplicant::where(['job_id' => $id,'status' => 1])->get();

        $data = ['jobApplicant' => $jobApplicant];
        /*return view('TrainingPlacement.Placement.job_applicants',$data);*/
        return view('TrainingPlacement.Placement.job_applicants_new',$data);
    }

    //get student details ajax
    public function getStudentDetailsAjax(Request $request)
    {
        $student = JobApplicant::where(['id' =>$request->id])->first();
        return MyHelper::singleUserDetail($student->student_id,"student");
    }

    //accept/reject applicant application
    public function acceptRejectJobApplication(Request $request)
    {
        //dd($request->all());
        $application = JobApplicant::where(['id' => $request->apply_id])->first();
//        dd($application);
        $application->job_status = $request->status;

        if($application->update())
        {
            if($request->status == "accepted")
            {
                return response([
                    'status' => 'success',
                    'job_stat' => $request->status,
                    'msg' => 'Application accepted'
                ]);
            }
            else
            {
                return response([
                    'status' => 'success',
                    'job_stat' => $request->status,
                    'msg' => 'Application rejected'
                ]);
            }
        }
        else
        {
            return response([
                'status' => 'fail',
                'msg' => 'action failed'
            ]);
        }

    }



    //interview

    //schedule interview
    public function interviewScheduler(Request $request)
    {
        //  dd($request->all());
        $request->validate([
            'jobId' => 'required|exists:job_posts,id',
            'inttitle' => 'required'
        ]);

        $len = sizeof($request->inttitle);

        for ($i = 0; $i < $len; $i++)
        {
            $interview = new JobInterviewScheduler();
            $interview->job_id = $request->jobId;

            foreach ($request->inttitle as $key => $title)
            {
                if($key == $i)
                {
                    $interview->title = $title;
                }
            }
            foreach ($request->intDate as $key => $dte)
            {
                if($key == $i)
                {
                    $interview->date = $dte;
                }

            }
            foreach ($request->intTime as $key => $tme)
            {
                if($key == $i)
                {
                    $interview->time = Carbon::parse($tme)->format('h:i a');
                }

            }
            foreach ($request->intLocation as $key => $loc)
            {
                if($key == $i)
                {
                    $interview->venue = $loc;
                }

            }
            foreach ($request->des as $key => $desc)
            {
                if($key == $i)
                {
                    $interview->description = $desc;
                }

            }

            $interview->status = 1;

            $interview->save();
        }

        toast('Interview Scheduled','success')->autoclose(10000);
        return redirect()->back();
    }


    //get interview schedule detail
    public function interviewScheduleDetail(Request $request)
    {
        $jobTitle = JobPost::where(['id' => $request->id])->pluck('job_title')->first();
        $interview = JobInterviewScheduler::where(['job_id' => $request->id,'status' => 1])->get();

        $data = ['jobTitle' => $jobTitle, 'interview' => $interview];

        return $data;
    }

    //get interview schedule + round progress student panel
    public function interviewProgress(Request $request)
    {
        $jobTitle = JobPost::where(['id' => $request->id])->pluck('job_title')->first();
        $interview = JobInterviewScheduler::where(['job_id' => $request->id,'status' => 1])->get();

        $round = DB::table('job_applicant_interviews')
            ->join('job_interview_schedulers','job_interview_schedulers.id','=','job_applicant_interviews.interview_id')
            ->where(['job_interview_schedulers.job_id' => $request->id, 'job_applicant_interviews.student_id' => 23])
            ->select('job_applicant_interviews.*')
            ->get();


        $data = ['jobTitle' => $jobTitle, 'interview' => $interview, 'round' => $round];

        return $data;
    }


    //accept interview invitation student
    public function inviteStudentInterview(Request $request)
    {
        //  dd($request->all());
        $interview = JobApplicant::where(['id' => $request->appId,'job_status' => "accepted",'status' => 1])->first();
        $interview->interview_status = "accepted";

        if($interview->update())
        {
            toast('Interview Invitation Accepted','success')->autoclose(10000);
            return redirect()->back();
        }
        else
        {
            toast('Something went wrong! Please try again','error')->autoclose(10000);
            return redirect()->back();
        }
    }


    //applicant interview round status page
    public function applicantInterviewPage($id)
    {
        // $applicant = JobApplicant::where(['id' => $id])->first();
        $applicant = DB::table('job_applicants')
            ->join('job_posts','job_posts.id','=','job_applicants.job_id')
            ->where(['job_applicants.id' => $id])
            ->select('job_applicants.*','job_posts.job_title')
            ->first();
        // dd($applicant);

        $interview = JobInterviewScheduler::where(['job_id' => $applicant->job_id])->get();

        $studentInterview = DB::table('job_applicant_interviews')
            ->join('job_interview_schedulers','job_interview_schedulers.id','=','job_applicant_interviews.interview_id')
            ->where(['job_interview_schedulers.job_id' => $applicant->job_id, 'job_applicant_interviews.student_id' => $applicant->student_id])
            ->select('job_applicant_interviews.*')
            ->get();

        $data = [
            'applicant' => $applicant,
            'interview' => $interview,
            'studentInterview' => $studentInterview
        ];

        return view('TrainingPlacement.Placement.applicant_interview',$data);
    }


    //pass/fail interview round
    public function interviewRoundPass(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'interviewId' => 'required|exists:job_interview_schedulers,id',
            'notes' => 'nullable',
            'interviewStatus' => 'required|in:pass,fail'
        ]);

        if(JobApplicantInterview::where(['interview_id' => $request->interviewId, 'student_id' => $request->studentId])->exists())
        {
            $interview = JobApplicantInterview::where(['interview_id' => $request->interviewId, 'student_id' => $request->studentId])->first();
            $interview->interview_status = $request->interviewStatus;
            $interview->note = $request->notes;

            if($interview->update())
            {
                if($request->interviewStatus == "pass")
                {
                    toast('Interview passed','success')->autoclose(10000);
                    return redirect()->back();
                }
                else
                {
                    toast('Interview failed','success')->autoclose(10000);
                    return redirect()->back();
                }

            }
            else
            {
                toast('something went wrong! Please try again','error')->autoclose(10000);
                return redirect()->back();
            }
        }
        else
        {
            $interview = new JobApplicantInterview();
            $interview->interview_id = $request->interviewId;
            $interview->interview_status = $request->interviewStatus;
            $interview->student_id = $request->studentId;
            $interview->status = 1;
            $interview->note = $request->notes;

            if($interview->save())
            {
                if($request->interviewStatus == "pass")
                {
                    toast('Interview passed','success')->autoclose(10000);
                    return redirect()->back();
                }
                else
                {
                    toast('Interview failed','success')->autoclose(10000);
                    return redirect()->back();
                }
            }
            else
            {
                toast('something went wrong! Please try again','error')->autoclose(10000);
                return redirect()->back()->with('fail','something went wrong! Please try again');
            }
        }

    }

    //build job feedback
    public function buildJobFeedback($id)
    {
        $question = TrainingQuestionFeedback::where('status',1)->get();
        $option = TrainingQuestionFeedbackOption::where('status',1)->get();
        $assignedQuestion = JobFeedback::where(['job_id' => $id])->get();

        $data = [
            'question' => $question,
            'option' => $option,
            'jobId' => $id,
            'assignedQuestion' => $assignedQuestion
        ];

        /*return view('TrainingPlacement.Placement.job_feedback',$data);*/
        return view('TrainingPlacement.Placement.job_feedback_new',$data);
    }

    //assign question to job feedback
    public function assignedJobQuestionFeedback(Request $request)
    {
        if(JobPost::where(['id' => $request->job_id, 'status' => 1])->exists())
        {
            if(TrainingQuestionFeedback::where(['id' => $request->ques_id, 'status' => 1])->exists())
            {
                if(!JobFeedback::where(['job_id' => $request->job_id, 'question_id' => $request->ques_id])->exists())
                {
                    $assign = new JobFeedback();
                    $assign->job_id = $request->job_id;
                    $assign->question_id = $request->ques_id;
                    $assign->status = 1;

                    if($assign->save())
                    {
                        return response([
                            'status' => 'success',
                            'msg' => 'question assigned',
                            'id' => $assign->id
                        ]);
                    }
                    else
                    {
                        return response([
                            'status' => 'fail',
                            'msg' => 'could not assign question'
                        ]);
                    }
                }
                else
                {
                    return response([
                        'status' => 'fail',
                        'msg' => 'already assigned question to job post'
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
                'msg' => 'job post not found'
            ]);
        }

    }


    //delete assigned question
    public function deleteAssignedQuestion(Request $request)
    {
        if(JobFeedback::where(['id' => $request->ques_id,'status' => 1])->exists())
        {
            $question = JobFeedback::where(['id' => $request->ques_id,'status' => 1])->first();
            $question->delete();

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


    //preview feedback form
    public function previewFeedbackForm($id)
    {
        $questions = DB::table('job_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','job_feedbacks.question_id')
            ->where(['job_feedbacks.job_id' => $id,'job_feedbacks.status' => 1])
            ->select('training_question_feedbacks.*')
            ->get();

        $options = DB::table('job_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','job_feedbacks.question_id')
            ->join('training_question_feedback_options','training_question_feedback_options.question_id','=','training_question_feedbacks.id')
            ->where(['job_feedbacks.job_id' => $id,'job_feedbacks.status' => 1])
            ->select('training_question_feedback_options.*')
            ->get();

        $job = JobPost::where('id', $id)->pluck('job_title')->first();

        $data = ['questions' => $questions, 'options' => $options, 'job' => $job];

        return view('TrainingPlacement.Placement.feedback_preview',$data);

    }

    //feedback form page
    public function feedbackFormPage($id)
    {
        $questions = DB::table('job_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','job_feedbacks.question_id')
            ->where(['job_feedbacks.job_id' => $id,'job_feedbacks.status' => 1])
            ->select('training_question_feedbacks.*')
            ->get();

        $options = DB::table('job_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','job_feedbacks.question_id')
            ->join('training_question_feedback_options','training_question_feedback_options.question_id','=','training_question_feedbacks.id')
            ->where(['job_feedbacks.job_id' => $id,'job_feedbacks.status' => 1])
            ->select('training_question_feedback_options.*')
            ->get();

        $job = JobPost::where('id', $id)->pluck('job_title')->first();

        $data = ['questions' => $questions, 'options' => $options, 'job' => $job];

        return view('TrainingPlacement.Placement.feedback_form',$data);

    }


    //save student feedback
    public function saveStudentFeedback(Request $request)
    {
        // dd($request->all());

        $option = $request->option;

        foreach($option as $key => $value)
        {
            if(!JobStudentFeedback::where(['student_id' => '24', 'training_question_id' => $value['ques']])->exists())
            {
                $feedback = new JobStudentFeedback();
                $feedback->student_id = 22;   //fixed
                $feedback->option_id = $value['ans'];
                $feedback->question_id = $value['ques'];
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
            if(!JobStudentFeedback::where(['student_id' => '24', 'training_question_id' => $value['ques']])->exists())
            {
                $feedback = new JobStudentFeedback();
                $feedback->student_id = 22;   //fixed
                $feedback->question_id =  $x['ques'];
                $feedback->description = $x['fed'];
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

    //display student feedback
    public function displayStudentFeedback(Request $request)
    {
        //dd($request->all());
        $feedbackObj = DB::table('job_student_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','job_student_feedbacks.question_id')
            ->join('training_question_feedback_options','training_question_feedback_options.id','=','job_student_feedbacks.option_id')
            ->where([
                'job_student_feedbacks.student_id' => $request->id,
                'job_student_feedbacks.status' => 1,
                'training_question_feedbacks.type' => 'objective'
            ])
            ->select(
                'job_student_feedbacks.*',
                'training_question_feedbacks.question',
                'training_question_feedbacks.type',
                'training_question_feedback_options.option',
                'training_question_feedback_options.question_id as opQuesId'
            )
            ->get();

        $feedbackDes = DB::table('job_student_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','job_student_feedbacks.question_id')
            ->where([
                'job_student_feedbacks.student_id' => $request->id,
                'job_student_feedbacks.status' => 1,
                'training_question_feedbacks.type' => 'descriptive'
            ])
            ->select(
                'job_student_feedbacks.*',
                'training_question_feedbacks.question',
                'training_question_feedbacks.type'
            )
            ->get();

        $data = ['feedbackObj' => $feedbackObj,'feedbackDes' => $feedbackDes];

        return $data;
    }


}
