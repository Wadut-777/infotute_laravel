<?php

use Illuminate\Database\Seeder;
use App\models\Settings\Module;

class ModulesSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $modules = [
            'student','staff','pre_admission','academic','teacher','parent','attendance','assessment_grading','health','attendance','messaging','notice_board',
            'events','activities','hostel','examination','school_structure','visitor','transport','asset','lms','finance_fees','id_card','hrms','report',
            'promotion_graduation','library','training_placement','cafeteria','complain'
        ];
        sort($modules);

        foreach ($modules as $module) {
            if (!Module::where('name',$module)->exists()){
                Module::create(['name' => $module]);
            }
        }
    }
}
