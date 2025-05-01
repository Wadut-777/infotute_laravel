<?php

namespace App\Http\Controllers\TrainingPlacement;

use App\models\Clas;
use App\models\Department;
use App\models\SchoolStructure\SchoolRoom;
use App\models\Section;
use App\models\TrainingPlacement\ExternalTrainer;
use App\models\TrainingPlacement\TrainingQuestionaireFeedback;
use App\models\TrainingPlacement\TrainingQuestionFeedback;
use App\models\TrainingPlacement\TrainingQuestionFeedbackOption;
use App\models\TrainingPlacement\TrainingStudentFeedback;
use App\Services\MyHelper;
use App\models\TrainingPlacement\Training;
use App\models\TrainingPlacement\TrainingEnrolledStudent;
use Carbon\Carbon;
use http\Env\Response;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TrainingController extends Controller
{
    //training page
    public function trainingPage()
    {
        $room = SchoolRoom::where('status','active')->get();

        $training = DB::table('trainings')
            ->join('school_rooms','school_rooms.id','=','trainings.room_no_id')
            ->where('trainings.status',1)
            ->select('trainings.*','school_rooms.room_number')
            ->get();

        $extTrainer = ExternalTrainer::all();

        $department = Department::where('status','active')->get();

        $data = [
            'room'       => $room,
            'training'   => $training,
            'department' => $department,
            'extTrainer' => $extTrainer
        ];
    //    return view('TrainingPlacement.Training.training',$data);
        return view('TrainingPlacement.Training.training_new',$data);
    }

    //get classes ajax
    public function getClasses(Request $request)
    {
        $getClass = Clas::where(['status' => 'active','departmentid' => $request->dept_id])->get();

        return $getClass;
    }

    //get section ajax
    public function getSection(Request $request)
    {
        $getSection = Section::where(['status' => 'active','classid' => $request->cls_id])->get();

        return $getSection;
    }

    //post training
    public function saveTraining(Request $request)
    {
        //dd($request->all());
        $request->validate([
            'trainingName' => 'required|min:3|max:120',
            'startDate'    => 'required',
            'endDate'      => 'required',
//            'trainer'      => 'required',
            'room'         => 'required|exists:school_rooms,id',

        ]);

        do
        {
            $random = mt_rand(10,99);
            $unique_id = 'TR'.'/'.Carbon::today()->format('dmY').'/'.$random;

        }while(Training::where('unique_id',$unique_id)->exists());

        $newTraining = new Training();
        $newTraining->unique_id            = $unique_id;
        $newTraining->training             = $request->trainingName;
        $newTraining->start_date           = Carbon::parse($request->startDate)->format('d-m-Y');
        $newTraining->end_date             = Carbon::parse($request->endDate)->format('d-m-Y');
        $newTraining->eligibility_criteria = $request->eligibleCriteria;
        $newTraining->room_no_id           = $request->room;
        $newTraining->apply_start_date     = Carbon::parse($request->applyFrom)->format('d-m-Y');
        $newTraining->apply_end_date       = Carbon::parse($request->applyTo)->format('d-m-Y');
        $newTraining->description          = $request->description;
        $newTraining->status               = 1;

        if($request->trainerCheck == 0 && $request->newExtTrainer == 0)
        {
            $newTraining->external_trainer = 0;  //no external trainer
            $newTraining->trainer_id = $request->trainer;
        }

        if($request->trainerCheck == 1 && $request->newExtTrainer == 0)
        {
            $newTraining->external_trainer = 1;  // external trainer
            $newTraining->trainer_id = $request->extTrainer;
        }

        if($request->trainerCheck == 1 && $request->newExtTrainer == 1)
        {
            $newTraining->external_trainer  = 1; //external trainer

            $external = new ExternalTrainer();
            $external->trainer_name = $request->trainer_name;
            $external->phone = $request->contact;
            $external->email = $request->email;

            if($external->save())
            {
                $newTraining->trainer_id = $external->id;
            }
        }


        if($newTraining->save())
        {
            toast('Training Saved Successfully','success')->autoclose(10000);
            return redirect()->back();
        }
        else
        {
            toast('Something went wrong! Please try again','error')->autoclose(10000);
            return redirect()->back();
        }
    }

    //edit training
    public function editTraining(Request  $request)
    {
//        dd($request->all());
        $request->validate([
            'trainingName' => 'required|min:3|max:120',
            'startDate'    => 'required',
            'endDate'      => 'required',
            'trainer'      => 'required',
            'room'         => 'required|exists:school_rooms,id',

        ]);

        $newTraining = Training::where(['id' => $request->trainingId,'status' => 1])->first();
        $newTraining->training             = $request->trainingName;
        $newTraining->start_date           = Carbon::parse($request->startDate)->format('d-m-Y');
        $newTraining->end_date             = Carbon::parse($request->endDate)->format('d-m-Y');
//        $newTraining->trainer_id           = $request->trainer;
        $newTraining->eligibility_criteria = $request->eligibleCriteria;
        $newTraining->room_no_id           = $request->room;
        $newTraining->apply_start_date     = Carbon::parse($request->applyFrom)->format('d-m-Y');
        $newTraining->apply_end_date       = Carbon::parse($request->applyTo)->format('d-m-Y');
        $newTraining->description          = $request->description;
        $newTraining->status               = 1;

        if($request->trainerCheck == 0 && $request->newExtTrainer == 0)
        {
            $newTraining->external_trainer = 0;  //no external trainer
            $newTraining->trainer_id = $request->trainer;
        }

        if($request->trainerCheck == 1 && $request->newExtTrainer == 0)
        {
            $newTraining->external_trainer = 1;  // external trainer
            $newTraining->trainer_id = $request->extTrainer;
        }

        if($request->trainerCheck == 1 && $request->newExtTrainer == 1)
        {
            $newTraining->external_trainer  = 1; //external trainer

            $external = new ExternalTrainer();
            $external->trainer_name = $request->trainer_name;
            $external->phone = $request->contact;
            $external->email = $request->email;

            if($external->save())
            {
                $newTraining->trainer_id = $external->id;
            }
        }

        if($newTraining->update())
        {
            toast('Training Edited Successfully','success')->autoclose(10000);
            return redirect()->back();
        }
        else
        {
            toast('Something went wrong! Please try again','error')->autoclose(10000);
            return redirect()->back();
        }
    }

    //delete training
    public function deleteTraining(Request $request)
    {
        $request->validate([
            'trainingId' => 'required|exists:trainings,id'
        ]);

        $deleteTraining = Training::where(['id' => $request->trainingId, 'status' => 1])->first();
        if($deleteTraining->delete())
        {
            return  response([
                'status' => 'deleted'
            ]);
//            return redirect()->back()->with('success','Training Deleted Successfully');
        }
        else
        {
            return  response([
                'status' => 'failed'
            ]);
//            return redirect()->back()->with('fail','Something went wrong. Please try again');
        }

    }

    //get training details ajax
    public function trainingDetailsAjax(Request $request)
    {
        //dd($request->all());
        // $training = Training::where(['id' => $request->id, 'status' => 1])->first();
        $room = SchoolRoom::where('status','active')->get();

        $allTrainer = MyHelper::allUsers('teachers');

        $allExternalTrainer = ExternalTrainer::all();

        $training = DB::table('trainings')
            ->join('school_rooms','school_rooms.id','=','trainings.room_no_id')
            ->where(['trainings.status' => 1,'trainings.id' => $request->id])
            ->select('trainings.*','school_rooms.room_number')
            ->first();

        if($training->external_trainer == 1)
        {
            $trainer = ExternalTrainer::where(['id' => $training->trainer_id])->pluck('trainer_name');
        }
        else
        {
            $trainer = MyHelper::getUserDetail('teachers',$training->trainer_id);
        }


        $department = Department::where('status','active')->get();

        $data = [
            'room'       => $room,
            'training'   => $training,
            'department' => $department,
            'trainer'    => $trainer,
            'allTrainer' => $allTrainer,
            'allExternalTrainer' => $allExternalTrainer
        ];

        return $data;
    }


    //student side

    //list all training
    public function allTraining()
    {
        $room = SchoolRoom::where('status','active')->get();

        $training = DB::table('trainings')
            ->join('school_rooms','school_rooms.id','=','trainings.room_no_id')
            ->where('trainings.status',1)
            ->select('trainings.*','school_rooms.room_number')
            ->paginate(10);

        // $user = Auth::user()->id;

        $enrollStatus = TrainingEnrolledStudent::where(['status' => 1,'student_id' => 24])->get();

        $data = [
            'room'       => $room,
            'training'   => $training,
            'enrollStatus' => $enrollStatus
        ];

//        dd($data);

    //    return view('TrainingPlacement.Training.training_student',$data);
        return view('TrainingPlacement.Training.training_student_new',$data);
    }

    //get training detail
    public function trainingDetailAjax(Request $request)
    {

        $training = DB::table('trainings')
            ->join('school_rooms','school_rooms.id','=','trainings.room_no_id')
            ->where(['trainings.status' => 1,'trainings.id' => $request->id])
            ->select('trainings.*','school_rooms.room_number')
            ->first();

        $trainer = MyHelper::allUsers();

        foreach($trainer as $key => $value)
        {
            if($value['id'] == $training->trainer_id)
            {
                $trainerName = $value['first_name'].' '.$value['last_name'];
            }

        }

        $data = [
            'training'   => $training,
            'trainer' => $trainerName
        ];

        return $data;

    }


    //enroll student
    public function enrollStudentTraining(Request $request)
    {
        $request->validate([
            'trainingId' => 'required|exists:trainings,id'
        ]);

        if(TrainingEnrolledStudent::where(['student_id' => Auth::user()->id,'training_id' => $request->trainingId])->exists())
        {
            return redirect()->back()->with('fail','Already applied for training');
        }
        else
        {
            $enroll = new TrainingEnrolledStudent();
            $enroll->training_id = $request->trainingId;
            $enroll->student_id = Auth::user()->id;
            $enroll->enroll_status = 'applied';
            $enroll->status = 1;

            if($enroll->save())
            {
                toast('Successfully applied for training','success')->autoclose(10000);
                return redirect()->back();
            }
            else
            {
                toast('Something went wrong. Please try again','error')->autoclose(10000);
                return redirect()->back();
            }

        }

    }


    //applicants
    public function allApplicant($id)
    {
        $allApplicant = TrainingEnrolledStudent::where(['training_id' => $id])->paginate(10);

        $feedback = DB::table('training_student_feedbacks')
            ->join('training_questionaire_feedbacks','training_questionaire_feedbacks.question_id','=','training_student_feedbacks.training_question_id')
            ->where(['training_questionaire_feedbacks.training_id' => $id,'training_student_feedbacks.status' => 1])
            ->select('training_student_feedbacks.*','training_questionaire_feedbacks.training_id')
            ->groupBy('training_student_feedbacks.student_id')
            ->get();

        $data = [
            'allApplicant' => $allApplicant,
            'trainingId'   => $id,
            'feedback' => $feedback
        ];

   //     return view('TrainingPlacement.Training.training_applicant',$data);
        return view('TrainingPlacement.Training.training_applicant_new',$data);
    }


    //accept/reject applicant
    public function acceptRejectApplicant(Request $request)
    {
        //dd($request->all());
        $app = TrainingEnrolledStudent::where(['id' => $request->apply_id])->first();
        $app->enroll_status = $request->status;

        if($app->save())
        {

            return response([
                'enrollstatus' => $request->status,
                'status' => 'success'
            ]);

        }
        else
        {
            return response([
                'status' => 'fail'
            ]);
        }

    }


    //accept reject all applicants
    public function acceptRejectAllApplicant(Request $request)
    {
        $applicants = TrainingEnrolledStudent::where(['training_id' => $request->training_id,'enroll_status' => 'applied','status' => 1])->get();

        foreach($applicants as $app)
        {
            $app->enroll_status = $request->status;

            $app->save();
        }

        return response([
            'status' => 'success'
        ]);

    }


    //training questionaire
    public function trainingQuestionaire()
    {
        $question = TrainingQuestionFeedback::where('status',1)->get();
        $option = TrainingQuestionFeedbackOption::where('status',1)->get();

        $data = ['question' => $question, 'option' => $option];

     //   return view('TrainingPlacement.Training.training_questionaire', $data);
        return view('TrainingPlacement.Training.training_questionaire_new', $data);
    }



    public function saveTrainingQuestion(Request $request)
    {
//        dd($request->all());
        $request->validate([
            'type'     => 'required|in:objective,descriptive',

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

        $question = new TrainingQuestionFeedback();
        $question->type = $request->type;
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
                    $option = new TrainingQuestionFeedbackOption();
                    $option->question_id = $question->id;
                    $option->option = $value;
                    $option->status = 1;
                    $option->save();
                }

                return redirect()->back()->with('success','Question saved successfully');
            }
            elseif($request->type == "descriptive")
            {
                return redirect()->back()->with('success','Question saved successfully');
            }
        }
        else
        {
            return redirect()->back()->with('success','Something went wrong. Please try again');
        }


    }


    //delete question
    public function deleteQuestion(Request $request)
    {
        $request->validate([
            'questionId' => 'required|exists:training_question_feedbacks,id'
        ]);

        if(!TrainingQuestionaireFeedback::where(['question_id' => $request->questionId, 'status' => 1])->exists())
        {
            $getQuestion = TrainingQuestionFeedback::where(['id'=> $request->questionId,'status' => 1])->first();
            $getQuestion->delete();

            if($getQuestion->type == "descriptive")
            {
                return response([
                    'status' => 'success'
                ]);

//                return redirect()->back()->with('success','Question deleted successfully');
            }
            elseif ($getQuestion->type == "objective")
            {
                $getOption = TrainingQuestionFeedbackOption::where(['question_id' => $request->questionId,'status' => 1])->get();

                foreach ($getOption as $option)
                {
                    $option->delete();
                }

                return response([
                    'status' => 'success'
                ]);

//                return redirect()->back()->with('success','Question deleted successfully');
            }
        }
        else
        {
            return response([
                'status' => 'fail'
            ]);
//            return redirect()->back()->with('fail','Cannot delete!! Question assigned to training.');
        }


    }


    //build training questionaire
    public function buildTrainingQuestionaire($id)
    {
        $question = TrainingQuestionFeedback::where('status',1)->get();
        $option = TrainingQuestionFeedbackOption::where('status',1)->get();
        $assignedQuestion = TrainingQuestionaireFeedback::where(['training_id' => $id])->get();

        $data = [
            'question' => $question,
            'option' => $option,
            'trainingId' => $id,
            'assignedQuestion' => $assignedQuestion
        ];

     //   return view('TrainingPlacement.Training.training_feedback_questionaire', $data);
        return view('TrainingPlacement.Training.training_feedback_questionaire_new', $data);
    }

    //add question to training feedback
    public function postBuildTrainingQuestionaire(Request $request)
    {
        if(Training::where(['id' => $request->training_id,'status' => 1])->exists())
        {
            if(TrainingQuestionFeedback::where(['id' => $request->ques_id, 'status' => 1])->exists())
            {
                if(!TrainingQuestionaireFeedback::where(['training_id' => $request->training_id,'status' => 1,'question_id' => $request->ques_id])->exists())
                {
                    $trainingQuestion = new TrainingQuestionaireFeedback();
                    $trainingQuestion->training_id = $request->training_id;
                    $trainingQuestion->question_id = $request->ques_id;
                    $trainingQuestion->status = 1;

                    if($trainingQuestion->save())
                    {
                        return response([
                            'status' => 'success',
                            'msg' => 'assigned',
                            'id' => $trainingQuestion->id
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
                        'msg' => 'already assigned question to training'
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
                'msg' => 'no training found'
            ]);
        }

    }

    //delete question from training
    public function deleteFeedbackQuestionTraining(Request $request)
    {
//        dd($request->all());
        if(TrainingQuestionaireFeedback::where(['id' => $request->ques_id,'status' => 1])->exists())
        {
            $trainingQuestion = TrainingQuestionaireFeedback::where(['id' => $request->ques_id,'status' => 1])->first();
            $trainingQuestion->delete();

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


    //preview training questionaire
    public function previewTrainingQuestionaire($id)
    {
        $questions = DB::table('training_questionaire_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','training_questionaire_feedbacks.question_id')
            ->where(['training_questionaire_feedbacks.training_id' => $id,'training_questionaire_feedbacks.status' => 1])
            ->select('training_question_feedbacks.*')
            ->get();

        $training = Training::where('id',$id)->first();

        $options = DB::table('training_questionaire_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','training_questionaire_feedbacks.question_id')
            ->join('training_question_feedback_options','training_question_feedback_options.question_id','=','training_question_feedbacks.id')
            ->where(['training_questionaire_feedbacks.training_id' => $id,'training_questionaire_feedbacks.status' => 1])
            ->select('training_question_feedback_options.*')
            ->get();

        $data = ['questions' => $questions,'training' => $training, 'options' => $options];

    //    return view('TrainingPlacement.Training.training_feedback_form_preview',$data);
        return view('TrainingPlacement.Training.training_feedback_form_preview_new',$data);

    }


    //feedback page for student
    public function studentFeedback($id)
    {
        $questions = DB::table('training_questionaire_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','training_questionaire_feedbacks.question_id')
            ->where(['training_questionaire_feedbacks.training_id' => $id,'training_questionaire_feedbacks.status' => 1])
            ->select('training_question_feedbacks.*')
            ->get();

        $training = Training::where('id',$id)->first();

        $options = DB::table('training_questionaire_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','training_questionaire_feedbacks.question_id')
            ->join('training_question_feedback_options','training_question_feedback_options.question_id','=','training_question_feedbacks.id')
            ->where(['training_questionaire_feedbacks.training_id' => $id,'training_questionaire_feedbacks.status' => 1])
            ->select('training_question_feedback_options.*')
            ->get();

        $data = ['questions' => $questions,'training' => $training, 'options' => $options];

        return view('TrainingPlacement.Training.student_training_feedback',$data);


    }


    //save feedback
    public function saveStudentFeedback(Request $request)
    {
        //cannot submit feedback twice

        $option = $request->option;

        foreach($option as $key => $value)
        {
            if(!TrainingStudentFeedback::where(['student_id' => '24', 'training_question_id' => $value['ques']])->exists())
            {
                $feedback = new TrainingStudentFeedback();
                $feedback->student_id = 24;   //fixed
                $feedback->option_id = $value['ans'];
                $feedback->training_question_id = $value['ques'];
                $feedback->status = 1;

                $feedback->save();
            }
            else
            {
                alert()->error('Title','Cannot submit feedback twice');
                return redirect()->back();
            }


        }

        foreach($request->ans as $key => $x)
        {
            if(!TrainingStudentFeedback::where(['student_id' => '24', 'training_question_id' => $x['ques']])->exists())
            {
                $feedback = new TrainingStudentFeedback();
                $feedback->student_id = 24;   //fixed
                $feedback->training_question_id =  $x['ques'];
                $feedback->feedback = $x['fed'];
                $feedback->status = 1;

                $feedback->save();
            }
            else
            {
                alert()->error('Title','Cannot submit feedback twice');
                return redirect()->back()->with('fail','Cannot submit feedback twice');
            }

        }

        alert()->success('Title','Feedback submitted successfully');
        return redirect()->back();

    }


    //display student feedback
    public function displayStudentFeedback(Request $request)
    {
//        dd($request->all());
        $feedbackObj = DB::table('training_student_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','training_student_feedbacks.training_question_id')
            ->join('training_question_feedback_options','training_question_feedback_options.id','=','training_student_feedbacks.option_id')
            ->where([
                'training_student_feedbacks.student_id' => $request->id,
                'training_student_feedbacks.status' => 1,
                'training_question_feedbacks.type' => 'objective'
            ])
            ->select(
                'training_student_feedbacks.*',
                'training_question_feedbacks.question',
                'training_question_feedbacks.type',
                'training_question_feedback_options.option',
                'training_question_feedback_options.question_id as opQuesId'
            )
            ->get();

        $feedbackDes = DB::table('training_student_feedbacks')
            ->join('training_question_feedbacks','training_question_feedbacks.id','=','training_student_feedbacks.training_question_id')
            ->where([
                'training_student_feedbacks.student_id' => $request->id,
                'training_student_feedbacks.status' => 1,
                'training_question_feedbacks.type' => 'descriptive'
            ])
            ->select(
                'training_student_feedbacks.*',
                'training_question_feedbacks.question',
                'training_question_feedbacks.type'
            )
            ->get();

        $data = ['feedbackObj' => $feedbackObj,'feedbackDes' => $feedbackDes];

        return $data;
    }



}
