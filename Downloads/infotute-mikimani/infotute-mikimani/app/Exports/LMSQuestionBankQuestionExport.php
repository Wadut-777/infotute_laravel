<?php

namespace App\Exports;
use App\models\LMS\LMSQuestionBankCategory;
use App\models\LMS\LMSQuestionBankQuestion;
use Maatwebsite\Excel\Excel;
use Illuminate\Support\Facades\DB;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\Exportable;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;

class LMSQuestionBankQuestionExport implements FromCollection, WithHeadings, ShouldAutoSize
{
    use Exportable;

    public function __construct($category)
    {
        $this->category = $category;
    }


    /**
    * @return \Illuminate\Support\Collection
    */
    public function collection()
    {   
       
        $questions   =   DB::table("l_m_s_question_bank_categories as cd")
            ->join('l_m_s_question_bank_questions as qd','cd.id','=','qd.qbCategory_id')
            ->where("cd.id", $this->category)
            ->select('cd.title', 'qd.id', 'qd.question', 'qd.description', 'qd.qn_type', 'qd.mark', 'qd.max_char', 'qd.max_file_size')
            ->get();
                        
        
           // dd ($questions);
            
            foreach($questions as $key=>$question){

        
            $anss    =   DB::table('l_m_s_question_bank_answers')
                ->where('qn_id', $question->id)
                ->get();
                        
            $i = 1;
            $j = 1;
            $ansoption = 'option_'.$i;
            $correctoption = 'correct_'.$j;
          
            if($question->qn_type == 'multiple' || $question->qn_type == 'checkbox'|| $question->qn_type == 'trueFalse'|| $question->qn_type == 'essay')
            {
                foreach ($anss as $ans) {              
                
                    $question->$ansoption = $ans->answer;
                    if($ans->correct    ==   null)
                    {
                        $question->$correctoption = '0';
                    }
                    elseif($ans->correct    ==   '1')
                    {
                    $question->$correctoption = $ans->correct;
                    }

                    $ansoption = 'option_'.++$i;
                    $correctoption = 'correct_'.++$j;                
                }
            }

            $file_type_name = null;
            if($question->qn_type == 'document')
            {
                $file_type_options = DB::table('l_m_s_question_file_types')
                    ->where('qn_id', $question->id)
                    ->select('file_type_id')
                    ->get();
               // dd($file_type_options);
                foreach($file_type_options as $file_type_option)
                {
                   
                    $file_types = DB::table('file_types')
                    ->where('id', $file_type_option->file_type_id)
                    ->select('file_type')
                    ->first();
                    //dd($file_types->file_type);
                    $file_type_name[] = $file_types->file_type;
                    //dd($file_type_name);
                }
                if($file_type_name != null)
                {
                $question->option_1 = implode(',',$file_type_name);
                }
                //dd($questions);
            }

            if($question->qn_type == 'blank')
            {
                foreach ($anss as $ans) {              
                
                    $question->$ansoption = $ans->answer;
                    if($ans->correct    ==   null)
                    {
                        $question->$correctoption = '';
                    }                   

                    $ansoption = 'option_'.++$i;
                    $correctoption = 'correct_'.++$j;                
                }
            }

            unset($question->id);
            
        }

      //dd ($questions);
     
        return ($questions);
    }

    public function headings(): array{
        $myHeaders  =  ['category_title','question','description','qn_type','mark','max_char','max_file_size'];
        
        $option = 4;
                
        for($l=1; $option>=$l; $l++){
            $myHeaders[]  =  'option_'.$l;
            $myHeaders[]  =  'correct_'.$l;
        }
    
        return $myHeaders;
    }


}
