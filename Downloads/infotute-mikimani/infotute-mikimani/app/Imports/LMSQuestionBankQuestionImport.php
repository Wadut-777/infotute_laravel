<?php

namespace App\Imports;

use App\models\LMS\LMSQuestionBankQuestion;
use App\models\LMS\LMSQuestionFileType;
use App\models\LMS\LMSQuestionBankAnswer;
use App\Services\MyHelper;
use Illuminate\Support\Collection;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Illuminate\Support\Facades\DB;

class LMSQuestionBankQuestionImport implements ToCollection, WithHeadingRow
{
    public $data_success;
    public $data_fail;

    public function __construct($importCategory,$user_type,$user_id,$current_session_id)
    {
        $this->category = $importCategory;
        $this->user_type = $user_type;
        $this->user_id = $user_id;
        $this->current_session_id = $current_session_id;
    }

    /**
    * @param Collection $collection
    */
    public function collection(Collection $rows)
    {
//        dd($this->category,$this->user_type,$this->user_id,$this->current_session_id);
        foreach($rows as $key=>$row){
//            $validator_option   =   [];

            $validator_row = Validator::make($row->all(), [
                'question' => [

                    'required',
                    Rule::unique('l_m_s_question_bank_questions')->where(function ($query) use($row) {
                        return $query->where([['qbCategory_id', $this->category],['question', $row['question']]]);
                     }),
                ],
                'description' => 'required',
                'qn_type' => 'required|in:multiple,trueFalse,document,blank,checkbox,essay',
                'mark' => 'required|integer',
                'max_char' => 'nullable|integer',
                'max_file_size' => 'nullable|integer',
            ]);

            $count_error    =   0;
            if($row['qn_type'] == 'multiple')
            {
                $validator_option = Validator::make($row->all(), [
                    'option_1' => 'required',
                    'correct_1' => 'required',
                    'option_2' => 'required',
                    'correct_2' => 'required',
                    'option_3' => 'required',
                    'correct_3' => 'required',
                    'option_4' => 'required',
                    'correct_4' => 'required',
                ]);

                $count_multiple = 0;

                if($row['correct_1'] == 0 || $row['correct_1'] == 1)
                {
                   if($row['correct_1'] == 1)
                   {
                        $count_multiple++;
                      //  dd($count_multiple);
                   }
                }
                else
                {
                   $validator_option->errors()->add('correct_1', 'Multiple correct_1 Error');
                }

                if($row['correct_2'] == 0 || $row['correct_2'] == 1)
                {
                   if($row['correct_2'] == 1)
                   {
                        $count_multiple++;
                        //dd($count_multiple);
                   }
                }
                else
                {
                    $validator_option->errors()->add('correct_2', 'Multiple correct_2 Error');
                }

                if($row['correct_3'] == 0 || $row['correct_3'] == 1)
                {
                   if($row['correct_3'] == 1)
                   {
                        $count_multiple++;
                        //dd($count_multiple);
                   }
                }
                else
                {
                  $validator_option->errors()->add('correct_3', 'Multiple correct_3 Error');
                }

                if($row['correct_4'] == 0 || $row['correct_4'] == 1)
                {
                   if($row['correct_4'] == 1)
                   {
                        $count_multiple++;
                        //dd($count_multiple);
                   }
                }
                else
                {
                   $validator_option->errors()->add('correct_4', 'Multiple correct_4 Error');
                }

                if ($count_multiple != 1)
                {
                   $validator_option->errors()->add('multiple', 'Error:Correct Ans More Than One');
                }
                //dd($count_multiple);
                //dd($validator_option->errors());
                $count_error = count(collect($validator_option->errors()));
            }
            elseif($row['qn_type'] == 'checkbox')
            {

                $validator_option = Validator::make($row->all(), [
                    'option_1' => 'required',
                    'correct_1' => 'required',
                    'option_2' => 'required',
                    'correct_2' => 'required',
                    'option_3' => 'required',
                    'correct_3' => 'required',
                    'option_4' => 'required',
                    'correct_4' => 'required',
                ]);

                $count_checkbox = 0;

                if($row['correct_1'] == 0 || $row['correct_1'] == 1)
                {
                   if($row['correct_1'] == 1)
                   {
                        $count_checkbox++;
                   }
                }
                else
                {
                    $validator_option->errors()->add('correct_1', 'checkbox correct_1 Error');
                }

                if($row['correct_2'] == 0 || $row['correct_2'] == 1)
                {
                   if($row['correct_2'] == 1)
                   {
                    $count_checkbox++;
                   }
                }
                else
                {
                    $validator_option->errors()->add('correct_2', 'checkbox correct_2 Error');
                }

                if($row['correct_3'] == 0 || $row['correct_3'] == 1)
                {
                   if($row['correct_3'] == 1)
                   {
                    $count_checkbox++;
                   }
                }
                else
                {
                    $validator_option->errors()->add('correct_3', 'checkbox correct_3 Error');
                }

                if($row['correct_4']== 0 || $row['correct_4'] == 1)
                {
                   if($row['correct_4'] == 1)
                   {
                    $count_checkbox++;
                   }
                }
                else
                {
                    $validator_option->errors()->add('correct_4', 'checkbox correct_4 Error');
                }

                if($count_checkbox == 0)
                {
                    $validator_option->errors()->add('checkbox', 'All correct options are zero');
                }
                $count_error = count(collect($validator_option->errors()));
            }
            elseif($row['qn_type'] == 'trueFalse')
            {

                $validator_option = Validator::make($row->all(), [
                   'option_1' => 'required',
                    'correct_1' => 'required',
                    'option_2' => 'required',
                    'correct_2' => 'required',
                ]);

                $count_trueFalse = 0;

                if($row['correct_1'] == 0 || $row['correct_1'] == 1)
                {
                   if($row['correct_1'] == 1)
                   {

                    $count_trueFalse++;
                   }
                }
                else
                {
                   $validator_option->errors()->add('correct_1', 'trueFalse correct_1 Error');
                }
                if($row['correct_2'] == 0 || $row['correct_2'] == 1)
                {
                   if($row['correct_2'] == 1)
                   {

                    $count_trueFalse++;
                   }
                }
                else
                {
                   $validator_option->errors()->add('correct_2', 'trueFalse correct_2 Error');
                }

                if($count_trueFalse != 1)
                {
                    $validator_option->errors()->add('trueFalse', 'Check Correct Option 1/0');
                }
                $count_error = count(collect($validator_option->errors()));

            }
            elseif($row['qn_type'] == 'blank')
            {
                $validator_option = Validator::make($row->all(), [
                    'option_1' => 'required',
                ]);
                $count_error = count(collect($validator_option->errors()));
            }
            elseif($row['qn_type'] == 'essay')
            {
                $validator_option = Validator::make($row->all(), [
                    'max_char' => 'required|integer',
                ]);
                $count_error = count(collect($validator_option->errors()));
            }
            elseif($row['qn_type'] == 'document')
            {
                $validator_option = Validator::make($row->all(), [
                    'option_1' => 'required',
                    'max_file_size' => 'required|integer',
                ]);

                $file_types = explode(',', $row['option_1']);

                $no_of_files_type = count(collect($file_types));

                $count_document = 0;

                foreach($file_types as $k=>$file_type)
                        {
                            if($file_type != null)
                                {
                                  $file_type_id = DB::table('file_types')
                                  ->where('file_type', $file_type)
                                  ->first();

                                if($file_type_id)
                                    {
                                        $count_document++;
                                    }
                                }
                       }
                //dd($count_document);
                if($count_document != $count_document)
                {
                    $validator_option->errors()->add('document', 'Please check file types');
                }
                $count_error = count(collect($validator_option->errors()));

            }
            else{
//                dd('else');
                $validator_row->errors()->add('question', 'Invalid question type');
            }

//            dd($validator_row);
//            $count_error = count(collect($validator_option->errors()));

            //dd(count(collect($validator_option->errors())));
           // dd($validator_option->errors());

//            if($validator_row->fails()  || $count_error != 0)
            if($validator_row->fails() || $validator_option->fails() || $count_error != 0)
            {
                $row_nos[]   = $key+2;
               // dd($key+2);
                $this->data_fail =  $row_nos;
            }
            else
            {
                //dd($row['max_char']);
//                dd($this->category,$this->user_type,$this->user_id,$this->current_session_id);
                $LMSQuestionBankQuestion_data = LMSQuestionBankQuestion::create([
                    'created_by' => $this->user_type,
                    'created_by_id' => $this->user_id,
                    'question'     => $row['question'],
                    'description'    => $row['description'],
                    'qbCategory_id' => $this->category,
                    'qn_type' => $row['qn_type'],
                    'mark' => $row['mark'],
                    'max_char' => $row['max_char'],
                    'max_file_size' => $row['max_file_size'],
                    'status' => 'active',
                    'acc_session_id' => $this->current_session_id,
                    ]);


                if($LMSQuestionBankQuestion_data)
                {
//                    dd('aa');
                    if($row['qn_type'] == 'multiple')
                    {
//                        dd('bb');
                        $option = 4;
                        for($i=1;$option>=$i;$i++)
                        {
                            if($row['option_'.$i] != null)
                            {
                                LMSQuestionBankAnswer::create([
                                    'qn_id'     => $LMSQuestionBankQuestion_data->id,
                                    'answer'    => $row['option_'.$i],
                                    'correct'    => $row['correct_'.$i],
                                    ]);
                            }
                        }
                    }

                    if($row['qn_type'] == 'checkbox')
                    {
                        $option = 4;

                        for($i=1;$option>=$i;$i++)
                        {
                            if($row['option_'.$i] != null)
                            {
                                LMSQuestionBankAnswer::create([
                                    'qn_id'     => $LMSQuestionBankQuestion_data->id,
                                    'answer'    => $row['option_'.$i],
                                    'correct'    => $row['correct_'.$i],
                                    ]);
                            }
                        }
                    }

                    if($row['qn_type'] == 'trueFalse')
                    {
                        $option = 2;

                        for($i=1;$option>=$i;$i++)
                        {
                            if($row['option_'.$i] != null)
                            {
                                LMSQuestionBankAnswer::create([
                                    'qn_id'     => $LMSQuestionBankQuestion_data->id,
                                    'answer'    => $row['option_'.$i],
                                    'correct'    => $row['correct_'.$i],
                                    ]);
                            }
                        }
                    }
                    if($row['qn_type'] == 'blank')
                    {
                        $option = 4;

                        for($i=1;$option>=$i;$i++)
                        {
                            if($row['option_'.$i] != null)
                            {
                                LMSQuestionBankAnswer::create([
                                    'qn_id'     => $LMSQuestionBankQuestion_data->id,
                                    'answer'    => $row['option_'.$i],
                                    'correct'    => null,
                                    ]);
                            }
                        }
                    }

                    if($row['qn_type'] == 'essay')
                    {
                    }

                    if($row['qn_type'] == 'document')
                    {
                        $file_types = explode(',', $row['option_1']);

                        foreach($file_types as $k=>$file_type)
                        {
                            if($file_type != null)
                                {
                                  $file_type_id = DB::table('file_types')
                                  ->where('file_type', $file_type)
                                  ->first();

                                  $store_answers =  LMSQuestionFileType::create([
                                        'qn_id'     => $LMSQuestionBankQuestion_data->id,
                                        'file_type_id'    => $file_type_id->id,
                                        ]);
                                }
                       }
                    }
                }
                $LMSQuestionBankQuestion_success[] = $LMSQuestionBankQuestion_data;
                $this->data_success = $LMSQuestionBankQuestion_success;
            }

        }
    }

}
