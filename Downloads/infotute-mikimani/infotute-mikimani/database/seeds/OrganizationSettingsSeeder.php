<?php

use Illuminate\Database\Seeder;
use App\models\Settings\OrganizationSettings;

class OrganizationSettingsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        $settings = [
            'inst_logo', 'inst_name', 'inst_short_code','inst_address','inst_country','inst_phone_country_code','inst_postcode','inst_email','inst_phone','inst_timezone','inst_dateformat','inst_timeformat','inst_currency','inst_background_color_code','inst_loginscreen','inst_description','inst_loginscreenvideo','inst_academic_department','inst_academic_course','inst_academic_specialization','inst_academic_subject_credit','inst_longitude','inst_latitude','inst_radius','inst_affiliation_no','inst_school_code','inst_app_logo','inst_app_screen','inst_text_brand'
        ];

        foreach ($settings as $setting) {
            if (!OrganizationSettings::where('key',$setting)->exists()){
                if (($setting=="inst_academic_department")||($setting=="inst_academic_course")||($setting=="inst_academic_specialization")||($setting=="inst_academic_subject_credit")){
                    OrganizationSettings::create([
                        'key'   => $setting,
                        'value' => "false"
                        ]
                    );
                }
                else{
                    OrganizationSettings::create(['key' => $setting]);
                }
            }
        }
    }
}
