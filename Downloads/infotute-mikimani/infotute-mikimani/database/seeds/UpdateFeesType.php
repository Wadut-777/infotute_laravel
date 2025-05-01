<?php

use Illuminate\Database\Seeder;

class UpdateFeesType extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $modules = [
            [
                'mod_name'=>'Transport',
                'type'  =>"transport",
            ],
            [
                'mod_name'=>'Hostel',
                'type'  =>"hostel",
            ],
            [
                'mod_name'=>'Services',
                'type'  =>"services",
            ]
        ];

        foreach ($modules as $sin_mod) {
            $fees_type  =   \App\models\Finance\FinanceFeesType::where([
                'fees_type' =>  $sin_mod['mod_name']
            ])->first();
            if ($fees_type){
                $fees_type->type_name   = $sin_mod['type'];
                $fees_type->deletable   = 0;
                $fees_type->update();
            }
            else{
                \App\models\Finance\FinanceFeesType::create([
                    'fees_type' => $sin_mod['mod_name'],
                    'type_name' =>$sin_mod['type'],
                    'deletable' =>0
                ]);
            }
        }
    }
}
