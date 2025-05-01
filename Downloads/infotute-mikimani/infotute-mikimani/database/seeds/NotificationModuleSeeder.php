<?php

use Illuminate\Database\Seeder;
use Spatie\Permission\Models\Permission;


class NotificationModuleSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run(){

        $mod_noti = [
            [
                'mod_name'=>'invoice',
                'type'  =>"create",
                'type_description'  =>"invoice create"
            ],
            [
                'mod_name'=>'invoice',
                'type'  =>"update",
                'type_description'  =>"invoice update"
            ],
            [
                'mod_name'=>'invoice',
                'type'  =>"delete",
                'type_description'  =>"invoice delete"
            ]
        ];

        foreach ($mod_noti as $sin_mod) {
            if (!\App\models\Settings\NotificationModule::where([
                'module_name'  =>$sin_mod['mod_name'],
                'type'  =>$sin_mod['type']
            ])->exists()){
                \App\models\Settings\NotificationModule::create(['module_name' => $sin_mod['mod_name'],'type'=>$sin_mod['type'],'type_description'  =>$sin_mod['type_description']]);
            }
        }
    }
}
