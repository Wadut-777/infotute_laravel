<?php

use App\Imports\Importlibrary;
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Redirect;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Session;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Here is where you can register web routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| contains the "web" middleware group. Now create something great!
| Created and Maintained by Abinash Talukdar
|
*/

Route::middleware(['logger'])->group(function () {
    Route::get('/aaaa', function () {
        $date = Carbon::parse("2024-04-23 12:55:39")->format("d/m/Y");
        $formatDate = Carbon::parse("2024-04-23 12:55:39")->format('Y-m-d');
        dd(Carbon::now()->format('Y-m-d') == $formatDate);
        return view('welcome');
    })->name('welcome');

    /*Route::get('vue-fabric-edit',  function () {
        return view('vue-fabric-editor.vue-fabric-editor');
    })->name('vue-fabric-editor');*/
    Route::get('vue-fabric-edit', function () {
        return view('vue-fabric-editor.vue-fabric-editor');
    })->name('vue-fabric-edit');
    Route::get('chart-js', 'DemoController@chartjs')->name('chart-js');
    Route::get('vuejschart', 'DemoController@vuejschart')->name('vuejschart');
    Route::get('unique-teacher', 'DemoController@checking')->name('unique-teacher');

    Route::get('typeahead', 'DemoController@index')->name('typeahead');
//Route::get('login-page', 'DemoController@loginPage')->name('login-page');
    Route::get('typeahead-autocomplete', 'DemoController@autocomplete')->name('typeahead-autocomplete');

    Route::get('generate-otp', 'DemoController@generateOtpFunction')->name('get-generate-otp');
    Route::get('verify-otp', 'DemoController@verifyMobileOtp')->name('get-verify-otp');

    Route::get('/display-public/{fid?}', 'PreAdmissions\PreAdmissionController@displayDynamicFields')->name("display-pre-admission_public");

    Route::get('/display-public-instructions/{fid}', 'PreAdmissions\PreAdmissionController@displayPublicInstructions')->name("display-public-instructions");
    Route::post('/submit-otp', 'PreAdmissions\PreAdmissionController@submitOTP')->name("submit-otp");

    Route::post('save-new-pre-admission', 'PreAdmissions\PreAdmissionController@saveNewPreAdmission')->name("Save-New-Pre-Admission");

    Route::get('logout-pre-admission/{fid}', 'PreAdmissions\PreAdmissionController@logoutPreAdmission')->name("logout-pre-admission");


    Route::get('test', 'DemoController@testLink')->name('test');

    Route::get('ajax-image', function () {
        return view('Test.ajax_image');
    })->name('test');

    Route::post('pre-admission-registration', 'PreAdmissions\PreAdmissionController@preAdmissionRegistration')->name("pre-admission-registration");

    Route::post('pre-admission-login', 'PreAdmissions\PreAdmissionController@preAdmissionLogin')->name("pre-admission-login");

//Route::get('logout-pre-admission', 'PreAdmissions\PreAdmissionController@logoutPreAdmission')->name("logout-pre-admission");


    /*Route::get('unauthorized', function () {
        return view('unauthorized');
    })->name('unauthorized');*/

    /*Route::get('valid', function () {
        return view('Test.valid');
    });
    Route::get('date', function () {
        return view('Test.date');
    });
    Route::get('model', function () {
        return view('Test.modal');
    });*/


    Auth::routes();
    Route::get('/logout', function () {
        //dd('web logout');
        Auth::logout();
        Session::remove('password_hash');
        return Redirect::to('/');
    });

    Route::get('demo-test', 'DemoController@demoTest')->name('demo-test');
    Route::post('demo-test', 'DemoController@demoTestPost')->name('demo-test');
    Route::get('school-terms/{id}', 'DemoController@schoolTerms')->name('get-school-terms-app');

    Route::group(['namespace' => 'RFID'], function () {
        Route::get('rfid-report', 'RFIDController@rfidReport')->name("rfid-report");

        Route::get('rfid-report-single', 'RFIDController@rfidReportSingle')->name("rfid-report-single");

        Route::get('search-report', 'RFIDController@searchRecord')->name("search-report");

        Route::get('rfid-search-single', 'RFIDController@rfidSearchSingle')->name("rfid-search-single");

        Route::get('search-report-single', 'RFIDController@searchRecordSingle')->name("search-report-single");

        Route::get('automatic-period-unavailable-attendance', 'RFIDController@automaticPeriodUnavailableAttendance')->name("automatic-period-unavailable-attendance");

        Route::get('automatic-period-attendance', 'RFIDController@automaticPeriodAttendance')->name("automatic-period-attendance");

        Route::patch('update-user-rfid', 'RFIDController@updateUserRfid')->name("update-user-rfid");

        Route::get('rfid/', 'RFIDController@myRfid')->name("rfid");

        Route::get('rfid-attendance-out', 'RFIDController@rfidAttendanceOut')->name("rfid-attendance-out");

        Route::get('rfid-attendance-in', 'RFIDController@rfidAttendanceIn')->name("rfid-attendance-in");
        Route::get('rfid-attendance-controller-in', 'RFIDController@rfidAttendanceControllerIn')->name("rfid-attendance-controller-in");
        Route::get('rfid-attendance-controller-out', 'RFIDController@rfidAttendanceControllerOut')->name("rfid-attendance-controller-out");
        Route::get('biometric-attendance-in-out', 'RFIDController@biometricAttendanceInOut')->name("biometric-attendance-in-out");
        Route::get('rfid-controller-status', 'RFIDController@rfidControllerStatus')->name("rfid-controller-status");

        Route::get('automatic-unavailable-attendance', 'RFIDController@automaticUnavailableAttendance')->name("automatic-unavailable-attendance");

        Route::get('automatic-employee-unavailable-attendance', 'RFIDController@automaticEmployeeUnavailableAttendance')->name("automatic-employee-unavailable-attendance");

        Route::post('retrieve-datewise-controller', 'RFIDController@retrieveDatewiseController')->name("retrieve-datewise-controller");

        /*Route::get('rfid-update', 'RFIDController@rfidUpdate')->name("rfid-update");

        Route::get('rfid-user-details', 'RFIDController@rfidUserDetails')->name("rfid-user-details");

        Route::post('update-rfid-user', 'RFIDController@updateRfidUser')->name("update-rfid-user");*/

    });
//Route::get('payments/initiate', 'Finance\FeesController@paymentInitiate')->name("payment-initiate");
//payment response s2c
    Route::any('payments/process/s2c', 'Finance\FeesController@paymentResponseFromBillDeskByS2C')->name("payment-response-s2c");
//payment response s2s
    Route::any('payments/process/s2s', 'Finance\FeesController@paymentResponseFromBillDeskByS2S')->name("payment-response-s2s");

    Route::any('payments/federal/s2s', 'Finance\FeesController@paymentResponseFromFederalByS2S')->name("payment-response-s2s");

    Route::any('response/atom', 'Finance\FeesController@paymentResponseFromAtom')->name("response-atom");
    Route::any('response/easebuzz/s2s', 'Finance\FeesController@paymentResponseFromEasebuzz')->name("response-easebuzz");
    Route::any('response/federal', 'Finance\FeesController@paymentResponseFromFederal')->name("response-federal");
    Route::any('response/callback/atom', 'Finance\FeesController@paymentResponseCallbackFromAtom')->name("response-callbackatom");

    Route::middleware(['logger'])->group(function () {
        Route::any('response/ru/billdesk', 'Finance\FeesController@paymentResponseRuBilldesk')->name("response-ru-billdesk");
        Route::any('response/ru/billdesk/mobile', 'Finance\FeesController@paymentResponseRuBilldeskMobile')->name("response-ru-billdesk-mobile");
        Route::any('response/callback/billdesk', 'Finance\FeesController@paymentResponseCallbackBilldesk')->name("response-callback-billdesk");
    });

//invoice pay
    Route::get('payment-request-android/{i_no}', 'Finance\FeesController@paymentRequestAndroid')->name("payment-request-android");
    Route::get('payment-request-android-multi/{i_no}', 'Finance\FeesController@paymentRequestAndroidMulti')->name("payment-request-android-multi");

    Route::get('billdesk-get-status/{order_id}', 'Finance\FeesController@billdeskGetStatus')->name("billdesk-get-status");

    Route::get('payment-request-android-range/{r_id}/{std_unique_id}', 'Finance\FeesController@paymentRequestAndroidRange')->name("payment-request-android-range");

    Route::get('billdesk-webview-page', 'Finance\FeesController@billdeskWebview')->name("billdesk-webview-page");

    Route::get('android-generate-otp/{contact}', 'SMS\SMSController@generateOtp')->name("generate-otp");

//Templategradings start
    /*Route::group(['namespace' => 'Template'], function () {

        Route::post('my-api/template-post', 'TemplateController@templatePost')->name("template-post");

    });*/
//Template end

//Route::middleware(['auth','prevent-back-history'])->group(function () {
    Route::middleware(['auth'])->group(function () {

        Route::group(['namespace' => 'RFID'], function () {

            Route::get('rfid-update', 'RFIDController@rfidUpdate')->name("rfid-update");

            Route::get('rfid-user-details', 'RFIDController@rfidUserDetails')->name("rfid-user-details");

            Route::post('update-rfid-user', 'RFIDController@updateRfidUser')->name("update-rfid-user");

            /* Route::get('rfid-search', 'RFIDController@rfidSearch')->name("rfid-search");*/
        });

        Route::group(['namespace' => 'Template'], function () {

            Route::get('download-bulk-templates/{temp_id}/{type}/{type_id?}', 'TemplateController@downloadBulkTemplates')->name("download-bulk-templates");

            //Route::get('template-load', 'TemplateController@templateLoad')->name("template-load");

            Route::get('template-load/{template_id}/{section_id}/{type}', 'TemplateController@templateLoad')->name("template-load");

            Route::get('template-section-students/{sid}/{tid}/{check?}', 'TemplateController@templateSectionStudents')->name("template-section-students");

                Route::get('template-detail/{tid}/{check?}', 'TemplateController@templateDetail')->name("template-detail");

            Route::delete('delete-cus-template', 'TemplateController@deleteCustomTemplate')->name("delete-cus-template");

            Route::post('save-new-custom-template', 'TemplateController@saveNewCustomTemplate')->name("save-new-custom-template");

            Route::get('custom-templates', 'TemplateController@customTemplates')->name("custom-templates");

            Route::get('json-data', 'TemplateController@jsonData')->name("json-data");

            // Route::get('/template/students_id_card', 'TemplateController@StudentIDCard')->name('students_id_card');

            // Route::get('/template/students_id_card_store', 'TemplateController@StudentsIDCardStore')->name('students_id_card_store');

            Route::get('/template/templates_editor', 'TemplateController@TemplatesEditor')->name('templates_editor');

            Route::get('/template/templates_user_data', 'TemplateController@TemplatesUserData')->name('templates_user_data');

            Route::post('/template/templates_save_json', 'TemplateController@TemplatesSaveJson')->name('templates_save_json');

            Route::post('/template/templates_save_image', 'TemplateController@TemplatesSaveImage')->name('templates_save_image');

            Route::get('/template/templates_edit', 'TemplateController@TemplatesEdit')->name('templates_edit');

            Route::get('/template/r_json_data', 'TemplateController@TemplateRJsonData')->name('template_r_json_data');

            Route::GET('/generate/template/user', 'TemplateController@TemplateGenerateUser')->name('generate_template_user');

            Route::post('/generate/template/user_save_image', 'TemplateController@TemplateGenerateUserSaveImage')->name('template_user_save_image');

            Route::post('/generate/template/user_save_json', 'TemplateController@TemplateGenerateUserSaveJson')->name('template_user_save_json');

            Route::get('single-template', 'TemplateController@singleTemplate')->name('single-template');

            Route::get('search-students', 'TemplateController@searchStudents')->name("search-students");

            Route::get('template-search-student/{tid}', 'TemplateController@searchStudent')->name("template-search-student");

            Route::post('template-json-upload', 'TemplateController@templateJsonUpload')->name("template-json-upload");

            Route::get('student_all_idcard/{sid}/{tid}', 'TemplateController@studentAllIdcard')->name('student_all_idcard');

            Route::get('student_all_idcard1/{sid}/{tid}', 'TemplateController@studentAllIdcard1')->name('student_all_idcard1');

            Route::get('teacher_all_idcard/{tid}', 'TemplateController@teacherAllIdcard')->name('teacher_all_idcard');

            Route::get('teacher_all_idcard1/{tid}', 'TemplateController@teacherAllIdcard1')->name('teacher_all_idcard1');

            Route::get('staff_all_idcard/{tid}', 'TemplateController@staffAllIdcard')->name('staff_all_idcard');

            Route::get('staff_all_idcard1/{tid}', 'TemplateController@staffAllIdcard1')->name('staff_all_idcard1');

            Route::get('dynamic-form-display-template/{tid}/{unique_id}', 'TemplateController@dynamicFormDisplayTemplate')->name('dynamic-form-display-template');
            Route::patch('update-custom-template', 'TemplateController@updateCustomTemplate')->name('update-custom-template');

            Route::get('transfer-certificate', 'TemplateController@transferCertificate')->name("transfer-certificate");

            Route::get('template-image-compress/{tId}', 'TemplateController@templateImageCompress')->name("template-image-compress");

            Route::patch('update-field-display-type', 'TemplateController@updateFieldDisplayType')->name("update-field-display-type");

            Route::post('add-classes', 'TemplateController@addClasses')->name("add-classes");

            Route::post('download-template-detail', 'TemplateController@downloadTemplateDetail')->name("download-template-detail");

        });

        Route::group(['namespace' => 'Auth'], function () {

            Route::get('change-password', 'PasswordController@changePasswordGet')->name("change-password-get");

            Route::post('change-password', 'PasswordController@changePasswordPost')->name("change-password-post");

            Route::get('update-user-password', 'PasswordController@updateUserPasswordGet')->name("update-user-password-get");

            Route::get('password-user-details', 'PasswordController@passwordUserDetails')->name("password-user-details");

            Route::post('update-user-password', 'PasswordController@updateUserPasswordPost')->name("update-user-password-post");

            Route::get('parents-teacher-staff', 'PasswordController@ParentsTeacherStaff')->name("parents-teacher-staff");
        });


        //Organization Settings
        Route::patch('save-intime-outtime', 'Settings\OrganizationSettingsController@saveIntimeOuttime')->name("save-intime-outtime");

        Route::patch('save-intime-outtime-multiple-teacher', 'Settings\OrganizationSettingsController@saveIntimeOuttimeMultipleTeacher')->name("save-intime-outtime-multiple-teacher");

        Route::patch('save-intime-outtime-multiple-staff', 'Settings\OrganizationSettingsController@saveIntimeOuttimeMultipleStaff')->name("save-intime-outtime-multiple-staff");

        Route::patch('save-intime-outtime-multiple-class', 'Settings\OrganizationSettingsController@saveIntimeOuttimeMultipleClass')->name("save-intime-outtime-multiple-class");

        Route::get('intime-outtime', 'Settings\OrganizationSettingsController@intimeOuttime')->name("intime-outtime");

        Route::get('retrieve-intime-outtime', 'Settings\OrganizationSettingsController@retrieveIntimeOuttime')->name("retrieve-intime-outtime");

        Route::post('save-notification-intime-outtime', 'Settings\OrganizationSettingsController@saveNotificationIntimeOuttime')->name("save-notification-intime-outtime");

        Route::post('save-notification-intime-outtime-staff', 'Settings\OrganizationSettingsController@saveNotificationIntimeOuttimeStaff')->name("save-notification-intime-outtime-staff");

        Route::post('save-notification-intime-outtime-class', 'Settings\OrganizationSettingsController@saveNotificationIntimeOuttimeClass')->name("save-notification-intime-outtime-class");

        Route::get('rfid-settings', 'Settings\OrganizationSettingsController@rfidSettings')->name("rfid-settings");

        Route::post('save-rfid-controller', 'Settings\OrganizationSettingsController@saveRfidController')->name("save-rfid-controller");

        Route::patch('update-rfid-controller', 'Settings\OrganizationSettingsController@updateRfidController')->name("update-rfid-controller");

        Route::get('weekly_off', 'Settings\OrganizationSettingsController@weeklyOff')->name("weekly_off");

        Route::patch('save-weekly-off', 'Settings\OrganizationSettingsController@saveWeeklyOff')->name("save-weekly-off");
        Route::get('leave_setting', 'Settings\OrganizationSettingsController@leaveSetting')->name("leave_setting");
        Route::post('save-leave_setting', 'Settings\OrganizationSettingsController@saveLeaveSetting')->name("save-leave_setting");
        Route::post('update-leave_setting', 'Settings\OrganizationSettingsController@updateLeaveSetting')->name("update-leave_setting");
        Route::get('retrieve-leave_setting', 'Settings\OrganizationSettingsController@leaveDetails')->name("retrieve-leave_setting");
        Route::get('delete-leave', 'Settings\OrganizationSettingsController@leaveDelete')->name("delete-leave");

        Route::get('search-unique-id-teachers', 'Settings\OrganizationSettingsController@searchUniqueId')->name("search-unique-id-teachers");

        Route::group(['namespace' => 'Settings'], function () {
            Route::get('holiday-export', 'OrganizationSettingsController@exportHoliday')->name("export");
            Route::get('holiday-sample', 'OrganizationSettingsController@exportSample')->name("sample");

            Route::post('holiday-import', 'OrganizationSettingsController@importHoliday')->name("holiday-import");

            Route::post('delete-holiday', 'OrganizationSettingsController@deleteHoliday')->name("delete-holiday");

            Route::post('save-holiday', 'OrganizationSettingsController@saveHoliday')->name("save-holiday");

            Route::post('update-holiday', 'OrganizationSettingsController@updateHoliday')->name("update-holiday");

            Route::get('save-holiday-datewise/{date}/{toDate}', 'OrganizationSettingsController@saveHolidayDatewise')->name("save-holiday-datewise");

            Route::get('retrieve-holiday', 'OrganizationSettingsController@retrieveHoliday')->name("retrieve-holiday");

            Route::get('holidays', 'OrganizationSettingsController@holidays')->name("holidays");

            Route::get('subj-category', 'OrganizationSettingsController@subjCategory')->name("subj-category");

            Route::delete('delete-subj-category', 'OrganizationSettingsController@deleteSubCategory')->name("delete-subj-category");

            Route::post('save-subject-category', 'OrganizationSettingsController@saveSubjectCategory')->name("save-subject-category");

            Route::patch('update-acc-structure', 'OrganizationSettingsController@updateAccStructure')->name("update-acc-structure");

            Route::get('acc-structure', 'OrganizationSettingsController@accStructure')->name("acc-structure");

            Route::patch('update-modules-status', 'OrganizationSettingsController@updateModulesStatus')->name("update-modules-status");

            Route::patch('update-organization-profile', 'OrganizationSettingsController@updateOrganizationProfile')->name("update-organization-profile");

            Route::get('organization-settings', 'OrganizationSettingsController@organizationSettings')->name("organization-settings");

            Route::get('set-billing', 'OrganizationSettingsController@setBilling')->name("set-billing");

            Route::get('set-impoxpo', 'OrganizationSettingsController@setImpoxpo')->name("set-impoxpo");

            Route::get('set-stdalert', 'OrganizationSettingsController@setStdalert')->name("set-stdalert");

            Route::get('set-email-template', 'OrganizationSettingsController@setEmailTemplate')->name("set-email-template");

            Route::get('set-modules', 'OrganizationSettingsController@setModules')->name("set-modules");

            Route::get('set-apis', 'OrganizationSettingsController@setApis')->name("set-apis");

            Route::get('change_academic_session', 'OrganizationSettingsController@changeAcademicSession')->name("change_academic_session");

            Route::post('update-current-session', 'OrganizationSettingsController@updateCurrentSession')->name("update-current-session");

            Route::get('terms-conditions', 'OrganizationSettingsController@termsConditions')->name("terms-conditions");

            Route::patch('update-terms-conditions', 'OrganizationSettingsController@updateTermsConditions')->name("update-terms-conditions");

            Route::get('empty-table-message', 'OrganizationSettingsController@emptyTableMessage')->name("empty-table-message");

            Route::post('save-empty-table-message', 'OrganizationSettingsController@saveEmptyTableMessage')->name("save-empty-table-message");

            Route::delete('delete-empty-message', 'OrganizationSettingsController@deleteEmptyMessage')->name("delete-empty-message");

            Route::get('sms-module', 'OrganizationSettingsController@smsModule')->name("sms-module");

            Route::patch('update-sms-count', 'OrganizationSettingsController@updateSmsCount')->name("update-sms-count");

            Route::patch('update-sms-status', 'OrganizationSettingsController@updateSmsStatus')->name("update-sms-status");

            Route::post('save-sms-template', 'OrganizationSettingsController@saveSmsTemplate')->name("save-sms-template");

            Route::delete('delete-custom-template', 'OrganizationSettingsController@deleteCustomTemplate')->name("delete-custom-template");

            Route::get('delete-rfid-controller', 'OrganizationSettingsController@rfidControllerDelete')->name("delete-rfid-controller");

            Route::post('save-new-count', 'OrganizationSettingsController@saveNewCount')->name("save-new-count");

            Route::get('terms-condition-multiple', 'OrganizationSettingsController@TermsConditionMultiple')->name("terms-condition-multiple");

            Route::get('password-change-setting', 'OrganizationSettingsController@passwordChangeSetting')->name("password-change-setting");

            Route::post('save-terms-condition-multiple', 'OrganizationSettingsController@SaveTermsConditionMultiple')->name("save-terms-condition-multiple");

            Route::get('update-terms-condition-multiple-sort', 'OrganizationSettingsController@updateTermsConditionMultipleSort')->name("update-terms-condition-multiple-sort");

            Route::get('retrieve-terms-condition-multiple/{id}', 'OrganizationSettingsController@retrieveTermsConditionMultiple')->name("retrieve-terms-condition-multiple");

            Route::post('update-terms-condition-multiple', 'OrganizationSettingsController@UpdateTermsConditionMultiple')->name("update-terms-condition-multiple");

            Route::delete('delete-terms-condition-multiple', 'OrganizationSettingsController@DeleteTermsConditionMultiple')->name("delete-terms-condition-multiple");

            Route::patch('update-password-reset', 'OrganizationSettingsController@updatePasswordReset')->name("update-password-reset");

            Route::post('save-password-change-setting', 'OrganizationSettingsController@savePasswordChangeSetting')->name("save-password-change-setting");

            Route::get('admission-rollno-setting', 'OrganizationSettingsController@admissionRollnoSetting')->name("admission-rollno-setting");

            Route::post('save-admission-setting', 'OrganizationSettingsController@saveAdmissionSetting')->name("save-admission-setting");

            Route::post('save-rollno-setting', 'OrganizationSettingsController@saveRollnoSetting')->name("save-rollno-setting");

            Route::post('save-serial_no-setting', 'OrganizationSettingsController@saveSerialNoSetting')->name("save-serial_no-setting");

        });

        //academic
        Route::group(['namespace' => 'Academic'], function () {

            //graduation
            Route::post('final-graduate-students', 'GraduationController@finalGraduateStudents')->name("final-graduate-students");

            Route::get('retrieve-graduate-students', 'GraduationController@retrieveGraduateStudents')->name("retrieve-graduate-students");

            Route::get('retrieve-session-classes', 'GraduationController@retrieveSessionClasses')->name("retrieve-session-classes");

            Route::get('graduation', 'GraduationController@graduation')->name("graduation");

            //promotion
            Route::get('retrieve-promotion-section', 'PromotionController@retrievePromotionSectionNew')->name("retrieve-promotion-section");

            Route::get('retrieve-copy-to-section', 'PromotionController@retrieveCopyToSection')->name("retrieve-copy-to-section");

            Route::post('final-promote-student', 'PromotionController@finalPromoteStudent')->name("final-promote-student");

            Route::get('promote-student/{sess_id}', 'PromotionController@promoteStudent')->name("promote-student");

            Route::post('promote-student/{sess_id}', 'PromotionController@postPromoteStudent')->name("post-promote-student");

            Route::get('retrieve-user-promotion/{sess_id?}', 'PromotionController@retrieveUserPromotion')->name("retrieve-user-promotion");

            Route::get('promote-student-prev/{sess_id}', 'PromotionController@promoteStudentPrev')->name("promote-student-prev");

            Route::post('promote-student-prev/{sess_id}', 'PromotionController@postPromoteStudentPrev')->name("post-promote-student-prev");

            Route::get('retrieve-user-promotion-prev/{sess_id?}', 'PromotionController@retrieveUserPromotionPrev')->name("retrieve-user-promotion-prev");

            Route::post('final-copy-to-prev-student', 'PromotionController@finalCopyToPrevStudent')->name("final-copy-to-prev-student");

            Route::get('promotion', 'PromotionController@promotion')->name("promotion");

            Route::get('copy-to-prev-session', 'PromotionController@copyToPrevSession')->name("copy-to-prev-session");

            Route::delete('delete-session', 'AcademicController@deleteSession')->name("delete-session");

            Route::get('retrieve-session-detail', 'AcademicController@retrieveSessionDetail')->name("retrieve-session-detail");

            Route::put('update-session', 'AcademicController@updateSession')->name("update-session");

            Route::post('save-session', 'AcademicController@saveSession')->name("save-session");

            Route::get('academic-session', 'AcademicController@academicSession')->name("academic-session");

            Route::get('grade-setup-periods', 'AcademicController@gradeSetupPeriods')->name("grade-setup-periods");

            Route::post('save-session-range', 'AcademicController@saveSessionRange')->name("save-session-range");

        });

        //report
        Route::group(['namespace' => 'Report'], function () {

            Route::delete('delete-report-history-template', 'ReportController@deleteReportHistoryTemplate')->name("delete-report-history-template");

            Route::get('get-custom-download-history', 'ReportController@getCustomDownloadHistory')->name("get-custom-download-history");

            Route::get('download-report-template/{type}/{id}/{section_id?}/{fees_id?}', 'ReportController@downloadReportTemplate')->name("download-report-template");

            Route::delete('delete-report-template', 'ReportController@deleteReportTemplate')->name("delete-report-template");

            Route::post('update-report-template', 'ReportController@updateReportTemplate')->name("update-report-template");

            Route::get('get-report-template-element', 'ReportController@getReportTemplateElement')->name("get-report-template-element");

            Route::post('save-report-template', 'ReportController@saveReportTemplate')->name("save-report-template");

            Route::get('get-report-detail-section', 'ReportController@getReportDetailSection')->name("get-report-detail-section");

            Route::get('get-report-detail', 'ReportController@getReportDetail')->name("get-report-detail");

            Route::get('reports', 'ReportController@reports')->name("reports");

            Route::get('download-excel-file', 'ReportController@downloadExcelFile')->name("download-excel-file");

            Route::get('academic-reports', 'ReportController@academicReports')->name("academic-reports");

            Route::post('get-academic-reports', 'ReportController@getAcademicReports')->name("get-academic-reports");

        });

        //import-export
        Route::group(['namespace' => 'ImportExport'], function () {

            // import
            Route::get('partial-import', 'ImportController@partialImport')->name("partial-import");

            Route::post('save-import', 'ImportController@saveImport')->name("save-import");

            Route::get('import', 'ImportController@import')->name("import");

            //export
            Route::post('partial-export', 'ExportController@partialExport')->name("partial-export");

            Route::get('staff-export', 'ExportController@staffExport')->name("staff-export");

            Route::get('teacher-export', 'ExportController@teacherExport')->name("teacher-export");

            Route::get('pre-admission-export', 'ExportController@preAdmissionExport')->name("pre-admission-export");

            Route::get('student-export', 'ExportController@studentExport')->name("student-export");

            Route::get('export', 'ExportController@export')->name("export");

            //im-ex setting
            Route::post('save-im-ex-dynamic-fields', 'ImportController@saveImExDynamicFields')->name("save-im-ex-dynamic-fields");

            Route::get('get-im-ex-dynamic-fields', 'ImportController@getImExDynamicFields')->name("get-im-ex-dynamic-fields");

            Route::get('im-ex-settings', 'ImportController@imExSettings')->name("im-ex-settings");

        });

        //examination
        Route::group(['namespace' => 'Examination'], function () {
            Route::get('exam-seat-plan', 'ExaminationController@seatPlan')->name('exam-seat-plan');

            Route::get('exam-room-seat-plan', 'ExaminationController@examRoomSeatPlan')->name("exam-room-seat-plan");

            Route::delete('delete-exam-plan-assessment', 'ExaminationController@deleteExamPlanAssessment')->name("delete-exam-plan-assessment");

            Route::get('retrieve-exam-plan-session-schedule', 'ExaminationController@retrieveExamPlanSessionSchedule')->name("retrieve-exam-plan-session-schedule");

            Route::post('save-exam-plan-assessment', 'ExaminationController@saveExamPlanAssessment')->name("save-exam-plan-assessment");

            Route::post('retrieve-sections-assessments', 'ExaminationController@retrieveSectionsAssessments')->name("retrieve-sections-assessments");

            Route::get('retrieve-exam-rooms', 'ExaminationController@retrieveExamRooms')->name("retrieve-exam-rooms");

            Route::get('retrieve-exam-schedule-plan', 'ExaminationController@retrieveExamSchedulePlan')->name("retrieve-exam-schedule-plan");

            Route::get('exam-schedule-plan', 'ExaminationController@examSchedulePlan')->name("exam-schedule-plan");

            Route::post('save-exam-plan-session', 'ExaminationController@saveExamPlanSession')->name("save-exam-plan-session");

            Route::get('exam-plan-session', 'ExaminationController@examPlanSession')->name("exam-plan-session");

            Route::post('save-exam-plan', 'ExaminationController@saveExamPlan')->name("save-exam-plan");

            Route::get('exam-plan', 'ExaminationController@examPlan')->name("exam-plan");

            Route::post('retrieve-all-exam-assessment', 'ExaminationController@retrieveAllExamAssessment')->name("retrieve-all-exam-assessment");
            Route::get('retrieve-all-exam-assessment', 'ExaminationController@examAssessment')->name("retrieve-all-exam-assessment");

            Route::get('exam-assessment', 'ExaminationController@examAssessment')->name("exam-assessment");

            Route::get('exam', 'ExaminationController@exam')->name("exam");

            Route::post('save-new-exam', 'ExaminationController@saveNewExam')->name("save-new-exam");

            Route::delete('delete-exam', 'ExaminationController@deleteExam')->name("delete-exam");

            Route::post('update-exam', 'ExaminationController@updateExam')->name("update-exam");

            Route::get('exam-schedule', 'ExaminationController@examSchedule')->name("exam-schedule");

            Route::post('save-new-exam-schedule', 'ExaminationController@saveNewExamSchedule')->name("save-new-exam-schedule");

            Route::get('retrieve-all-exam-schedule', 'ExaminationController@examSchedule')->name("retrieve-all-exam-schedule");

            Route::post('retrieve-all-exam-schedule', 'ExaminationController@retrieveAllExamSchedule')->name("retrieve-all-exam-schedule");

            Route::delete('delete-exam-schedule', 'ExaminationController@deleteExamSchedule')->name("delete-exam-schedule");

            Route::get('retrieve-exam-schedule-details', 'ExaminationController@retrieveExamScheduleDetails')->name("retrieve-exam-schedule-details");

            Route::post('update-exam-schedule', 'ExaminationController@updateExamSchedule')->name("update-exam-schedule");

            Route::post('save-new-seat-plan', 'ExaminationController@saveNewSeatPlan')->name("save-new-seat-plan");

            Route::get('get-exam-plan-details', 'ExaminationController@getExamPlanDetails')->name("get-exam-plan-details");

            Route::get('get-exam-plan-session-details', 'ExaminationController@getExamPlanSessionDetails')->name("get-exam-plan-session-details");

            Route::get('retrieve-section-subject-assessments', 'ExaminationController@retrieveSectionSubjectAssessments')->name("retrieve-section-subject-assessments");

            Route::get('retrieve-section-details-exam-plan', 'ExaminationController@retrieveSectionDetailsExamPlan')->name("retrieve-section-details-exam-plan");

            Route::post('save-exam-plan-section', 'ExaminationController@saveExamPlanSection')->name("save-exam-plan-section");

            Route::get('exam-plan-session-details/{eId}/{sId}', 'ExaminationController@examPlanSessionDetails')->name("exam-plan-session-details");

            Route::get('retrieve-exam-room-details', 'ExaminationController@retrieveExamRoomDetails')->name("retrieve-exam-room-details");

            Route::get('retrieve-exam-date', 'ExaminationController@retrieveExamDate')->name("retrieve-exam-date");

            Route::get('retrieve-exam-date-session', 'ExaminationController@retrieveExamDateSession')->name("retrieve-exam-date-session");

            Route::post('save-exam-plan-session-date-room', 'ExaminationController@saveExamPlanSessionDateRoom')->name("save-exam-plan-session-date-room");

            Route::get('seat-plan-details/{ex_pl_sess_date_room_id}', 'ExaminationController@seatPlanDetails')->name("seat-plan-details");
            Route::get('print-seat-plan/{ex_pl_sess_date_room_id}', 'ExaminationController@printSeatPlan')->name("print-seat-plan");
            Route::get('print-seat-plan-admit/{ex_pl_sess_date_room_id}', 'ExaminationController@printSeatPlanAdmit')->name("print-seat-plan-admit");

        });

        //payroll
        Route::group(['namespace' => 'Payroll'], function () {

            Route::get('get-advance-payment-month', 'PayrollController@getAdvancePaymentMonth')->name('get-advance-payment-month');

            Route::get('check-advance-payment', 'PayrollController@checkAdvancePayment')->name('check-advance-payment');

            Route::patch('save-pay-advance-payment', 'PayrollController@savePayAdvancePayment')->name('save-pay-advance-payment');

            Route::patch('update-advance-payment-status', 'PayrollController@updateAdvancePaymentStatus')->name('update-advance-payment-status');

            Route::get('get-all-advance-payment', 'PayrollController@getAllAdvancePayment')->name('get-all-advance-payment');

            Route::post('save-new-advance-payment', 'PayrollController@saveNewAdvancePayment')->name('save-new-advance-payment');

            Route::get('my-advance-payment/{id}', 'PayrollController@myAdvancePayment')->name('my-advance-payment');

            Route::post('make-payment', 'PayrollController@makePayment')->name('make-payment');

            Route::get('get-salary-slip-details', 'PayrollController@getSalarySlipDetails')->name('get-salary-slip-details');

            Route::get('get-salary-slip', 'PayrollController@getSalarySlip')->name('get-salary-slip');

            Route::patch('update-custom-salary-template', 'PayrollController@updateCustomSalaryTemplate')->name('update-custom-salary-template');

            Route::get('get-custom-salary-template-details', 'PayrollController@getCustomSalaryTemplateDetails')->name('get-custom-salary-template-details');

            Route::patch('update-emp-salary-template', 'PayrollController@updateEmpSalaryTemplate')->name('update-emp-salary-template');

            Route::get('get-salary-templates', 'PayrollController@getSalaryTemplates')->name('get-salary-templates');

            Route::get('get-salary-details', 'PayrollController@getSalaryDetails')->name('get-salary-details');

            Route::post('update-template', 'PayrollController@updateTemplate')->name('update-template');

            Route::post('save-new-template', 'PayrollController@saveNewTemplate')->name('save-new-template');

            Route::get('get-templates-details', 'PayrollController@getTemplatesDetails')->name('get-templates-details');

            Route::get('get-templates', 'PayrollController@getTemplates')->name('get-templates');

            Route::get('payroll/{any?}', 'PayrollController@payroll')->where('any', '.*')->name('payroll')->middleware('permission:payroll-write');;

            Route::get('get-all-payslip', 'PayrollController@getAllPayslip')->name('get-all-payslip');

            Route::get('get-emp-list', 'PayrollController@getEmpList')->name('get-emp-list');

            Route::post('save-new-review', 'PayrollController@saveNewReview')->name('save-new-review');

            Route::post('emp-make-payment', 'PayrollController@empMakePayment')->name('emp-make-payment');

            Route::get('payrol-home', 'PayrollController@payrolHome')->name('payrol-home');

        });

        //leave
        Route::group(['namespace' => 'Leave'], function () {

            Route::post('assign-leave', 'LeaveController@assignLeave')->name('assign-leave');

            Route::post('save-new-request', 'LeaveController@saveNewRequest')->name('save-new-request');

            Route::get('my-leave/{id}/{type}', 'LeaveController@myLeave')->name('my-leave');

            Route::patch('update-status', 'LeaveController@updateStatus')->name("update-status");
            Route::patch('update-status-student', 'LeaveController@updateStatusStudent')->name("update-status-student");

            Route::get('search-leave-request', 'LeaveController@searchLeaveRequest')->name("search-leave-request");

            Route::get('get-leave-request', 'LeaveController@getLeaveRequest')->name("get-leave-request");

            Route::get('get-leave-history', 'LeaveController@getLeaveHistory')->name("get-leave-history");

            Route::get('get-staff', 'LeaveController@getStaff')->name("get-staff");

            Route::get('get-teacher', 'LeaveController@getTeacher')->name("get-teacher");

            Route::post('update-leave-type', 'LeaveController@updateLeaveType')->name("update-leave-type");

            Route::post('save-leave-type', 'LeaveController@saveLeaveType');

            Route::get('get-single-leave', 'LeaveController@getSingleLeave')->name('get-single-leave');

            Route::get('get-leave', 'LeaveController@getLeave')->name('get-leave');

            //Route::get('leave','LeaveController@leave')->name('leave');

            /*Route::get('leave/{any}',function ($any){
                    return view('leave.leave');
            })->where('any','.*');*/

            Route::get('leave/{any?}', 'LeaveController@leave')->where('any', '.*')->name('leave');

        });

        //notification
        Route::group(['namespace' => 'Notification'], function () {

            Route::patch('readat-notifications', 'NotificationController@readatNotifications')->name("readat-notifications");

            Route::get('all-notificaions', 'NotificationController@allNotificaions')->name("all-notificaions");

            Route::get('retrieve-notifications', 'NotificationController@retrieveNotifications')->name("retrieve-notifications");

            Route::get('notification-templates', 'NotificationController@notificationTemplates')->name("notification-templates");

            Route::patch('update-notification-modules-status', 'NotificationController@updateNotificationModulesStatus')->name("update-notification-modules-status");

            Route::get('get-notification-modules-description', 'NotificationController@getNotificationModulesDescription')->name("get-notification-modules-description");

            Route::post('update-notification-module-description', 'NotificationController@updateNotificationModuleDescription')->name("update-notification-module-description");

            Route::get('notification-module', 'NotificationController@notificationModule')->name("notification-module");

            Route::post('notification-module-enable', 'NotificationController@notificationModuleEnable')->name("notification-module-enable");

            Route::delete('delete-module-notification', 'NotificationController@deleteNoduleNotification')->name("delete-module-notification");

            Route::get('retrieve-module-notification-actions', 'NotificationController@retrieveModuleNotificationActions')->name("retrieve-module-notification-actions");

        });

        //roles & permission
        Route::group(['namespace' => 'RolesPermissions'], function () {

            Route::delete('unblock-permission', 'RolePermissionController@unblockPermission')->name("unblock-permission");

            Route::post('block-permissions', 'RolePermissionController@blockPermissions')->name("block-permissions");

            Route::delete('revoke-role-permission', 'RolePermissionController@revokeRolePermission')->name("revoke-role-permission");

            Route::post('custom-roles-permissions', 'RolePermissionController@customRolesPermissions')->name("custom-roles-permissions");

            Route::get('manage-roles-permissions/{type}/{sId}', 'RolePermissionController@manageRolesPermissions')->name("manage-roles-permissions")->middleware(['permission:roles-permissions-read']);

            Route::delete('delete-role', 'RolePermissionController@deleteRole')->name("delete-role");

            Route::post('save-roles', 'RolePermissionController@saveRoles')->name("save-roles");

            Route::post('assign-role-permissions', 'RolePermissionController@assignRolePermissions')->name("assign-role-permissions");

            Route::get('get-all-permissions', 'RolePermissionController@getAllPermissions')->name("get-all-permissions");

            Route::get('get-my-permissions', 'RolePermissionController@getMyPermissions')->name("get-my-permissions");

            Route::get('roles-permissions', 'RolePermissionController@rolesPermissions')->name("roles-permissions")->middleware(['permission:roles-permissions-read']);

            Route::patch('update-role', 'RolePermissionController@updateRole')->name("update-role")->middleware(['permission:roles-permissions-read']);

        });

        //staff
        Route::group(['namespace' => 'Staff'], function () {

            Route::get('staff-home/{id}', 'StaffController@staffHome')->name("staff-home");

            Route::get('search-staff', 'StaffController@searchStaff')->name("search-staff");

            Route::get('search', 'StaffController@search')->name("search");

            Route::get('/staff-dynamic-fields', 'StaffController@getManageDynamicFields')->name("staff-dynamic-fields");

            Route::get('/display-staff-form', 'StaffController@displayStaffForm')->name("display-staff-form");

            Route::post('save-new-staff', 'StaffController@saveNewStaff')->name("save-new-staff");

            Route::get('staff-applications', 'StaffController@staffApplications')->name("staff-applications");

            Route::get('detail-staff/{id}', 'StaffController@detailStaff')->name("detail-staff");

            Route::put('field-value-update-user', 'StaffController@fieldValueUpdateUser')->name('field-value-update-user');

            Route::post('field-value-update-user-file', 'StaffController@fieldValueUpdateUserFile')->name('field-value-update-user-file');

            Route::post('change-select-box-option-user', 'StaffController@changeSelectBoxOptionUser')->name('change-select-box-option-user');

            Route::post('change-radio-option-user', 'StaffController@changeRadioOptionUser')->name('change-radio-option-user');

            Route::post('change-check-box-option-user', 'StaffController@changeCheckBoxOptionUser')->name('change-check-box-option-user');

            Route::get('user-category', 'StaffController@userCategory')->name('user-category');

            Route::post('save-category-type', 'StaffController@saveCategoryType')->name('save-category-type');

            Route::get('assign-user/{id}/{type}', 'StaffController@assignUser')->name('assign-user');

            Route::post('save-assign-user', 'StaffController@saveAssignUser')->name('save-assign-user');

            Route::get('user-type-access/{id}/{type}', 'StaffController@userTypeAccess')->name('user-type-access');

            Route::post('save-user-type-access', 'StaffController@saveUserTypeAccess')->name('save-user-type-access');

            Route::delete('delete-access-user', 'StaffController@deleteUserTypeAccess')->name('delete-access-user');

            Route::get('categorywise-staff', 'StaffController@categorywiseStaff')->name('categorywise-staff');

            /* start preAdmission */

            /*

            //Pre-Admission-Applications


            //detail-pre-admission
            Route::get('detail-pre-admission/{id}', 'PreAdmissionController@detailPreAdmission')->name("detail-pre-admission");

            //change-application-status
            Route::post('change-application-status/{id}', 'PreAdmissionController@changeApplicationStatus')->name('change-application-status');

            //field-value-update
            Route::put('field-value-update', 'PreAdmissionController@fieldValueUpdate')->name('field-value-update');

            //change-radio-option
            Route::post('change-radio-option', 'PreAdmissionController@changeRadioOption')->name('change-radio-option');

            //change-check-box-option
            Route::post('change-check-box-option', 'PreAdmissionController@changeCheckBoxOption')->name('change-check-box-option');

            //change-select-box-option
            Route::post('change-select-box-option', 'PreAdmissionController@changeSelectBoxOption')->name('change-select-box-option');*/

            /* End pre admission */


//dynamic field part

//map-to-student
            /*Route::put('map-to-student', 'PreAdmissionController@mapToStudent')->name('map-to-student');

            Route::get('/display', 'PreAdmissionController@displayDynamicFields')->name("Display-Pre-Admission");



            Route::post('save-new-dynamic-group', 'PreAdmissionController@saveNewDynamicGroup')->name('save-new-dynamic-group');

            Route::delete('delete-dynamic-group/{id}', 'PreAdmissionController@deleteDynamicGroup')->name('delete-dynamic-group');

            Route::put('dynamic-group-name-change/{id}', 'PreAdmissionController@dynamicGroupNameChange')->name('dynamic-group-name-change');

            Route::put('dynamic-field-type-change/{fid}/{id}', 'PreAdmissionController@dynamicFieldTypeChange')->name('dynamic-field-type-change');

            //delete-dynamic-field
            Route::delete('delete-dynamic-field/{id}', 'PreAdmissionController@deleteDynamicField')->name('delete-dynamic-field');

            //dynamic-label-name-change
            Route::put('dynamic-label-name-change/{id}', 'PreAdmissionController@dynamicLabelNameChange')->name('dynamic-label-name-change');

            //dynamic-options
            Route::put('dynamic-options/{id}', 'PreAdmissionController@dynamicOptions')->name('dynamic-options');

            //save-new-dynamic-field
            Route::post('save-new-dynamic-field/', 'PreAdmissionController@saveNewDynamicField')->name('save-new-dynamic-field');

            //dynamic-validation-type-change
            Route::put('dynamic-validation-type-change', 'PreAdmissionController@dynamicValidationTypeChange')->name('dynamic-validation-type-change');

            //dynamic-rule-type-change
            Route::put('dynamic-rule-type-change', 'PreAdmissionController@dynamicRuleTypeChange')->name('dynamic-rule-type-change');*/


            //sort-dynamic-fields
            /*Route::post('sort-dynamic-fields', 'PreAdmissionController@sortDynamicFields');

            //sort-dynamic-fields1
            Route::post('sort-dynamic-fields1', 'PreAdmissionController@sortDynamicFields1')->name('sort-dynamic-fields1');

            //sort-dynamic-groups
            Route::post('sort-dynamic-groups', 'PreAdmissionController@sortDynamicGroups');

            //sort-dynamic-groups1
            Route::post('sort-dynamic-groups1', 'PreAdmissionController@sortDynamicGroups1')->name('sort-dynamic-groups1');*/

            /* end dynamic field part */

        });

        //id card
        Route::group(['namespace' => 'IdCard'], function () {

            Route::get('getIdResult', 'IdCardController@getIdResult')->name("get-id-result");

            Route::get('display-id-template/{tId}/{sId}', 'IdCardController@displayIdTemplate')->name("display-id-template");

            Route::get('all-template-users/{tId}', 'IdCardController@allTemplateUsers')->name("all-template-users");
            Route::get('all-my-id/{sId}', 'IdCardController@allIdStudents')->name("all-my-id");

            Route::delete('delete-static-element', 'IdCardController@deleteStaticElement')->name("delete-static-element");

            Route::post('add-static-element', 'IdCardController@addStaticElement')->name("add-static-element");

            Route::patch('id-element-static-text', 'IdCardController@idElementStaticText')->name("id-element-static-text");

            Route::get('get-dynamic-fields', 'IdCardController@getDynamicFields')->name("get-dynamic-fields");

            Route::get('get-temp-detail', 'IdCardController@getTempDetail')->name("get-temp-detail");

            Route::patch('update-id-template', 'IdCardController@updateIdTemplate')->name("update-id-template");

            Route::post('save-id-template', 'IdCardController@saveIdTemplate')->name("save-id-template");

            Route::get('all-element', 'IdCardController@allElement')->name("all-element");

            Route::get('drag-resize-element', 'IdCardController@dragResizeElement')->name("drag-resize-element");

            Route::post('add-element', 'IdCardController@addElement')->name("add-element");

            Route::get('edit-id-template/{tid}', 'IdCardController@getEditIdTemplate')->name("edit-id-template");

            Route::get('view-id-template/{tid}', 'IdCardController@getViewIdTemplate')->name("view-id-template");

            Route::get('all-id-templates', 'IdCardController@getAllIdTemplates')->name("all-id-templates");

            Route::get('photo-editor', 'IdCardController@photoEditor')->name("photo-editor");

        });

        //finance
        Route::group(['namespace' => 'Finance'], function () {

            //Route::get('demo-test', 'FeesController@demoTest')->name("demo-test");

            // start finance controller
            Route::get('get-account', 'FinanceController@getAccount')->name("get-account")->middleware('permission:finance-read');

            Route::post('save-account', 'FinanceController@saveAccount')->name("save-account");

            Route::put('update-account', 'FinanceController@updateAccount')->name("update-account");

            Route::delete('delete-finance-account', 'FinanceController@deleteFinanceAccount')->name("delete-finance-account");

            Route::get('payment-details/{accId}/{date?}', 'FinanceController@paymentDetails')->name("payment-details");

            Route::patch('update-online', 'FinanceController@updateOnline')->name("update-online");

            Route::post('create-wallet', 'FinanceController@createWallet')->name("create-wallet");
            Route::post('add-credit-wallet', 'FinanceController@addCreditWallet')->name("add-credit-wallet");
            Route::get('wallet-statement/{login_id}', 'FinanceController@walletStatement')->name("wallet-statement");

            // end finance controller

            // start fees controller

            //fees status
            Route::get('retrieve-invoice-status', 'FeesController@retrieveInvoiceStatus')->name("retrieve-invoice-status");
            //

            Route::get('retrieve-fees-summary', 'FeesController@retrieveFeesSummary')->name("retrieve-fees-summary");
            Route::get('generate-invoice-tot-and-paid', 'FeesController@generateInvoiceTotAndPaid')->name("generate-invoice-tot-and-paid");

            //session fees

            //unpay
            Route::delete('unpay-invoice', 'FeesController@unpayInvoice')->name("unpay-invoice");

            //payment initiate
            Route::get('payments/initiate', 'FeesController@paymentInitiate')->name("payment-initiate");

            /*//payment response s2c
            Route::any('payments/process/s2c', 'FeesController@paymentResponseFromBillDeskByS2C')->name("payment-response-s2c");
            //payment response s2s
            Route::any('payments/process/s2s', 'FeesController@paymentResponseFromBillDeskByS2S')->name("payment-response-s2s");*/

            Route::get('check-payment', 'FeesController@checkPayment')->name("check-payment");

            Route::get('print-invoice/{iid}/{sess_id}', 'FeesController@printInvoice')->name("print-invoice");

            Route::get('download-invoice/{iid}', 'FeesController@downloadInvoice')->name("download-invoice");

            Route::post('grand-invoice-payment', 'FeesController@grandInvoicePayment')->name("grand-invoice-payment");

            Route::get('retrieve-user-due-fees', 'FeesController@retrieveUserDueFees')->name("retrieve-user-due-fees");

            Route::get('retrieve-user-payments', 'FeesController@retrieveUserPayments')->name("retrieve-user-payments");
            Route::get('retrieve-user-payments-sessid/{sess_id}', 'FeesController@retrieveUserPaymentsSessid')->name("retrieve-user-payments-sessid");

            Route::get('collect-fees', 'FeesController@collectFees')->name("collect-fees");

            Route::get('collect-fees-new', 'FeesController@collectFeesNew')->name("collect-fees-new");

            Route::get('retrieve-collect-fees-new-sessid', 'FeesController@retrieveCollectFeesNewSessid')->name("retrieve-collect-fees-new-sessid");

            /*Route::get('search-collect-fees', 'FeesController@searchCollectfees')->name("search-collect-fees");*/

            Route::get('get-session-fees', 'FeesController@getSessionFees')->name("get-session-fees");

            Route::get('get-fees-detail', 'FeesController@getFeesDetail')->name("get-fees-detail");

            Route::get('get-fees-type', 'FeesController@getFeesType')->name("get-fees-type");

            Route::post('save-fees-type', 'FeesController@saveFeesType')->name("save-fees-type");

            Route::delete('delete-fees-type', 'FeesController@deleteFeesType')->name("delete-fees-type");

            Route::patch('update-fees-type', 'FeesController@updateFeesType')->name("update-fees-type");

            Route::get('get-fees', 'FeesController@getFees')->name("get-fees");

            Route::post('save-fees', 'FeesController@saveFees')->name("save-fees");

            Route::get('get-payers', 'FeesController@getPayers')->name("get-payers");

            Route::post('add-payers', 'FeesController@addPayers')->name("add-payers");

            Route::get('view-fees-invoices/{fId}', 'FeesController@viewFeesInvoices')->name("view-fees-invoices");
            Route::get('view-my-fees-invoices/{sId}', 'FeesController@viewMyFeesInvoices')->name("view-my-fees-invoices");

            Route::get('get-invoice-detail', 'FeesController@getInvoiceDetail')->name("get-invoice-detail");

            Route::patch('edit-invoice', 'FeesController@editInvoice')->name("edit-invoice");

            Route::get('get-all-invoice', 'FeesController@getAllInvoice')->name("get-all-invoice");

            Route::patch('update-fees', 'FeesController@updateFees')->name("update-fees");

            Route::post('invoice-payment', 'FeesController@invoicePayment')->name("invoice-payment");

            Route::get('invoice-payment', 'FeesController@getInvoicePaymentDetail')->name("get-invoice-payment-detail");

            Route::get('view-fees-report/{fId}', 'FeesController@viewFeesReport')->name("view-fees-report");

            Route::delete('delete-invoice', 'FeesController@deleteInvoice')->name("delete-invoice");

            Route::get('get-payment-method', 'FeesController@getPaymentMethod')->name("get-payment-method");

            Route::get('reconciliation', 'FeesController@Reconciliation')->name("reconciliation");

            Route::post('submit-reconciliation', 'FeesController@submitReconciliation')->name("submit-reconciliation");

            Route::get('verify-reconciliation', 'FeesController@verifyReconciliation')->name("verify-reconciliation");

            Route::get('collector-collection/{id}', 'FeesController@collectorCollection')->name("collector-collection");

            Route::post('reconciliation-verify', 'FeesController@reconciliationVerify')->name("reconciliation-verify");

            Route::get('finance-dashboard', 'FeesController@financeDashboard')->name("finance-dashboard");

            Route::post('finance-dashboard', 'FeesController@financeDashboardPost')->name("finance-dashboard-post");

            Route::post('finance-dashboard-show-hide/{fees_type}', 'FeesController@financeDashboardShowHide')->name("finance-dashboard-show-hide");

            Route::get('print-multi-invoice/{id}/{sess_id}', 'FeesController@printMultiInvoice')->name("print-multi-invoice");

            Route::get('check-grand-payment', 'FeesController@checkGrandPayment')->name("check-grand-payment");

            Route::delete('unpay-multi-invoice', 'FeesController@unpayMultiInvoice')->name("unpay-multi-invoice");

            Route::get('retrieve-fianance-summary', 'FeesController@retrieveFiananceSummary')->name("retrieve-fianance-summary");

            Route::get('retrieve-finance-summary-totals', 'FeesController@retrieveFinanceSummaryTotals')->name("retrieve-finance-summary-totals");

            Route::delete('delete-finance-fees', 'FeesController@deleteFinanceFees')->name("delete-finance-fees");

            Route::post('save-fees-discount', 'FeesController@saveFeesDiscount')->name("save-fees-discount");

            Route::get('get-fees-discount', 'FeesController@getFeesDiscount')->name("get-fees-discount");

            Route::get('assign-student-discount', 'FeesController@assignStudentDiscount')->name("assign-student-discount");

            Route::get('show-discount-students', 'FeesController@showDiscountStudents')->name("show-discount-students");

            Route::post('save-discount-students', 'FeesController@saveDiscountStudents')->name("save-discount-students");

            Route::delete('delete-fees-discount', 'FeesController@deleteFeesDiscount')->name("delete-fees-discount");

            Route::get('get-fees-discount-details', 'FeesController@getFeesDiscountDetails')->name("get-fees-discount-details");

            Route::patch('update-fees-discount', 'FeesController@updateFeesDiscount')->name("update-fees-discount");

            Route::get('print-transport-fees/{month}/{amount}/{unique_id}', 'FeesController@printTransportFees')->name("print-transport-fees");

            Route::get('fees-export', 'FeesController@exportFees')->name("fees-export");
            Route::get('fees-sample', 'FeesController@exportSample')->name("fees-sample");
            Route::post('fees-import', 'FeesController@importFees')->name("fees-import");
            Route::get('fees-invoice-export/{fees_id}', 'FeesController@exportFeesInvoice')->name("fees-invoice-export");
            Route::get('fees-invoice-sample/{fees_id}', 'FeesController@exportSampleInvoice')->name("fees-invoice-sample");
            Route::post('fees-invoice-import/{fees_id}', 'FeesController@importFeesInvoice')->name("fees-invoice-import");


            Route::patch('update-finance-module-account-fees', 'FeesController@updateFinanceModuleAccountFees')->name("update-finance-module-account-fees");

            Route::delete('delete-all-invoices', 'FeesController@deleteAllInvoices')->name("delete-all-invoices");

            Route::post('save-late-fine', 'FeesController@saveLateFine')->name("save-late-fine");

            Route::delete('delete-fine', 'FeesController@deleteFine')->name("delete-fine");

            Route::get('get-fees-account-fine-detail', 'FeesController@getFeesAccountFineDetail')->name("get-fees-account-fine-detail");

            Route::patch('update-fees-account-late-fine', 'FeesController@updateFeesAccountLateFine')->name("update-fees-account-late-fine");

            Route::get('all-invoice-late-fine', 'FeesController@allInvoiceLateFine')->name("all-invoice-late-fine");

            Route::get('single-invoice-late-fine/{invoice_id}', 'FeesController@singleInvoiceLateFine')->name("single-invoice-late-fine");

            Route::get('all-fees', 'FeesController@allFees')->name("all-fees");

            Route::post('generate-transport-fees', 'FeesController@generateTransportFees')->name("generate-transport-fees");

            Route::put('module-account-value-update', 'FeesController@moduleAccountValueUpdate')->name("module-account-value-update");

            Route::get('delete-invoice-payment', 'FeesController@deleteInvoicePayment')->name("delete-invoice-payment");

            /* Route::get('search-discount-students', 'FeesController@searchDiscountStudents')->name("search-discount-students");*/

            Route::get('retrieve-discount-student', 'FeesController@retrieveDiscountStudents')->name("retrieve-discount-student");

            Route::get('check-finance-transaction-id', 'FeesController@checkFinanceTransactionId')->name("check-finance-transaction-id");

            Route::get('check-invoice-fine', 'FeesController@checkInvoiceFine')->name("check-invoice-fine");

            Route::get('add-invoice-fine-item', 'FeesController@addInvoiceFineItem')->name("add-invoice-fine-item");

            Route::get('retrieve-payment-method', 'FeesController@retrievePaymentMethod')->name("retrieve-payment-method");

            Route::post('transfer-payment', 'FeesController@transferPayment')->name("transfer-payment");

            Route::get('Class-Section-fees', 'FeesController@ClassSectionFees')->name("Class-Section-fees");

            Route::post('retrieve-Class-Section-fees', 'FeesController@retrieveClassSectionFees')->name("retrieve-Class-Section-fees");

            Route::delete('fee-range-delete', 'FeesController@ReeRangeDelete')->name("fee-range-delete");

            Route::post('fee-payment-import', 'FeesController@FeesPaymentImport')->name("fee-payment-import");

            Route::post('save-payment-gateway', 'FeesController@savePaymentGateway')->name("save-payment-gateway");

            Route::post('add-discount', 'FeesController@addDiscount')->name("add-discount");

            Route::post('regenerate-all-invoices', 'FeesController@RegenerateAllInvoices')->name("regenerate-all-invoices");

            Route::post('regenerate-all-invoices-single', 'FeesController@RegenerateAllInvoicesSingle')->name("regenerate-all-invoices-single");

            Route::patch('save-invoice_group', 'FeesController@saveInvoiceGroup')->name("save-invoice_group");

            Route::get('page-downoad/{iid}/{sess_id}', 'FeesController@PageDownoad')->name("page-downoad");

            Route::delete('delete-fees-payers', 'FeesController@deleteFeesPayers')->name("delete-fees-payers");

            Route::post('delete-all-invoices-single', 'FeesController@deleteAllInvoicesSingle')->name("delete-all-invoices-single");

            Route::get('all-invoice-paid-unpaid', 'FeesController@allInvoicePaidUnpaid')->name("all-invoice-paid-unpaid");

            Route::get('retrieve-all-invoice-paid-unpaid', 'FeesController@retrieveAllInvoicePaidUnpaid')->name("retrieve-all-invoice-paid-unpaid");

            Route::get('view-discount-student/{disId}', 'FeesController@viewDiscountStudent')->name("view-discount-student");

            Route::post('send-date-range', 'FeesController@sendDateRange')->name("send-date-range");

            // end fees controller

        });

        //certificate
        Route::group(['namespace' => 'Certificate'], function () {

            Route::get('get-student-dynamic-fields', 'CertificateController@getStudentDynamicFields')->name("get-student-dynamic-fields");

            Route::get('view-transcript/{sid}/{tid}', 'CertificateController@viewTranscript')->name("view-transcript");

            Route::get('my-transcripts/{sid}', 'CertificateController@myTranscripts')->name("my-transcripts");

            Route::get('download-certificate/{cid}', 'CertificateController@downloadCertificate')->name("download-certificate");

            Route::get('view-certificate/{cid}', 'CertificateController@viewCertificate')->name("view-certificate");

            Route::get('my-certificates/{sid}', 'CertificateController@myCertificates')->name("my-certificates");

            Route::get('preview-certificate', 'CertificateController@previewCertificate')->name("preview-certificate");

            Route::post('save-background-image', 'CertificateController@saveBackgroundImage')->name("save-background-image");

            Route::get('certificate-background-image', 'CertificateController@certificateBackgroundImage')->name("certificate-background-image");

            Route::get('display-server-image', 'CertificateController@displayServerImage')->name("display-server-image");

            Route::post('send-to-server-image', 'CertificateController@sendToServerImage')->name("send-to-server-image");

            Route::get('detail-template/{tid}', 'CertificateController@detailTemplate')->name("detail-template");

            Route::get('all-templates', 'CertificateController@allTemplates')->name("all-templates");

            Route::post('save-doc-template', 'CertificateController@saveDocTemplate')->name("save-doc-template");

            Route::get('custom-template', 'CertificateController@customTemplate')->name("custom-template");

            Route::get('all-id-templates-certificates', 'CertificateController@getAllIdTemplatesCertificates')->name("all-id-templates-certificates");

            Route::get('all-templates-users-certificates/{tId}', 'CertificateController@allTemplateUsersCertificate')->name("all-templates-users-certificates");
            Route::get('display-id-template-certificate/{tId}/{sId}', 'CertificateController@displayIdTemplateCertificate')->name("display-id-template-certificate");
        });

        //badges
        Route::group(['namespace' => 'Badges'], function () {

            Route::put('assign-badge-criteria', 'BadgesController@assignBadgeCriteria')->name("assign-badge-criteria");

            Route::post('save-badge', 'BadgesController@saveBadge')->name("save-badge");

            Route::get('badgesIndex/{type?}', 'BadgesController@badgesIndex')->name("badges-index")->middleware('permission:badges-read');

            Route::put('update-badge', 'BadgesController@updateBadge')->name("update-badge");

            Route::delete('delete-badge', 'BadgesController@deleteBadge')->name("delete-badge");

            Route::get('badge-detail/{tid}', 'BadgesController@badgeDetail')->name("badge-detail");

            Route::get('badge-section-students/{sid}/{tid}', 'BadgesController@badgeSectionStudents')->name("badge-section-students");

            Route::get('badge-assign', 'BadgesController@badgeAssign')->name("badge-assign");

            Route::get('search-students', 'BadgesController@searchStudents')->name("search-students");

            Route::get('badge-search-student/{tid}', 'BadgesController@searchStudent')->name("badge-search-student");
        });

        //assessment & grading
        Route::group(['namespace' => 'AssessmentGradings'], function () {

            Route::get('get-transcript-score-format', 'TranscriptController@getTranscriptScoreFormat')->name("get-transcript-score-format");

            Route::put('update-transcript', 'TranscriptController@updateTranscript')->name("update-transcript");

            Route::get('print-transcript-details', 'TranscriptController@printTranscriptDetails')->name("print-transcript-details");

            Route::get('get-transcript-details', 'TranscriptController@getTranscriptDetails')->name("get-transcript-details");

            Route::post('save-custom-transcript', 'TranscriptController@saveCustomTranscript')->name("save-custom-transcript");

            Route::get('transcript-template2', 'TranscriptController@transcriptTemplate2')->name("transcript-template2");

            Route::get('transcript-template', 'TranscriptController@transcriptTemplate')->name("transcript-template");

            Route::get('transcript', 'TranscriptController@indexTranscript')->name("transcript")->middleware('permission:transcript-read');

        });

        //lms
        Route::group(['namespace' => 'LMS'], function () {

            Route::get('export_question_bank', 'LMSController@ExportQuestionBankQuestion')->name('export_question_bank');
            Route::post('import_question_bank', 'LMSController@ImportQuestionBankQuestion')->name('import_question_bank');
            Route::get('download_excel_file', 'LMSController@DownloadExcelFile')->name('download_excel_file');

            //Route::post('link-to-gradebook/qid', 'LMSController@linkToGradebook')->name("link-to-gradebook");

            Route::put('update-section-online-class-link', 'LMSController@updateSectionOnlineClassLink')->name("update-section-online-class-link");

            Route::get('section-link/{cid}', 'LMSController@sectionLink')->name("section-link");

            Route::get('section-links', 'LMSController@sectionLinks')->name("section-links");

            Route::patch('update-subject-image', 'LMSController@updateSubjectImage')->name("update-subject-image");

            Route::get('view-lms-media/{sid}/{type}/{type_id}/{cid}/{secId?}', 'LMSController@viewlmsMedia')->name("view-lms-media");

            Route::post('link-assignment-assessment', 'LMSController@linkAssignmentAssessment')->name("link-assignment-assessment");

            Route::post('link-workshop-assessment', 'LMSController@linkWorkshopAssessment')->name("link-workshop-assessment");

            Route::post('link-quiz-assessment', 'LMSController@linkQuizAssessment')->name("link-quiz-assessment");

            Route::delete('delete-workshop', 'LMSController@deleteWorkshop')->name("delete-workshop");

            Route::post('update-lms-workshop-score', 'LMSController@updateWorkshopScore')->name("update-lms-workshop-score");

            Route::get('attempt-workshop-view-admin/{workshopId}/{studentId}', 'LMSController@attemptWorkshopViewAdmin')->name("attempt-workshop-view-admin");

            Route::get('result-lms-workshop/{workshopId}', 'LMSController@resultWorkshop')->name("result-lms-workshop");

            Route::post('update-lms-work-status', 'LMSController@updateWorkStatus')->name("update-lms-work-status");

            Route::post('student-attempt-workshop', 'LMSController@studentAttemptWorkshop')->name("student-attempt-workshop");

            Route::get('attempt-lms-workshop/{workshopId}', 'LMSController@attemptWorkshop')->name("attempt-lms-workshop");

            Route::post('update-workshop', 'LMSController@updateWorkshop')->name("update-workshop");

            Route::post('save-workshop', 'LMSController@saveWorkshop')->name("save-workshop");

            Route::post('update-lms-assignment-score', 'LMSController@updateAssignmentScore')->name("update-lms-assignment-score");

            Route::get('attempt-assignment-view-admin/{assignmentId}/{studentId}', 'LMSController@attemptAssignmentViewAdmin')->name("attempt-assignment-view-admin");

            Route::get('result-lms-assignment/{assignmentId}/{section_id}', 'LMSController@resultAssignment')->name("result-lms-assignment");

            Route::post('student-attempt-assignment', 'LMSController@studentAttemptAssignment')->name("student-attempt-assignment");

            Route::post('update-lms-assignment-status', 'LMSController@updateAssignmentStatus')->name("update-lms-assignment-status");

            Route::get('attempt-lms-assignment/{assignmentId}', 'LMSController@attemptAssignment')->name("attempt-lms-assignment");

            Route::delete('delete-assignment', 'LMSController@deleteAssignment')->name("delete-assignment");

            Route::post('update-assignment', 'LMSController@updateAssignment')->name("update-assignment");

            Route::post('save-assignment', 'LMSController@saveAssignment')->name("save-assignment");

            Route::delete('delete-quiz', 'LMSController@deleteQuiz')->name("delete-quiz");

            Route::post('update-quiz-score', 'LMSController@updateQuizScore')->name("update-quiz-score");

            Route::get('quiz-result/{quizId}', 'LMSController@quizResult')->name("quiz-result");

            Route::post('update-quiz-status', 'LMSController@updateQuizStatus')->name("update-quiz-status");

            Route::get('attempt-quiz-view-admin/{quizId}/{studentId}', 'LMSController@attemptQuizViewAdmin')->name("attempt-quiz-view-admin");

            Route::get('attempt-quiz-view/{quizId}/{studentId}', 'LMSController@attemptQuizView')->name("attempt-quiz-view");

            Route::post('submit-quiz', 'LMSController@submitQuiz')->name("submit-quiz");

            Route::get('attempt-quiz-test/{quizId}', 'LMSController@attemptQuizTest')->name("attempt-quiz-test");

            Route::post('save-quiz-questions', 'LMSController@saveQuizQuestions')->name("save-quiz-questions");

            Route::get('generate-random-question/{quizId}', 'LMSController@generateRandomQuestion')->name("generate-random-question");

            Route::delete('delete-quiz-qn-distribution', 'LMSController@deleteQuizQnDistribution')->name("delete-quiz-qn-distribution");

            Route::post('update-quiz', 'LMSController@updateQuiz')->name("update-quiz");

            Route::post('save-new-quiz', 'LMSController@saveNewQuiz')->name("save-new-quiz");

            Route::delete('delete-lms-post', 'LMSController@deleteLMSPost')->name("delete-lms-post");

            Route::delete('delete-lms-post-comment', 'LMSController@deleteLMSPostComment')->name("delete-lms-post-comment");

            Route::post('save-lms-post-comment', 'LMSController@saveLMSPostComment')->name("save-lms-post-comment");

            Route::post('save-new-post', 'LMSController@saveNewPost')->name("save-new-post");

            Route::delete('delete-lms-answer', 'LMSController@deleteLMSAnswer')->name("delete-lms-answer");

            Route::post('update-question', 'LMSController@updateQuestion')->name("update-question");

            Route::delete('delete-lms-question-bank-question', 'LMSController@deleteLMSQuestionBankQuestion')->name("delete-lms-question-bank-question");

            Route::post('save-lms-question', 'LMSController@saveLMSQuestion')->name("save-lms-question");

            Route::put('update-lms-question-bank-category', 'LMSController@updateLMSQuestionBankCategory')->name("update-lms-question-bank-category");

            Route::get('retrieve-lms-question-bank-category-details', 'LMSController@retrieveLMSQuestionBankCategoryDetails')->name("retrieve-lms-question-bank-category-details");

            Route::delete('delete-lms-question-bank-category', 'LMSController@deleteLMSQuestionBankCategory')->name("delete-lms-question-bank-category");

            Route::post('save-lms-question-bank-category', 'LMSController@saveLMSQuestionBankCategory')->name("save-lms-question-bank-category");

            Route::get('question-bank/{subId}/{cid}', 'LMSController@questionBank')->name("question-bank");

            Route::post('update-lecture-status', 'LMSController@updateLectureStatus')->name("update-lecture-status");

            Route::delete('delete-lms-lecture-video', 'LMSController@deleteLMSLectureVideo')->name("delete-lms-lecture-video");

            Route::delete('delete-lms-lecture-audio', 'LMSController@deleteLMSLectureAudio')->name("delete-lms-lecture-audio");

            Route::delete('delete-lms-lecture-presentation', 'LMSController@deleteLMSLecturePresentation')->name("delete-lms-lecture-presentation");

            Route::post('lms-save-lecture-audio', 'LMSController@lmsSaveLectureAudio')->name("lms-save-lecture-audio");

            Route::post('lms-save-lecture-video', 'LMSController@lmsSaveLectureVideo')->name("lms-save-lecture-video");

            Route::post('lms-save-lecture-presentation', 'LMSController@lmsSaveLecturePresentation')->name("lms-save-lecture-presentation");

            Route::delete('delete-lms-lecture-doc', 'LMSController@deleteLMSLectureDoc')->name("delete-lms-lecture-doc");

            Route::post('lms-save-lecture-document', 'LMSController@lmsSaveLectureDocument')->name("lms-save-lecture-document");

            Route::delete('delete-lms-lecture-text', 'LMSController@deleteLMSLectureText')->name("delete-lms-lecture-text");

            Route::post('lms-update-lecture-text', 'LMSController@lmsUpdateLectureText')->name("lms-update-lecture-text");

            Route::get('retrieve-lms-lecture-text-detail', 'LMSController@retrieveLMSLectureTextDetail')->name("retrieve-lms-lecture-text-detail");

            Route::post('lms-save-lecture-text', 'LMSController@lmsSaveLectureText')->name("lms-save-lecture-text");

            Route::delete('delete-lms-section', 'LMSController@deleteLMSSection')->name("delete-lms-section");

            Route::delete('delete-lms-lecture', 'LMSController@deleteLMSLecture')->name("delete-lms-lecture");

            Route::get('retrieve-lms-lecture-detail', 'LMSController@retrieveLMSLectureDetail')->name("retrieve-lms-lecture-detail");

            Route::get('retrieve-lms-section-detail', 'LMSController@retrieveLMSSectionDetail')->name("retrieve-lms-section-detail");

            Route::post('lms-update-lecture', 'LMSController@lmsUpdateLecture')->name("lms-update-lecture");

            Route::post('lms-update-section', 'LMSController@lmsUpdateSection')->name("lms-update-section");

            Route::post('lms-save-lecture', 'LMSController@lmsSaveLecture')->name("lms-save-lecture");

            Route::post('lms-save-section', 'LMSController@lmsSaveSection')->name("lms-save-section");

            Route::get('lms-dashboard', 'LMSController@lmsDashboard')->name("lms-dashboard");

            Route::post('lms-dashboard', 'LMSController@retrieveSubjects')->name("lms-dashboard");

            Route::get('lms-dashboard-subjects', 'LMSController@lmsDashboardSubjects')->name("lms-dashboard-subjects");

            Route::get('lms-subject-view/{sid}/{cid}/{secId?}', 'LMSController@lmsSubjectView')->name("lms-subject-view");
            Route::get('lms-discussion/{sid}/{cid}/{secId?}', 'LMSController@lmsDiscussion')->name("lms-discussion");
            Route::get('lms-assignment/{sid}/{cid}/{secId?}', 'LMSController@lmsAssignment')->name("lms-assignment");
            Route::get('lms-homework/{sid}/{cid}/{secId?}', 'LMSController@lmsHomework')->name("lms-homework");
            Route::get('lms-quiz/{sid}/{cid}/{secId?}', 'LMSController@lmsQuiz')->name("lms-quiz");
            Route::get('lms-workshop/{sid}/{cid}/{secId?}', 'LMSController@lmsWorkshop')->name("lms-workshop");
            Route::get('lms-student/{sid}/{cid}/{secId?}', 'LMSController@lmsStudent')->name("lms-student");
            Route::post('lms-save-complete-date', 'LMSController@lmsSaveCompleteDate')->name("lms-save-complete-date");
            Route::post('lms-save-schedule-date', 'LMSController@lmsSaveScheduleDate')->name("lms-save-schedule-date");
            Route::post('lms-save-lecture-schedule-date', 'LMSController@lmsSaveLectureScheduleDate')->name("lms-save-lecture-schedule-date");
            Route::post('lms-save-lecture-complete-date', 'LMSController@lmsSaveLectureCompleteDate')->name("lms-save-lecture-complete-date");
            Route::get('lesson-planner/{sid}/{cid}/{secId?}', 'LMSController@lmsLessonPlanner')->name("lesson-planner");
            Route::get('submit-lesson-planner', 'LMSController@SubmitlmsLessonPlanner')->name("submit-lesson-planner");

            Route::post('save-assignment-points-gradebook/{assignmentId}/{secId}', 'LMSController@saveAssignmentPointsGradebook')->name("save-assignment-points-gradebook");
        });

        //asset
        Route::group(['namespace' => 'Asset'], function () {
            Route::get('asset-search-students', 'AssetController@searchStudents')->name("asset-search-students");
            Route::get('asset-search-teachers', 'AssetController@searchTeachers')->name("asset-search-teachers");
            Route::get('asset-search-staffs', 'AssetController@searchStaffs')->name("asset-search-staffs");
            Route::get('asset-copies/{assetId}', 'AssetController@assetCopies')->name("asset-copies");
            Route::get('asset-purchase-copies/{assetPurchaseId}', 'AssetController@assetPurchaseCopies')->name("asset-purchase-copies");
            Route::post('asset-print-barcode', 'AssetController@printBarcode')->name("asset-print-barcode");

            Route::get('asset-location-category', 'AssetController@assetLocationCategory')->name("asset-location-category");

            Route::post('save-asset-location', 'AssetController@saveAssetLocation')->name("save-asset-location");

            Route::delete('delete-asset-location', 'AssetController@deleteAssetLocation')->name("delete-asset-location");

            Route::get('retrieve-asset-location', 'AssetController@retrieveAssetLocation')->name("retrieve-asset-location");

            Route::post('update-asset-location', 'AssetController@updateAssetLocation')->name("update-asset-location");

            Route::post('save-asset-category', 'AssetController@saveAssetCategory')->name("save-asset-category");

            Route::delete('delete-asset-category', 'AssetController@deleteAssetCategory')->name("delete-asset-category");

            Route::get('retrieve-asset-category', 'AssetController@retrieveAssetCategory')->name("retrieve-asset-category");

            Route::post('update-asset-category', 'AssetController@updateAssetCategory')->name("update-asset-category");

            Route::get('view-vendor', 'AssetController@vendor')->name("vendor");

            Route::post('save-vendor', 'AssetController@saveVendor')->name("save-vendor");

            Route::delete('delete-vendor', 'AssetController@deleteVendor')->name("delete-vendor");

            Route::get('retrieve-vendor', 'AssetController@retrieveVendor')->name("retrieve-vendor");

            Route::post('update-vendor', 'AssetController@updateVendor')->name("update-vendor");

            Route::get('view-assets', 'AssetController@assets')->name("view-assets");

            Route::post('save-asset', 'AssetController@saveAsset')->name("save-asset");

            Route::delete('delete-asset', 'AssetController@deleteAsset')->name("delete-asset");

            Route::get('retrieve-asset', 'AssetController@retrieveAsset')->name("retrieve-asset");

            Route::post('update-asset', 'AssetController@updateAsset')->name("update-asset");

            Route::get('asset-purchase', 'AssetController@assetPurchase')->name("asset-purchase");

            Route::post('save-asset-purchase', 'AssetController@saveAssetPurchase')->name("save-asset-purchase");

            Route::delete('delete-asset-purchase', 'AssetController@deleteAssetPurchase')->name("delete-asset-purchase");

            Route::get('retrieve-asset-purchase', 'AssetController@retrieveAssetPurchase')->name("retrieve-asset-purchase");

            Route::post('update-asset-purchase', 'AssetController@updateAssetPurchase')->name("update-asset-purchase");

            Route::get('my-asset-assignment/{sId}', 'AssetController@assetUserAssignment')->name("my-asset-assignment");

            Route::get('asset-assignment', 'AssetController@assetAssignment')->name("asset-assignment");

            Route::get('retrieve-assets', 'AssetController@retrieveAssets')->name("retrieve-assets");

            Route::get('retrieve-assets-qty', 'AssetController@retrieveAssetsQty')->name("retrieve-assets-qty");

            Route::post('save-asset-assignment', 'AssetController@saveAssetAssignment')->name("save-asset-assignment");

            Route::put('return-asset-assignment', 'AssetController@returnAssetAssignment')->name("return-asset-assignment");

            Route::delete('delete-asset-assignment', 'AssetController@deleteAssetAssignment')->name("delete-asset-assignment");

        });

        //transport
        Route::group(['namespace' => 'Transport'], function () {

            Route::get('driver', 'TransportController@driver')->name("driver");

            Route::post('save-driver', 'TransportController@saveDriver')->name("save-driver");

            Route::delete('delete-driver', 'TransportController@deleteDriver')->name("delete-driver");

            Route::post('update-driver/{id}', 'TransportController@updateDriver')->name("update-driver");

            Route::get('road-routes', 'TransportController@roadRoutes')->name("road-routes");

            Route::post('save-vehicle-route', 'TransportController@saveVehicleRoute')->name("save-vehicle-route");

            Route::delete('delete-bus-route', 'TransportController@deleteBusRoute')->name("delete-bus-route");

            Route::get('retrieve-bus-route', 'TransportController@retrieveBusRoute')->name("retrieve-bus-route");

            Route::delete('delete-bus-route-stoppage', 'TransportController@deleteBusRouteStoppage')->name("delete-bus-route-stoppage");

            Route::post('update-bus-route-and-stoppage', 'TransportController@updateBusRouteAndStoppage')->name("update-bus-route-and-stoppage");

            Route::get('vehicles', 'TransportController@vehicles')->name("vehicles");

            Route::post('save-vehicle', 'TransportController@saveVehicle')->name("save-vehicle");

            Route::delete('delete-vehicle', 'TransportController@deleteVehicle')->name("delete-vehicle");

            Route::get('retrieve-bus-detail', 'TransportController@retrieveBusDetail')->name("retrieve-bus-detail");

            Route::post('update-vehicle-detail', 'TransportController@updateVehicleDetail')->name("update-vehicle-detail");

            Route::post('assign-driver', 'TransportController@assignDriver')->name("assign-driver");

            Route::delete('unallocate-bus-driver', 'TransportController@unallocateBusDriver')->name("unallocate-bus-driver");

            Route::delete('unallocate-bus-route', 'TransportController@unallocateBusRoute')->name("unallocate-bus-route");

            Route::post('assign-bus-route', 'TransportController@assignBusRoute')->name("assign-bus-route");

            Route::get('student-bus-stoppage', 'TransportController@studentBusStoppage')->name("student-bus-stoppage");

            Route::post('get-students', 'TransportController@getStudents')->name("get-students");

            Route::get('get-students', 'TransportController@studentBusStoppage')->name("get-students");

            Route::post('allocate-stoppage', 'TransportController@allocateStoppage')->name("allocate-stoppage");

            Route::get('student-bus-allocation', 'TransportController@studentBusAllocation')->name("student-bus-allocation");

            Route::post('get-students-bus', 'TransportController@getStudentsBus')->name("get-students-bus");

            Route::get('get-students-bus', 'TransportController@studentBusAllocation')->name("get-students-bus");

            Route::post('allocate-bus', 'TransportController@allocateBus')->name("allocate-bus");

            Route::get('pay-bus-fare', 'TransportController@payBusFare')->name("pay-bus-fare");

            Route::post('get-students-bus-fare', 'TransportController@getStudentsBusFare')->name("get-students-bus-fare");

            Route::get('get-students-bus-fare', 'TransportController@payBusFare')->name("get-students-bus-fare");

            Route::post('pay-bus-route-fare', 'TransportController@payBusRouteFare')->name("pay-bus-route-fare");

            Route::get('student-transport-fee/{id}', 'TransportController@studentTransportFee')->name("student-transport-fee");

            Route::post('pay-all-bus-fees/{sid}', 'TransportController@payAllBusFees')->name("pay-all-bus-fees");

            /*  Route::get('search-assign-student-stoppage', 'TransportController@searchAssignStudentStoppage')->name("search-assign-student-stoppage");*/

            Route::get('search-assign-student-stoppages', 'TransportController@searchAssignStudentStoppages')->name("search-assign-student-stoppages");

            Route::patch('unassign-bus-stoppage', 'TransportController@unassignBusStoppage')->name("unassign-bus-stoppage");
        });

        //visitor
        Route::group(['namespace' => 'Visitor'], function () {

            Route::get('enquiry-detail', 'VisitorController@enquiryDetail')->name("enquiry-detail");

            Route::post('save-enquiry', 'VisitorController@saveEnquiry')->name("save-enquiry");

            Route::get('manage-enquiry', 'VisitorController@manageEnquiry')->name("manage-enquiry");

            Route::get('postal-detail', 'VisitorController@postalDetail')->name("postal-detail");

            Route::get('my-postal/{type_id}/{type}', 'VisitorController@myPostal')->name("my-postal");

            Route::post('postal-save', 'VisitorController@postalSave')->name("postal-save");

            Route::get('manage-postal', 'VisitorController@managePostal')->name("manage-postal");

            Route::patch('approve-visitor', 'VisitorController@approveVisitor')->name("approve-visitor");

            Route::get('notify', 'VisitorController@notify')->name("notify");

            Route::get('my-visitor/{type_id}/{type}', 'VisitorController@myVisitor')->name("my-visitor");

            Route::get('manage-visitor', 'VisitorController@manageVisitor')->name("manage-visitor");

            Route::post('save-new-visitor', 'VisitorController@saveNewVisitor')->name("save-new-visitor");

            Route::post('visitor-check-out/{id}', 'VisitorController@visitorCheckOut')->name("visitor-check-out");

            Route::get('visitor-detail', 'VisitorController@visitorDetail')->name("visitor-detail");

            Route::delete('delete-visitor', 'VisitorController@deleteVisitor')->name("delete-visitor");

        });

        //school structure
        Route::group(['namespace' => 'SchoolStructure'], function () {

            Route::delete('delete-room-ui', 'SchoolStructureController@deleteRoomUI')->name("delete-room-ui");

            Route::patch('id-room-ui-text', 'SchoolStructureController@idRoomUIText')->name("id-room-ui-text");

            /*Route::patch('id-room-ui-text', 'SchoolStructureController@idRoomUIText')->name("id-room-ui-text");*/

            Route::post('add-room-ui', 'SchoolStructureController@addRoomUI')->name("add-room-ui");

            Route::get('drag-resize-room', 'SchoolStructureController@dragResizeRoom')->name("drag-resize-room");

            Route::get('all-floor-room', 'SchoolStructureController@allFloorRoom')->name("all-floor-room");

            Route::get('school-room-ui/{fid}', 'SchoolStructureController@schoolRoomUI')->name("school-room-ui");

            Route::get('school-structure-ui/{bid?}', 'SchoolStructureController@schoolStructureUI')->name("school-structure-ui");

            Route::get('school-structure-blocks', 'SchoolStructureController@schoolStructureBlocks')->name("school-structure-blocks");

            Route::get('school-structure', 'SchoolStructureController@schoolStructure')->name("school-structure");

            Route::post('save-new-school-block', 'SchoolStructureController@saveNewSchoolBlock')->name("save-new-school-block");

            Route::post('save-new-school-floor', 'SchoolStructureController@saveNewSchoolFloor')->name("save-new-school-floor");

            Route::post('save-new-school-room-type', 'SchoolStructureController@saveNewSchoolRoomType')->name("save-new-school-room-type");

            Route::delete('delete-school-block', 'SchoolStructureController@deleteSchoolBlock')->name("delete-school-block");

            Route::delete('delete-school-room-type', 'SchoolStructureController@deleteSchoolRoomType')->name("delete-school-room-type");

            Route::delete('delete-school-block-floor', 'SchoolStructureController@deleteSchoolBlockFloor')->name("delete-school-block-floor");

            Route::post('save-new-school-room', 'SchoolStructureController@saveNewSchoolRoom')->name("save-new-school-room");

            Route::get('retrieve-school-floors', 'SchoolStructureController@retrieveSchoolFloors')->name("retrieve-school-floors");

            Route::delete('delete-school-room', 'SchoolStructureController@deleteSchoolRoom')->name("delete-school-room");

            Route::get('school-room-details', 'SchoolStructureController@schoolRoomDetails')->name("school-room-details");

            Route::get('view-school-room-details', 'SchoolStructureController@schoolRoomDetailsView')->name("view-school-room-details");

            Route::post('update-school-room', 'SchoolStructureController@updateSchoolRoom')->name("update-school-room");

        });

        //hostel
        Route::group(['namespace' => 'Hostel'], function () {

            Route::get('hostel', 'HostelController@hostel')->name("hostel");

            Route::get('hostel-room-type', 'HostelController@hostelRoomType')->name("hostel-room-type");

            //savenew hostel
            Route::post('save-hostel', 'HostelController@saveHostel')->name("save-hostel");

            //delete a hostel
            Route::delete('delete-hostel', 'HostelController@deleteHostel')->name("delete-hostel");

            //
            Route::get('edit-hostel', 'HostelController@editHostel')->name("edit-hostel");

            Route::post('update-hostel', 'HostelController@updateHostel')->name("update-hostel");

            Route::post('save-roomtype', 'HostelController@saveRoomType')->name("save-roomtype");

            Route::patch('update-roomtype', 'HostelController@updateRoomType')->name("update-roomtype");

            Route::delete('delete-roomtype', 'HostelController@deleteRoomType')->name("delete-roomtype");

            Route::get('hostel-room', 'HostelController@hostelRoom')->name("hostel-room");

            Route::post('save-hostel-room', 'HostelController@saveHostelRoom')->name("save-hostel-room");

            Route::delete('delete-hostelroom', 'HostelController@deleteHostelRoom')->name("delete-hostelroom");

            Route::put('edit-hostelroom', 'HostelController@editHostelRoom')->name("edit-hostelroom");

            Route::post('update-hostel-room', 'HostelController@updateHostelRoom')->name("update-hostel-room");

            //start hostel room allocation
            Route::get('hostel-room-allocation', 'HostelController@hostelRoomAllocation')->name("hostel-room-allocation");

            Route::post('retrieve-all-students', 'HostelController@retrieveAllStudents')->name("retrieve-all-students");

            Route::get('retrieve-all-students', 'HostelController@hostelRoomAllocation')->name("retrieve-all-students");
            //end hostel room allocation

            Route::get('retrieve-hostel-room', 'HostelController@retrieveHostelRoom')->name("retrieve-hostel-room");

            //retrieve-hostel-room-capacity-and-remaining-capacity
            Route::get('retrieve-hostel-room-capacity-and-remaining-capacity', 'HostelController@retrieveHostelRoomCapacityAndRemainingCapacity')->name("retrieve-hostel-room-capacity-and-remaining-capacity");

            //allocate-hostel-room
            Route::post('allocate-hostel-room', 'HostelController@allocateHostelRoom')->name("allocate-hostel-room");

            Route::post('update-allocated-hostel-room', 'HostelController@updateAllocatedHostelRoom')->name("update-allocated-hostel-room");

            Route::get('edit-hostel-room-allocation', 'HostelController@editHostelRoomAllocation')->name("edit-hostel-room-allocation");

            Route::get('single-student-hostel/{id}', 'HostelController@singleStudentHostel')->name("single-student-hostel");

            Route::post('update-hostel-room-price/', 'HostelController@updateHostelRoomPrice')->name("update-hostel-room-price");

            Route::post('vacate-hostel-room/', 'HostelController@vacateHostelRoom')->name("vacate-hostel-room");

            Route::get('hostel-warden/', 'HostelController@hostelWarden')->name("hostel-warden");

            Route::delete('delete-hostelroom-future-price/', 'HostelController@deleteHostelRoomFuturePrice')->name("delete-hostelroom-future-price");

            Route::put('update-future-hostelroom-price/', 'HostelController@updateFutureHostelRoomPrice')->name("update-future-hostelroom-price");

            Route::post('pay-hostel-fees/', 'HostelController@payHostelFees')->name("pay-hostel-fees");

            Route::post('pay-total-hostel-fees/{id}', 'HostelController@payTotalHostelFees')->name("pay-total-hostel-fees");

            Route::delete('delete-hostel-floor', 'HostelController@deleteHostelFloor')->name("delete-hostel-floor");

            Route::post('save-new-hostel-floor/', 'HostelController@saveNewHostelFloor')->name("save-new-hostel-floor");

            Route::get('retrieve-hostel-floors/', 'HostelController@retrieveHostelFloors')->name("retrieve-hostel-floors");

            Route::post('update-hostel-warden-type/', 'HostelController@updateHostelWardenType')->name("update-hostel-warden-type");

            Route::put('allocate-warden/', 'HostelController@allocateWarden')->name("allocate-warden");

            Route::put('assign-warden/', 'HostelController@assignWarden')->name("assign-warden");

            Route::get('search-student-hostel-room-allocation', 'HostelController@searchStudentHostelRoomAllocation')->name("search-student-hostel-room-allocation");

            Route::get('vacate-hostel-room-allocation', 'HostelController@vacateHostelRoomAllocation')->name("vacate-hostel-room-allocation");

            Route::get('attendance-setting', 'HostelController@attendanceSetting')->name("attendance-setting");

            Route::get('hostel-attendance', 'HostelController@hostelAttendance')->name("hostel-attendance");

            Route::get('student-hostel-attendance/{hid}', 'HostelController@StudentHostelAttendance')->name("student-hostel-attendance");

            Route::get('retrieve-student-hostel-attendance/{hid}', 'HostelController@retrieveStudentHostelAttendance')->name("retrieve-student-hostel-attendance");

            Route::post('update-each-student-hostel-attendance', 'HostelController@updateEachStudentHostelAttendance')->name("update-each-student-hostel-attendance");

            Route::post('update-each-student-hostel-attendance-two', 'HostelController@updateEachStudentHostelAttendanceTwo')->name("update-each-student-hostel-attendance-two");

        });

        //student
        Route::group(['namespace' => 'Students'], function () {

            Route::get('marksheet-1', 'StudentsController@marksheet1')->name("marksheet-1");
            Route::get('marksheet-2', 'StudentsController@marksheet2')->name("marksheet-2");
            Route::get('marksheet-3', 'StudentsController@marksheet3')->name("marksheet-3");
            Route::get('marksheet-4', 'StudentsController@marksheet4')->name("marksheet-4");

            Route::get('student-marksheet', 'StudentsController@studentMarksheet')->name("student-marksheet");
            Route::get('student-marksheet-new/{std_id}/{gp_id}', 'StudentsController@studentMarksheetNew')->name("student-marksheet-new");

            Route::get('student-wizard', 'StudentsController@studentWizard')->name("student-wizard");

            Route::get('retrieve-classes-students', 'StudentsController@retrieveClassesStudents')->name("retrieve-classes-students");

            Route::delete('delete-user', 'StudentsController@deleteUser')->name("delete-user");

            Route::get('search-student', 'StudentsController@searchStudent')->name("search-student");

            Route::get('search-students-application', 'StudentsController@searchStudentsApplication')->name("search-students-application");

            /*Route::get('search-subject-allocation', 'StudentsController@searchSubjectAllocation')->name("search-subject-allocation");*/
            Route::get('search-subject-allocations', 'StudentsController@searchSubjectAllocations')->name("search-subject-allocations");


            Route::get('my-invoices/{sId}/{sess_id}', 'StudentsController@myInvoices')->name("my-invoices");
            //start activities
            //save-private-note
            Route::post('save-private-note', 'StudentsController@savePrivateNote')->name("save-private-note");

            Route::get('student-activities', 'StudentsController@studentActivities')->name("student-activities");
            Route::post('student-activities', 'StudentsController@studentActivities')->name("student-activities");
            Route::get('my-activities/{sId}/{sess_id}', 'StudentsController@myActivities')->name("my-activities");
            Route::get('student-alerts/{sId}/{sess_id}', 'StudentsController@studentAlert')->name("student-alerts");
            Route::get('student-hostel/{sId}/{sess_id}', 'StudentsController@studentHostel')->name("student-hostel");
            Route::get('student-certificate/{sId}/{sess_id}', 'StudentsController@studentCertificate')->name("student-certificate");


            //end activities
            /* Start Student*/

            //Save-Elective-Subject-Allocation
            Route::post('save-elective-subject-allocation', 'StudentsController@saveElectiveSubjectAllocation')->name('Save-Elective-Subject-Allocation');

            //Show-All-Elective-Subject-Allocation
            Route::post('show-all-elective-subject-allocation', 'StudentsController@showAllElectiveSubjectAllocation')->name("Show-All-Elective-Subject-Allocation");

            Route::get('show-all-elective-subject-allocation', 'StudentsController@allElectiveSubjectAllocation')->name("Show-All-Elective-Subject-Allocation");

            //All-Elective-Subject-Allocation
            Route::get('all-elective-subject-allocation', 'StudentsController@allElectiveSubjectAllocation')->name("All-Elective-Subject-Allocation");

            //Health_Record
            Route::get('health-record/{id}/{sess_id}', 'StudentsController@showHealthRecord')->name("Health-Record");

            Route::get('delete-record', 'StudentsController@incidentDelete')->name("delete-record");

            Route::get('delete-checkup', 'StudentsController@checkupDelete')->name("delete-checkup");

            //student-allergies
            Route::put('student-allergies', 'StudentsController@studentAllergies')->name('student-allergies');

            //student-medications
            Route::put('student-medications', 'StudentsController@studentMedications')->name('student-medications');

            //student-medical-note
            Route::post('student-medical-note', 'StudentsController@studentMedicalNote')->name('student-medical-note');

            //student-blood-group
            Route::post('student-blood-group', 'StudentsController@studentBloodGroup')->name('student-blood-group');

            //student-immunization
            Route::post('student-immunization', 'StudentsController@studentImmunization')->name('student-immunization');

            //save-routine-check-up
            Route::post('save-routine-check-up/{id}', 'StudentsController@saveRoutineCheckUp')->name('save-routine-check-up');

            //save-incident
            Route::post('save-student-incident/{id}', 'StudentsController@saveStudentIncident')->name('save-student-incident');

            //save-student-attachment
            Route::post('save-student-attachment/{id}', 'StudentsController@saveStudentAttachment')->name('save-student-attachment');

            //delete-attachment
            Route::get('delete-attachment/{id}', 'StudentsController@deleteAttachment')->name('delete-attachment');

            Route::get('/student-dynamic-fields', 'StudentsController@getManageStudentView')->name("Student-dynamic-fields")->middleware(['permission:student-dynamic-form-write']);

            Route::get('/student-form/{sess_id}', 'StudentsController@displayStudentForm')->name("Display-Student-Form");

            Route::post('save-new-student', 'StudentsController@saveNewStudent')->name("Save-New-Student");

            Route::get('admission-applications', 'StudentsController@admissionApplications')->name("Admission-Applications")->middleware(['permission:student-applications-read']);

            Route::get('admission-applications_new', 'StudentsController@admissionApplicationsNew')->name("Admission-Applications_new")->middleware(['permission:student-applications-read']);

            //detail-student

            Route::get('detail-student/{id}/{sess_id}', 'StudentsController@detailStudent')->name("detail-student");

            Route::get('student-home/{id}/{sess_id}', 'StudentsController@studentHome')->name("student-home");

            Route::get('student-class-schedule-all/{id}', 'StudentsController@studentSchedule')->name("student-class-schedule-all");


            //field-value-update-student
            Route::put('field-value-update-student', 'StudentsController@fieldValueUpdateStudent')->name('field-value-update-student');

            //file
            Route::delete('field-value-delete-student', 'StudentsController@fieldValueDeleteStudent')->name('field-value-delete-student');

            Route::post('field-value-update-student-file', 'StudentsController@fieldValueUpdateStudentFile')->name('field-value-update-student-file');

            //change-student-section
            Route::post('change-student-section', 'StudentsController@changeStudentSection')->name("change-student-section");

            Route::post('change-student-admission-type', 'StudentsController@changeStudentAdmissionType')->name("change-student-admission-type");

            //elective-subject-allocation
            Route::post('/elective-subject-allocations', 'StudentsController@electiveSubjectAllocations')->name("elective-subject-allocations");

            //multiple-elective-subject-allocation
            Route::post('/multiple-elective-subject-allocations', 'StudentsController@multipleElectiveSubjectAllocations')->name("multiple-elective-subject-allocations");

            //change-radio-option-student
            Route::post('change-radio-option-student', 'StudentsController@changeRadioOption')->name('change-radio-option-student');

            //change-check-box-option
            Route::post('change-check-box-option-student', 'StudentsController@changeCheckBoxOption')->name('change-check-box-option-student');

            //change-select-box-option-student
            Route::post('change-select-box-option-student', 'StudentsController@changeSelectBoxOption')->name('change-select-box-option-student');

            /* End Student */

            //student
            //Route::get('student','students\StudentsController@home')->name('student');

            //retrieve class based on department
            Route::get('retrieve-class', 'StudentsController@retrieveClass')->name('retrieve-class');

            //retrieve section based on class
            Route::get('retrieve-section', 'StudentsController@retrieveSection')->name('retrieve-section');

            Route::get('retrieve-section_new', 'StudentsController@retrieveSectionNew')->name('retrieve-section_new');

            //retrieve-subject
            Route::get('retrieve-subject', 'StudentsController@retrieveSubject')->name('retrieve-subject');

            Route::get('stud-grade-book/{id}/{sess_id}', 'StudentsController@studGradeBook')->name('stud-grade-book');

            Route::post('student-grade-book', 'StudentsController@studentGradeBook')->name('student-grade-book');

            Route::get('stud-grade-book-vertical/{id}', 'StudentsController@studGradeBookVertical')->name('stud-grade-book-vertical');

            Route::get('stud-transcripts/{id}/{sess_id}', 'StudentsController@studTranscripts')->name('stud-transcripts');

            Route::get('stud-new-transcripts/{id}', 'StudentsController@studNewTranscripts')->name('stud-new-transcripts');

            Route::get('retrieve-section-details', 'StudentsController@retrieveSectionDetails')->name('retrieve-section-details');

            Route::get('compress-images-student', 'StudentsController@compressImagesStudent')->name('compress-images-student');
            Route::get('compress-images-teacher', 'StudentsController@compressImagesTeacher')->name('compress-images-teacher');
            Route::get('compress-images-staff', 'StudentsController@compressImagesStaff')->name('compress-images-staff');

            Route::get('std-test', 'StudentsController@stdTest')->name('std-test');

            Route::post('save-student-transcript', 'StudentsController@saveStudentTranscript')->name('save-student-transcript');

            Route::post('validate-dynamic-group', 'StudentsController@validateDynamicGroup')->name('validate-dynamic-group');

            Route::post('save-student-template-dynamic-form', 'StudentsController@saveStudentTemplateDynamicForm')->name('save-student-template-dynamic-form');

            Route::get('retrieve-Class', 'StudentsController@retrieveClassNew')->name('retrieve-Class');

            Route::get('unlink-student-view', 'StudentsController@unlinkStudentView')->name("unlink-student-view");

            Route::get('search-student-unlink', 'StudentsController@searchStudentUnlink')->name("search-student-unlink");

            Route::get('unlink-student/{std_id}', 'StudentsController@unlinkStudent')->name("unlink-student")->middleware(['permission:unlink-student']);

            Route::patch('retrieve-pending-fees-amount', 'StudentsController@retrievePendingFeesAmount')->name("retrieve-pending-fees-amount");

            Route::delete('delete-all-pending-fees', 'StudentsController@deleteAllPendingFees')->name("delete-all-pending-fees");

            Route::get('student-leave', 'StudentsController@studentLeave')->name('student-leave')->middleware(['permission:leave-student']);

            Route::get('student-leave-dashboard', 'StudentsController@studentLeaveDashboard')->name('student-leave-dashboard')->middleware(['permission:leave-student']);

            Route::post('retrieve-student-leave', 'StudentsController@retrieveStudentLeave')->name('retrieve-student-leave')->middleware(['permission:leave-student']);

            Route::post('retrieve-student-leave-dashboard', 'StudentsController@retrieveStudentLeaveDashboard')->name('retrieve-student-leave-dashboard')->middleware(['permission:leave-student']);

        });

        //start class-schedules
        Route::group(['namespace' => 'ClassSchedules'], function () {

            Route::get('download_class_schedule_excel_file', 'ClassScheduleController@DownloadClassScheduleExcelFile')->name('download_class_schedule_excel_file');

            Route::get('class_schedule_sample/{section_id}', 'ClassScheduleController@exportClassScheduleSample')->name('class_schedule_sample');

            Route::get('class_schedule_export/{section_id}/{date}', 'ClassScheduleController@exportClassScheduleExport')->name('class_schedule_export');

            Route::post('import_class_schedules', 'ClassScheduleController@ImportClassSchedules')->name('import_class_schedules');

            Route::get('get-teacher-time-slots', 'ClassScheduleController@getTeacherTimeSlots')->name("get-teacher-time-slots");

            Route::patch('save-teacher-time-slot', 'ClassScheduleController@saveTeacherTimeSlot')->name("save-teacher-time-slot");

            Route::patch('save-merge-teacher-time-slot', 'ClassScheduleController@saveMergeTeacherTimeSlot')->name("save-merge-teacher-time-slot");

            Route::get('get-teacher-timeslot-time-table', 'ClassScheduleController@getTeacherTimeslotTimeTable')->name("get-teacher-timeslot-time-table");

            Route::get('get-period-elective-subject', 'ClassScheduleController@getPeriodElectiveSubject')->name("get-period-elective-subject");

            Route::get('retrieve-unallocated-rooms', 'ClassScheduleController@retrieveUnallocatedRooms')->name("retrieve-unallocated-rooms");

            Route::get('get-session-period-time-table', 'ClassScheduleController@getSessionPeriodTimeTable')->name("get-session-period-time-table");

            Route::delete('delete-section-class-schedule', 'ClassScheduleController@deleteSectionClassSchedule')->name("delete-section-class-schedule");

            Route::post('save-section-week-time-table', 'ClassScheduleController@saveSectionWeekTimeTable')->name("save-section-week-time-table");

            Route::post('save-section-week-time-table-daily', 'ClassScheduleController@saveSectionWeekTimeTableDaily')->name("save-section-week-time-table-daily");


            Route::get('/class-time-table-daily', 'ClassScheduleController@classTimeTableDaily')->name("class-time-table-daily");
            Route::get('/retrieve-section-time-table-daily', 'ClassScheduleController@classTimeTableDaily')->name("retrieve-section-time-table-daily");
            Route::post('/retrieve-section-time-table-daily', 'ClassScheduleController@retrieveSectionTimeTableDaily')->name("retrieve-section-time-table-daily");

            Route::get('/class-time-table', 'ClassScheduleController@classTimeTable')->name("class-time-table");
            Route::get('/retrieve-section-time-table', 'ClassScheduleController@classTimeTable')->name("retrieve-section-time-table");
            Route::post('/retrieve-section-time-table', 'ClassScheduleController@retrieveSectionTimeTable')->name("retrieve-section-time-table");

            Route::get('all-class-time-table', 'ClassScheduleController@allClassTimeTable')->name("all-class-time-table");

            Route::get('all-teacher-time-table', 'ClassScheduleController@allTeacherTimeTable')->name("all-teacher-time-table");

            Route::get('/get-subject-category', 'ClassScheduleController@getSubjectCategory')->name("get-subject-category");

            Route::post('/save-section-time-set', 'ClassScheduleController@saveSectionTimeSet')->name("save-section-time-set");

            Route::delete('/delete-time-set', 'ClassScheduleController@deleteTimeSet')->name("delete-time-set");

            Route::delete('/delete-time-set-period', 'ClassScheduleController@deleteTimeSetPeriod')->name("delete-time-set-period");

            Route::post('/update-timing-set', 'ClassScheduleController@updateTimingSet')->name("update-timing-set");

            Route::get('/retrieve-time-set-and-period', 'ClassScheduleController@retrieveTimeSetAndPeriod')->name("retrieve-time-set-and-period");

            Route::post('/save-new-timing-set', 'ClassScheduleController@saveNewTimingSet')->name("save-new-timing-set");

            Route::get('/class-schedule-new', 'ClassScheduleController@classScheduleNew')->name("class-schedule-new");

            //delete-class-schedule
            Route::get('/delete-class-schedule', 'ClassScheduleController@deleteClassSchedule')->name("delete-class-schedule");

            //update-class-schedule
            Route::post('/update-class-schedule/{id}', 'ClassScheduleController@updateClassSchedule')->name("update-class-schedule");

            //save-class-schedule
            Route::post('/save-class-schedule', 'ClassScheduleController@saveClassSchedule')->name("save-class-schedule");

            //class-schedules
            Route::get('/manage-class-schedule/{id?}', 'ClassScheduleController@manageClassSchedule')->name("manage-class-schedule");

            Route::get('carryforward-teachers-skills/{sess_id}', 'ClassScheduleController@carryforwardTeachersSkills')->name("carryforward-teachers-skills");

            Route::get('class-time-table-teacher', 'ClassScheduleController@classTimeTableTeacher')->name("class-time-table-teacher");

            /* Route::get('search-teacher-schedule', 'ClassScheduleController@searchTeacher')->name("search-teacher-schedule");*/

            Route::get('class-schedule-search', 'ClassScheduleController@classScheduleSearch')->name("class-schedule-search");

            Route::get('class-time-table-student', 'ClassScheduleController@classTimeTableStudent')->name("class-time-table-student");

            Route::get('classwise-timtable', 'ClassScheduleController@classwiseTimtable')->name("classwise-timtable");

            /*Route::get('search-teacher-copy-from', 'ClassScheduleController@searchTeacherCopyFrom')->name("search-teacher-copy-from");
            Route::get('search-teacher-copy-to', 'ClassScheduleController@searchTeacherCopyTo')->name("search-teacher-copy-to");*/

            Route::post('save-copy-teacher-schedule', 'ClassScheduleController@saveCopyTeacherSchedule')->name("save-copy-teacher-schedule");

            Route::get('class-schedule-copy', 'ClassScheduleController@classScheduleCopy')->name("class-schedule-copy");

            Route::get('save-class-schedule-copy', 'ClassScheduleController@saveClassScheduleCopy')->name("save-class-schedule-copy");

        });

        //end class-schedules
        Route::group(['namespace' => 'Events'], function () {
            //start event

            //delete-event
            Route::get('/delete-event', 'EventController@deleteEvent')->name("delete-event");

            //save-event
            Route::post('/save-event', 'EventController@saveEvent')->name("save-event");

            //update-event
            Route::post('/update-event/{id}', 'EventController@updateEvent')->name("update-event");

            //save event category
            Route::post('save-event-category', 'EventController@saveEventCategory')->name("post-save-event-category");

            Route::get('event-ticket-ajax', 'EventController@getTicketsAjax')->name("event-ticket-ajax");
            Route::get('event-atn-ajax', 'EventController@inviteAttendees')->name("event-atn-ajax");

            //events
            Route::get('/events/{id?}', 'EventController@index')->name("events");

            Route::get('/register-events', 'EventController@registerEvent')->name("register-events");

            Route::post('/save-attendees', 'EventController@saveAttendees')->name("post-save-attendees");
            Route::get('/attendees-form', 'EventController@attendeeForm')->name("post-attendees-form");
            Route::get('/open-ticket', 'EventController@getOpenTicketAjax')->name("get-open-ticket");
            Route::post('/save-outsider', 'EventController@saveOutsider')->name("post-save-outsider");
            Route::get('/list-attendee/{id}/{type}', 'EventController@ListAllAttendee')->name("get-list-attendee");
            Route::post('/change-attendee-status', 'EventController@changeAttendeestatus')->name("post-change-attendee-status");
            Route::post('/change-out-attendee-status', 'EventController@changeOutsiderAttendeeStatus')->name("post-change-out-attendee-status");
            Route::get('/my-events', 'EventController@myEvents')->name("get-my-events");
            Route::get('/question', 'EventController@feedbackQuestion')->name("get-question");
            Route::post('/save-question', 'EventController@saveQuestion')->name("post-save-question");
            Route::post('/delete-question-event', 'EventController@deleteQuestion')->name("post-delete-question-event");
            Route::get('/assign-question/{id}', 'EventController@assignQuestionPage')->name("get-assign-question");
            Route::post('/assign-question', 'EventController@assignQuestionEvent')->name("post-assign-question");
            Route::post('/delete-question', 'EventController@deleteAssignedQuestion')->name("post-delete-question");
            Route::get('/preview/{id}', 'EventController@previewFeedbackForm')->name("preview-feedback-form");
            Route::get('/feedback/{id}', 'EventController@feedbackFormAttendee')->name("get-feedback-form");
            Route::post('/feedback-form', 'EventController@submitFeedbackAttendee')->name("post-feedback-form");
            Route::get('/display-attendee-feedback', 'EventController@displayAttendeeFeedback')->name("get-display-attendee-feedback");
            Route::get('/event-detail', 'EventController@eventDetail')->name("get-event-detail");
            Route::get('/event-calendar', 'EventController@eventCalendar')->name("event-calendar");

            //end event
        });

        //notice
        Route::group(['namespace' => 'Notice'], function () {
            //start notice

            Route::get('retrieve-notice-details', 'NoticeController@retrieveNoticeDetails')->name("retrieve-notice-details");
            //manage-notices
            Route::get('/manage-notices', 'NoticeController@manageNotice')->name("manage-notices");

            //save-notice
            Route::post('/save-notice', 'NoticeController@saveNotice')->name("save-notice");

            //view-notices
            Route::get('/view-notices', 'NoticeController@viewNotices')->name("view-notices");

            //edit-notice
            Route::get('/edit-notice/{id}', 'NoticeController@editNotice')->name("edit-notice");

            //update-notice
            Route::post('/update-notice', 'NoticeController@updateNotice')->name("update-notice");

            //delete-notice
            Route::post('/delete-notice', 'NoticeController@deleteNotice')->name("delete-notice");


            //end notice
        });

        //sms
        Route::group(['namespace' => 'SMS'], function () {
            // start sms
            Route::get('compose-sms', 'SMSController@composeSMS')->name("compose-sms");
            Route::get('sms-logs', 'SMSController@smsLogs')->name("sms-logs");
            Route::get('sms-logs-single', 'SMSController@smsLogsSingle')->name("sms-logs-single");
            Route::get('sms-logss', 'SMSController@smsLogss')->name("sms-logss");
            Route::get('push_notification', 'SMSController@pushNotification')->name("push_notification");

            //sms
            Route::get('/sms', 'SMSController@viewSMS')->name("sms");

            //send-sms
            Route::post('/send-sms', 'SMSController@sendSMS')->name("send-sms");

            Route::post('send-notification', 'SMSController@sendNotification')->name("send-notification");
            Route::post('send-notification-section', 'SMSController@sendNotificationSection')->name("send-notification-section");

            Route::post('search-sms-email-push', 'SMSController@searchSmsEmailPush')->name("search-sms-email-push");

            Route::get('birthday-notification', 'SMSController@BirthdayNotification')->name("birthday-notification");

            Route::get('send-birthday-notification', 'SMSController@SendBirthdayNotification')->name("send-birthday-notification");

            Route::post('save-student-birthday-notification', 'SMSController@SaveStudentBirthdayNotification')->name("save-student-birthday-notification");

            Route::post('save-teacher-birthday-notification', 'SMSController@SaveTeacherBirthdayNotification')->name("save-teacher-birthday-notification");

            Route::post('save-staff-birthday-notification', 'SMSController@SaveStaffBirthdayNotification')->name("save-staff-birthday-notification");

            Route::get('send-holiday-notification', 'SMSController@SendHolidayNotification')->name("send-holiday-notification");

            Route::post('send-message', 'SMSController@SendMessage')->name("send-message");

            //end sms
        });

        //mail
        Route::group(['namespace' => 'Mail'], function () {
            //start email job

            //email
            Route::post('reply-email', 'MailController@replyEmail')->name("reply-email");

            Route::get('reply-page/{id?}', 'MailController@replyMailPage')->name("get-reply-page");

            Route::get('retrieve-reply-email-details', 'MailController@retrieveReplyEmailDetails')->name("retrieve-reply-email-details");

            Route::get('retrieve-sent-email-details', 'MailController@retrieveSentEmailDetails')->name("retrieve-sent-email-details");

            Route::get('retrieve-sent-email-details-users', 'MailController@retrieveSentEmailDetailsUsers')->name("retrieve-sent-email-details-users");

            Route::get('compose-email', 'MailController@composeEmail')->name("compose-email");

            Route::get('email-logs', 'MailController@emailLogs')->name("email-logs");

            Route::get('/email', 'MailController@viewEmail')->name("email");

            //send-email
            Route::post('/send-email', 'MailController@sendEmail')->name("send-email");

            //send-email-parents
            Route::post('/send-email-parents', 'MailController@sendEmailParents')->name("send-email-parents");

            /*Route::get('search-user', 'MailController@searchUser')->name("search-user");*/

            //end email job
        });

        //parents
        Route::group(['namespace' => 'Parents'], function () {

            /* Start Parents */

            Route::get('/manage-parents', 'ParentsController@manageParents')->name("manage-parents");
            Route::get('/manage-parents/fetch_data', 'ParentsController@manage_parents_fetch_data');

            //parents-detail
            Route::get('/parents-detail/{id}', 'ParentsController@parentsDetail')->name("parents-detail");

            //remove-child
            Route::delete('remove-child', 'ParentsController@removeChild')->name("remove-child");
            //Route::delete('/remove-child/{studentID}/{parentID}', 'ParentsController@removeChild')->name("remove-child");

            //assign-student
            Route::get('/assign-student/{pid}', 'ParentsController@assignStudent')->name("assign-student");

            //delete-parent
            Route::delete('/delete-parent', 'ParentsController@deleteParent')->name("delete-parent");

            //update-parent-detail
            Route::post('/update-parent-detail', 'ParentsController@updateParentDetail')->name("update-parent-detail");

            Route::patch('update-user-status', 'ParentsController@updateUserStatus')->name("update-user-status");

            Route::get('search-parent', 'ParentsController@searchParent')->name("search-parent");

            Route::get('search-parents', 'ParentsController@searchParents')->name("search-parents");

            Route::post('save-new-parent', 'ParentsController@saveNewParent')->name("save-new-parent");

            /* End Parents */

        });

        //attendance
        Route::group(['namespace' => 'Attendance'], function () {
            /* Start Attendance */

            Route::get('period-attendance/{pId}', 'AttendanceController@periodAttendance')->name("period-attendance");

            Route::get('attendance/{sId}/{sess_id}', 'AttendanceController@attendance')->name("attendance");
            Route::get('attendance-change-month/{sId}', 'AttendanceController@attendanceChangeMonth')->name("attendance-change-month");

            Route::get('student_attendance', 'AttendanceController@studentAttendance')->name("student_attendance");

            // attendance-status( student,staff,teacher)
            Route::get('attendance-status/{type}', 'AttendanceController@attendanceStatus')->name("attendance-status");
            /*// teacher-attendance-status
            Route::get('attendance-status/{type}', 'AttendanceController@attendanceStatus')->name("attendance-status");
            // staff-attendance-status
            Route::get('attendance-status/{type}', 'AttendanceController@attendanceStatus')->name("attendance-status");*/

            //save-new-attendance-status
            Route::post('/save-new-attendance-status', 'AttendanceController@saveNewAttendanceStatus')->name("save-new-attendance-status");

            //delete-attendance-status
            Route::delete('/delete-attendance-status', 'AttendanceController@deleteAttendanceStatus')->name("delete-attendance-status");

            //update-status-name
            Route::get('/update-status-name', 'AttendanceController@updateStatusName')->name("update-status-name");

            //update-status-code
            Route::get('update-status-code', 'AttendanceController@updateStatusCode')->name("update-status-code");

            //update-status-color
            Route::patch('update-status-color', 'AttendanceController@updateStatusColor')->name("update-status-color");

            //save-new-attendance-session
            Route::post('/save-new-attendance-session', 'AttendanceController@saveNewAttendanceSession')->name("save-new-attendance-session");

            //delete-attendance-session
            Route::delete('/delete-attendance-session', 'AttendanceController@deleteAttendanceSession')->name("delete-attendance-session");

            //update-session-name
            Route::get('/update-session-name', 'AttendanceController@updateSessionName')->name("update-session-name");

            //update-attendance-multiple-session
            Route::post('/update-attendance-multiple-session', 'AttendanceController@updateAttendanceMultipleSession')->name("update-attendance-multiple-session");

            //update-attendance-subject-wise
            Route::post('/update-attendance-subject-wise', 'AttendanceController@updateAttendanceSubjectWise')->name("update-attendance-subject-wise");

            //attendance-manage-student
            Route::get('attendance-manage', 'AttendanceController@attendanceManage')->name("attendance-manage");
            //attendance-manage-teacher
            Route::get('attendance-manage-teacher', 'AttendanceController@attendanceManageTeacher')->name("attendance-manage-teacher");
            //attendance-manage-staff
            Route::get('attendance-manage-staff', 'AttendanceController@attendanceManageStaff')->name("attendance-manage-staff");

            //show-all-students-attendance
            Route::post('/show-all-students-attendance', 'AttendanceController@showAllStudentsAttendance')->name("show-all-students-attendance");
            Route::get('/show-all-students-attendance', 'AttendanceController@attendanceManage')->name("show-all-students-attendance");

            //show-all-teachers-attendance
            Route::post('show-all-teachers-attendance', 'AttendanceController@showAllTeachersAttendance')->name("show-all-teachers-attendance");
            Route::get('show-all-teachers-attendance', 'AttendanceController@attendanceManageTeacher')->name("show-all-teachers-attendance");

            //show-all-staff-attendance
            Route::post('show-all-staff-attendance', 'AttendanceController@showAllStaffAttendance')->name("show-all-staff-attendance");
            Route::get('show-all-staff-attendance', 'AttendanceController@attendanceManageStaff')->name("show-all-staff-attendance");


            //update-student-attendance
            Route::get('update-student-attendance', 'AttendanceController@updateStudentAttendance')->name("update-student-attendance");
            //update-teacher-attendance
            Route::get('update-teacher-attendance', 'AttendanceController@updateTeacherAttendance')->name("update-teacher-attendance");

            //update-staff-attendance
            Route::get('update-staff-attendance', 'AttendanceController@updateStaffAttendance')->name("update-staff-attendance");

            //update-each-student-attendance
            Route::post('/update-each-student-attendance', 'AttendanceController@updateEachStudentAttendance')->name("update-each-student-attendance");

            // update-each-teacher-attendance
            Route::post('update-each-teacher-attendance', 'AttendanceController@updateEachTeacherAttendance')->name("update-each-teacher-attendance");

            // update-each-staff-attendance
            Route::post('update-each-staff-attendance', 'AttendanceController@updateEachStaffAttendance')->name("update-each-staff-attendance");

            /*Route::get('search-students', 'AttendanceController@searchStudents')->name("search-students");*/

            Route::get('attendance-search-student', 'AttendanceController@searchStudent')->name("attendance-search-student");

            Route::get('show-attendance-search-student/{unique_id}/{subjectID}/{sessionID?}', 'AttendanceController@showSearchStudent')->name("show-attendance-search-student");

            Route::get('show-session-subject-attendance-search-student/{unique_id}/{sessionID}', 'AttendanceController@showSessionSubjectSearchStudent')->name("show-session-subject-attendance-search-student");

            Route::get('attendance-dashboard', 'AttendanceController@attendanceDashboard')->name("attendance-dashboard");

            Route::get('attendance-dashboard-new', 'AttendanceController@attendanceDashboardNew')->name("attendance-dashboard-new");

            Route::get('attendance-dashboard-new-status', 'AttendanceController@attendanceDashboardNewStatus')->name("attendance-dashboard-new-status");

            Route::get('attendance-dashboard-single-user', 'AttendanceController@attendanceDashboardSingleUser')->name("attendance-dashboard-single-user");

            Route::get('attendance-view', 'AttendanceController@attendanceView')->name("attendance-view");
            Route::get('attendance-view-new', 'AttendanceController@attendanceViewNew')->name("attendance-view-new");
            Route::get('attendance-view-new-status', 'AttendanceController@attendanceViewNewStatus')->name("attendance-view-new-status");
            Route::get('attendance-view-single-user', 'AttendanceController@attendanceViewSingleUser')->name("attendance-view-single-user");

            /* End Attendance */
        });

        //Assessment & grading
        Route::group(['namespace' => 'AssessmentGradings'], function () {
            /* Start Assessment */

            Route::get('student-marksheet/{std_id}/{gp_id}/{val}', 'GradingController@studentMarksheet')->name("student-marksheet_dps");

            Route::get('student-marksheet_new/{std_id}/{gp_id}', 'GradingController@studentMarksheetNew')->name("student-marksheet_dps_new");

            Route::put('update-assessment', 'GradingController@updateAssessment')->name("update-assessment");

            Route::get('get-assessment-detail', 'GradingController@getAssessmentDetail')->name("get-assessment-detail");


            //manual-student-assessment-total
            Route::post('/manual-student-assessment-total', 'GradingController@manualStudentAssessmentTotal')->name("manual-student-assessment-total");

            //delete-grade-period
            Route::post('/delete-grade-period/{id}', 'GradingController@deleteGradePeriod')->name("delete-grade-period");

            //update-grade-period-values
            Route::post('/update-grade-period-values', 'GradingController@updateGradePeriodValues')->name("update-grade-period-values");

            //save-new-grade-period
            Route::post('/save-new-grade-period/{gsId}', 'GradingController@saveNewGradePeriod')->name("save-new-grade-period");

            //grading-periods
            Route::get('/grading-periods/{gsId}', 'GradingController@gradingPeriods')->name("grading-periods");

            //change-grade-period
            Route::post('/change-grade-period', 'GradingController@changeGradePeriod')->name("change-grade-period");

            //change-GradeBookDisplay
            Route::post('/change-GradeBookDisplay', 'GradingController@changeGradeBookDisplay')->name("change-GradeBookDisplay");

            //change-overallScoreWithoutGrade
            Route::post('/change-overallScoreWithoutGrade', 'GradingController@changeOverallScoreWithoutGrade')->name("change-overallScoreWithoutGrade");

            //change-overallScore
            Route::post('/change-overallScore', 'GradingController@changeOverallScore')->name("change-overallScore");

            //change-weightedCategory
            Route::post('/change-weightedCategory', 'GradingController@changeWeightedCategory')->name("change-weightedCategory");

            //update-grade-settings
            Route::get('/update-grade-settings', 'GradingController@updateGradeSettings')->name("update-grade-settings");

            Route::get('/gradings', 'GradingController@gradings')->name("gradings");

            //save-grade-scale
            Route::post('/save-grade-scale', 'GradingController@saveGradeScale')->name("save-grade-scale");

            //delete-grade
            Route::post('/delete-grade', 'GradingController@deleteGrade')->name("delete-grade");

            //update-grade-name
            Route::post('/update-grade-name', 'GradingController@updateGradeName')->name("update-grade-name");

            //edit-grade-scale
            Route::post('/edit-grade-scale', 'GradingController@editGradeScale')->name("edit-grade-scale");

            //get-grading
            Route::get('/get-grading', 'GradingController@getGrading')->name("get-grading");

            //save-category
            Route::post('/save-category', 'GradingController@saveCategory')->name("save-category");

            //delete-category
            Route::post('/delete-category', 'GradingController@deleteCategory')->name("delete-category");

            //update-category-name
            Route::post('/update-category-name', 'GradingController@updateCategoryName')->name("update-category-name");

            //manage-weights
            Route::get('/manage-weights/{gsId}', 'GradingController@manageWeights')->name("manage-weights");

            //weight-update
            Route::post('/weight-update', 'GradingController@weightUpdate')->name("weight-update");

            //assessment
            Route::get('/assessment', 'GradingController@assessment')->name("assessment");

            //save-assessment
            Route::post('/save-assessment', 'GradingController@saveAssessment')->name("save-assessment");

            //assessment-delete
            Route::delete('/assessment-delete', 'GradingController@assessmentDelete')->name("assessment-delete");

            //update-assessment-publish
            Route::post('/update-assessment-publish', 'GradingController@updateAssessmentPublish')->name("update-assessment-publish");

            //grade-book
            Route::get('/grade-book', 'GradingController@gradeBook')->name("grade-book");

            //show-all-students-mark-allocation
            Route::post('/show-all-students-mark-allocation', 'GradingController@showAllStudentsMarkAllocation')->name("show-all-students-mark-allocation");

            Route::get('/show-all-students-mark-allocation_new/{section_id}/{subId}/{sinGid}', 'GradingController@showAllStudentsMarkAllocationNew')->name("show-all-students-mark-allocation_new");

            Route::get('/show-all-students-mark-allocation', function () {
                return redirect()->route('gradings');
            });
//        Route::get('/show-all-students-mark-allocation', 'GradingController@gradings')->name("show-all-students-mark-allocation");

            //update-student-grade
            Route::post('/update-student-grade', 'GradingController@updateStudentGrade')->name("update-student-grade");

            Route::post('/update-student-grade-new', 'GradingController@updateStudentGradeNew')->name("update-student-grade-new");

            Route::post('/update-student-grade-abs', 'GradingController@updateStudentGradeABS')->name("update-student-grade-abs");

            Route::post('/update-student-grade-abs-new', 'GradingController@updateStudentGradeABSNew')->name("update-student-grade-abs-new");

            Route::post('/update-student-grade-remark', 'GradingController@updateStudentGradeRemark')->name("update-student-grade-remark");

            Route::post('/update-student-grade-remark-new', 'GradingController@updateStudentGradeRemarkNew')->name("update-student-grade-remark-new");

            Route::get('retrieve-cls-subject-assess', function () {
                return redirect()->route('class-subject-assessment-link');
            });
            Route::post('retrieve-cls-subject-assess', 'GradingController@retrieveClsSubjectAssess')->name("retrieve-cls-subject-assess");

            Route::get('class-subject-assessment-link', 'GradingController@classSubjectAssessmentLink')->name("class-subject-assessment-link");

            Route::get('save-cls-subject-assess', 'GradingController@classSubjectAssessmentLink')->name("save-cls-subject-assess");

            Route::post('save-cls-subject-assess', 'GradingController@saveClsSubjectAssess')->name("save-cls-subject-assess");

            Route::patch('update-ass-weight', 'GradingController@updateAssWeight')->name("update-ass-weight");

            Route::patch('update-ass-cat-weight', 'GradingController@updateAssCatWeight')->name("update-ass-cat-weight");

            Route::patch('update-ass-cat-round', 'GradingController@updateAssCatRound')->name("update-ass-cat-round");

            Route::get('grade-setup', 'GradingController@gradeSetup')->name("grade-setup");
            Route::get('grade-setup-details/{id}', 'GradingController@gradeSetupDetails')->name("grade-setup-details");

            Route::post('save-gradesetup', 'GradingController@saveGradesetup')->name("save-gradesetup");

            Route::patch('update-section-grade-setup', 'GradingController@updateSectionGradeSetup')->name("update-section-grade-setup");

            Route::get('assessments_gr_setup', 'GradingController@assessmentsGradeSetup')->name('assessments_gr_setup');

            Route::get('transcript_gr_setup', 'GradingController@transcriptGradeSetup')->name('transcript_gr_setup');

            Route::get('CoScholastic_Attendance', 'GradingController@CoScholasticAttendance')->name('CoScholastic_Attendance');

            Route::get('retrieve-CoScholastic_Attendance', 'GradingController@RetrieveCoScholasticAttendance')->name('retrieve-CoScholastic_Attendance');

            Route::post('transcript_students', 'GradingController@transcriptStudents')->name('transcript_students');

            Route::get('transcript_students', 'GradingController@transcriptGradeSetup')->name('transcript_students');

            Route::get('assessments/{gr_setup_id}', 'GradingController@assessments')->name('assessments');

            Route::patch('update-grade-period-section-weight/', 'GradingController@updateGradePeriodSectionWeight')->name('update-grade-period-section-weight');

            Route::delete('delete-assessment-cls-sub-link', 'GradingController@deleteAssessmentClsSubLink')->name('delete-assessment-cls-sub-link');

            Route::delete('delete-grade-setup', 'GradingController@deleteGradeSetup')->name('delete-grade-setup');

            Route::patch('update-grade-setting-consolidation', 'GradingController@updateGradeSettingConsolidation')->name('update-grade-setting-consolidation');

            Route::patch('update-ass-link-detail', 'GradingController@updateAssLinkDetail')->name('update-ass-link-detail');

            Route::patch('update-cat-link-detail', 'GradingController@updateCatLinkDetail')->name('update-cat-link-detail');

            Route::patch('update-gp-link-detail', 'GradingController@updateGpLinkDetail')->name('update-gp-link-detail');

            Route::post('assessment-value-import/{sec_id}/{sub_id}/{grade_period_id}/{class_id}/{type}', 'GradingController@assessmentValueImport')->name('assessment-value-import');

            Route::get('section-grade-book', 'GradingController@sectionGradeBook')->name('section-grade-book');

            Route::get('section-grade-book-new', 'GradingController@sectionGradeBookNew')->name('section-grade-book-new');

            Route::get('retrieve-section-grade-book', 'GradingController@retrieveSectionGradeBook')->name('retrieve-section-grade-book');

            Route::get('retrieve-section-grade-book-new', 'GradingController@retrieveSectionGradeBookNew')->name('retrieve-section-grade-book-new');

            Route::get('grade-book-sample/{sec_id}/{sub_id}/{grade_period_id}/{class_id}/{gr_setup_id}/{type}', 'GradingController@gradeBookSample')->name('grade-book-sample');

            Route::post('update-assessment-link-record', 'GradingController@updateAssessmentLinkRecord')->name('update-assessment-link-record');

            Route::patch('update-ass-mul-index', 'GradingController@updateAssMulIndex')->name("update-ass-mul-index");

            Route::patch('update-ass-sort-index', 'GradingController@updateAssSortIndex')->name("update-ass-sort-index");

            Route::patch('update-ass-round', 'GradingController@updateAssRound')->name("update-ass-round");

            Route::patch('update-sub-round', 'GradingController@updateSubRound')->name("update-sub-round");

            Route::patch('update-ass-display-index', 'GradingController@updateAssDisplayIndex')->name("update-ass-display-index");

            Route::post('copy-subject-settings', 'GradingController@copySubjectSettings')->name("copy-subject-settings");

            Route::delete('delete-assessment-student-value', 'GradingController@deleteAssessmentStudentValue')->name("delete-assessment-student-value");

            Route::delete('delete-assessment-student-value-new', 'GradingController@deleteAssessmentStudentValueNew')->name("delete-assessment-student-value-new");

            Route::delete('delete-assessment-all-student-values', 'GradingController@deleteAssessmentAllStudentValues')->name("delete-assessment-all-student-values");

            Route::get('display-assessment-graph/{aId}/{cId}/{sId}/{subId}', 'GradingController@displayAssessmentGraph')->name("display-assessment-graph");

            Route::post('save-publish', 'GradingController@savePublish')->name("save-publish");

            Route::post('assessment-link-carryforward', 'GradingController@assessmentLinkCarryforward')->name("assessment-link-carryforward");

            Route::get('grade-book-status', 'GradingController@gradeBookStatus')->name("grade-book-status");
            Route::get('retrieve-grade-status', 'GradingController@retrieveGradeStatus')->name("retrieve-grade-status");

            Route::post('save-grade-setup-skills', 'GradingController@saveGradeSetupSkills')->name("save-grade-setup-skills");

            Route::get('assign-skills-class-gp/{gr_setup_id}', 'GradingController@assignSkillsClassGp')->name("assign-skills-class-gp");
            Route::get('assign-skills-class/{gp_id}', 'GradingController@assignSkillsClass')->name("assign-skills-class");

            Route::post('save-section-skills/{gp_id}', 'GradingController@saveSectionSkills')->name("save-section-skills");

            Route::patch('update-transcript-data', 'GradingController@updateTranscriptData')->name("update-transcript-data");

            Route::post('update-cat-and-gp-values', 'GradingController@updateCatAndGpValues')->name("update-cat-and-gp-values");

            Route::post('update-section-gp-values', 'GradingController@updateSectionGpValues')->name("update-section-gp-values");

            Route::patch('update-marksheet-remark', 'GradingController@updateMarksheetRemark')->name("update-marksheet-remark");

            Route::patch('update-section-gp-attendance', 'GradingController@updateSectionGpAttendance')->name("update-section-gp-attendance");

            Route::patch('update-std-gp-attendance', 'GradingController@updateStdGpAttendance')->name("update-std-gp-attendance");

            Route::get('download-marksheet/{std_id}/{gp_id}', 'GradingController@downloadMarksheet')->name("download-marksheet");

            Route::get('get-category', 'GradingController@getCategory')->name("get-category");

            Route::get('edit-category', 'GradingController@editCategory')->name("edit-category");

            Route::post('update-grade-setup-skills', 'GradingController@updateCategory')->name("update-grade-setup-skills");

            Route::post('save-marksheet', 'GradingController@saveMarksheet')->name("save-marksheet");

            Route::get('download-bulk-transcript/{sec_id}/{gp_id}/', 'GradingController@downloadBulkTranscript')->name("download-bulk-transcript");
            Route::get('gp-cls-transcript-format/{gp_id}', 'GradingController@gpClsTranscriptFormat')->name("gp-cls-transcript-format");

            Route::post('update-cls-grade-period-transcript', 'GradingController@updateClsGradePeriodTranscript')->name("update-cls-grade-period-transcript");

            Route::get('grade-period-fees/{gp_id}', 'GradingController@gradePeriodFees')->name("grade-period-fees");

            Route::post('save-grade-period-fees/{gp_id}', 'GradingController@saveGradePeriodFees')->name("save-grade-period-fees");

            Route::get('publish-student-gp', 'GradingController@publishStudentGp')->name("publish-student-gp");

            Route::get('marksheet-date-student-gp', 'GradingController@marksheetStudentGp')->name("marksheet-date-student-gp");

            Route::post('update-marksheet-publish', 'GradingController@updateMarksheetPublish')->name("update-marksheet-publish");

            Route::delete('grade-fee-delete', 'GradingController@gradeFeeDelete')->name("grade-fee-delete");

            Route::post('carry-assessment-link-record', 'GradingController@carryAssessmentLinkRecord')->name("carry-assessment-link-record");

            Route::post('master-close-gp-values', 'GradingController@masterCloseGpValues')->name("master-close-gp-values");

            Route::patch('update-gp', 'GradingController@updateGp')->name("update-gp");

            Route::patch('update-gp-validation', 'GradingController@updateGpValidation')->name("update-gp-validation");

            Route::post('hide-assessment', 'GradingController@hideAssessment')->name("hide-assessment");

            Route::get('show-student-rank/{classId}/{sectionId}/{grade_id}', 'GradingController@showStudentRank')->name("show-student-rank");

            Route::get('show-student-rank-rollno-sort/{classId}/{sectionId}/{grade_id}', 'GradingController@showStudentRankRollNoSort')->name("show-student-rank-rollno-sort");

            Route::get('show-student-rank-rollno-sort-classwise/{classId}/{grade_id}', 'GradingController@showStudentRankClasswiseRollNoSort')->name("show-student-rank-rollno-sort-classwise");

            Route::get('show-student-rank-grade-rollno-sort-classwise/{classId}/{grade_id}', 'GradingController@showStudentRankGradeClasswiseRollNoSort')->name("show-student-rank-grade-rollno-sort-classwise");

            Route::get('show-student-rank-classwise/{classId}/{grade_id}', 'GradingController@showStudentRankClasswise')->name("show-student-rank-classwise");

            Route::get('show-student-rank-grade-rollno-sort/{classId}/{sectionId}/{grade_id}', 'GradingController@showStudentRankGradeRollNoSort')->name("show-student-rank-grade-rollno-sort");

            Route::get('show-student-rank-grade/{classId}/{sectionId}/{grade_id}', 'GradingController@showStudentRankGrade')->name("show-student-rank-grade");

            Route::get('show-student-rank-all/{classId}/{grade_id}', 'GradingController@showStudentRankAll')->name("show-student-rank-all");

            Route::get('show-student-rank-rollno-classwise/{classId}/{grade_id}', 'GradingController@showStudentRankRollNoClasswise')->name("show-student-rank-rollno-classwise");

            Route::get('show-student-rank-rollno/{classId}/{sectionId}/{grade_id}', 'GradingController@showStudentRankRollNo')->name("show-student-rank-rollno");

            Route::get('show-student-pending-fees/{sectionId}/{grade_id}', 'GradingController@showStudentPendingFees')->name("show-student-pending-fees");

            Route::get('show-all-student-pending-fees/{grade_id}', 'GradingController@showAllStudentPendingFees')->name("show-all-student-pending-fees");

            Route::get('/students-attendance-sheet/{section_id}/{subId}/{sinGid}', 'GradingController@studentsAttendanceSheet')->name("students-attendance-sheet");

            Route::get('/students-classwise-attendance-sheet/{class_id}/{subId}/{sinGid}', 'GradingController@studentsAttendanceClasswiseSheet')->name("students-classwise-attendance-sheet");

            Route::post('/show-student-classwise-attendance-sheet', 'GradingController@showStudentClasswiseAttendanceSheet')->name("show-student-classwise-attendance-sheet");

            Route::post('/show-student-attendance-sheet', 'GradingController@showStudentAttendanceSheet')->name("show-student-attendance-sheet");

            Route::get('students-classwise-grade-book/{class_id}/{sinGid}/{subId}', 'GradingController@studentsClasswiseGradebook')->name("students-classwise-grade-book");

            Route::post('import-coscholastic/{sec_id}/{gp_id}', 'GradingController@importCoscholastic')->name("import-coscholastic");

            Route::get('export-coscholastic/{sec_id}/{grade_period_id}/{type}', 'GradingController@exportCoscholastic')->name('export-coscholastic');

            Route::post('save-grade-setup-scholistic-type', 'GradingController@saveGradeSetupScholisticType')->name('save-grade-setup-scholistic-type');

            Route::get('transcript_students-classwise/{class_id}/{sinGid}', 'GradingController@transcriptStudentsClasswise')->name('transcript_students-classwise');

            Route::post('master-close-gp-values-classwise', 'GradingController@masterCloseGpValuesClasswise')->name('master-close-gp-values-classwise');

            Route::get('generate-transcript-sectionwise/{sec_id}/{gp_id}', 'GradingController@generateTranscriptSectionwise')->name('generate-transcript-sectionwise');

            Route::get('sectionwise-generate-transcript/{sec_id}/{gp_id}/{id}/{val}', 'GradingController@sectionwiseGenerateTranscript')->name('sectionwise-generate-transcript');

            Route::get('grade-book-comparison', 'GradingController@gradeBookComparison')->name('grade-book-comparison');

            Route::get('retrieve-grade-comparison', 'GradingController@retrievegradeBookComparison')->name('retrieve-grade-comparison');

            Route::post('delete-assessment-cls-sub-link-bulk', 'GradingController@deleteAssessmentClsSubLinkBulk')->name('delete-assessment-cls-sub-link-bulk');

            Route::delete('delete-coscholastic-student-value', 'GradingController@deleteCoscholasticStudentValue')->name("delete-coscholastic-student-value");

            Route::delete('delete-all-coscholastic-student-value', 'GradingController@deleteAllCoscholasticStudentValue')->name("delete-all-coscholastic-student-value");

            Route::get('eg-page', 'GradingController@egPage')->name("eg-page");
            Route::get('eg-page-downoad', 'GradingController@egPageDownoad')->name("eg-page-downoad");

            Route::get('merge-marksheets/{sec_id}/{gp_id}', 'GradingController@mergeMarksheets')->name("merge-marksheets");

            Route::get('delete-zip', 'GradingController@deleteZip')->name("delete-zip");

            Route::post('master-open-gp-values', 'GradingController@masterOpenGpValues')->name("master-open-gp-values");

            Route::get('delete-transcript', 'GradingController@deleteTranscript')->name("delete-transcript");

            Route::get('copy-gradings', 'GradingController@copyGradings')->name("copy-gradings");

            Route::post('copy-grade-setup', 'GradingController@copyGradeSetup')->name("copy-grade-setup");

            Route::get('retrieve-element', 'GradingController@retrieveElement')->name("retrieve-element");

            Route::get('grade-book-remark', 'GradingController@gradeBookRemark')->name("grade-book-remark");

            Route::post('save-grade-remark', 'GradingController@saveGradeRemark')->name("save-grade-remark");

            Route::get('get-remark', 'GradingController@getRemark')->name("get-remark");

            Route::get('edit-remark', 'GradingController@editRemark')->name("edit-remark");

            Route::post('edit-grade-remark', 'GradingController@editGradeRemark')->name("edit-grade-remark");

            Route::post('delete-remark', 'GradingController@deleteRemark')->name("delete-remark");

            Route::get('update-grade-period-remark', 'GradingController@updateGradePeriodRemark')->name("update-grade-period-remark");

            Route::patch('update-attendance-remark', 'GradingController@updateAttendanceRemark')->name("update-attendance-remark");

            Route::patch('update-sub-remark', 'GradingController@updateSubRemark')->name("update-sub-remark");

            Route::patch('update-coscholastic-remark', 'GradingController@updateCoscholasticRemark')->name("update-coscholastic-remark");

            Route::patch('update-clsTea-remark', 'GradingController@updateclsTeaRemark')->name("update-clsTea-remark");

            Route::post('abs-coscholastic-student-value', 'GradingController@absCoscholasticStudentValue')->name("abs-coscholastic-student-value");

            Route::post('generate-carry-forward-all/{gp}', 'GradingController@generateCarryForwardAll')->name("generate-carry-forward-all");

            Route::post('generate-gp-date-range/{gp}', 'GradingController@generateGpDateRange')->name("generate-gp-date-range");

            Route::post('generate-gp-startdate-enddate/{gp}', 'GradingController@generateGpStartdateEnddate')->name("generate-gp-startdate-enddate");

            Route::delete('delete-grade-period-remark', 'GradingController@deleteGradePeriodRemark')->name("delete-grade-period-remark");

            Route::patch('save-convert-to-hundred', 'GradingController@saveConvertToHundred')->name("save-convert-to-hundred");

            Route::post('save-publish-new', 'GradingController@savePublishNew')->name("save-publish-new");

            Route::post('unpublish-assessment-link-record', 'GradingController@unpublishAssessmentLinkRecord')->name("unpublish-assessment-link-record");

            Route::post('unpublish-assessment-link-record-bulk', 'GradingController@unpublishAssessmentLinkRecordBulk')->name("unpublish-assessment-link-record-bulk");

            Route::get('master-close-single/{section}/{std}/{gp}', 'GradingController@masterCloseSingle')->name("master-close-single");

            Route::patch('update-ass-sort', 'GradingController@updateAssSort')->name("update-ass-sort");

            Route::get('upload-s3-bulk-transcript/{sec_id}/{gp_id}', 'GradingController@uploadS3BulkTranscript')->name("upload-s3-bulk-transcript");
            Route::patch('update-result-remark', 'GradingController@updateResultRemark')->name("update-result-remark");

        });
        /* End Assessment */

        Route::group(['namespace' => 'Teachers'], function () {

            /* start Teacher */
            Route::get('teacher-class-schedule-weekly/{id}', 'TeacherController@teacherClassScheduleWeekly')->name("teacher-class-schedule-weekly");
            Route::get('teacher-class-schedule-weekly-datewise/{id}', 'TeacherController@teacherClassScheduleWeeklyDatewise')->name("teacher-class-schedule-weekly-datewise");

            Route::get('teacher-home/{id}', 'TeacherController@teacherHome')->name("teacher-home");

            Route::get('search-teacher', 'TeacherController@searchTeacher')->name("search-teacher");
            Route::get('search-teachers', 'TeacherController@searchTeachers')->name("search-teachers");
            /*Route::get('search-teacher-allocation', 'TeacherController@searchTeacherAllocation')->name("search-teacher-allocation");*/
            /* Route::get('search-teacher-copy-from', 'TeacherController@searchTeacherCopyFrom')->name("search-teacher-copy-from");*/
            Route::post('save-copy-teacher-skill', 'TeacherController@saveCopyTeacherSkill')->name("save-copy-teacher-skill");
            /*Route::get('search-teacher-copy-to', 'TeacherController@searchTeacherCopyTo')->name("search-teacher-copy-to");*/
            Route::get('teacher-hours/{id}', 'TeacherController@teacherHours')->name("teacher-hours");

            Route::get('search-teacher-skills', 'TeacherController@searchTeacherSkills')->name("search-teacher-skills");

            Route::get('search-teacher-skills-new', 'TeacherController@searchTeacherSkillsNew')->name("search-teacher-skills-new");

            Route::post('save-teacher-skill-elective-subject/{tid}', 'TeacherController@saveTeacherSkillElectiveSubject')->name("save-teacher-skill-elective-subject");

            Route::post('/save-teacher-subject-capable/{tid}', 'TeacherController@saveTeacherSubjectCapable')->name("save-teacher-subject-capable");

            Route::post('/save-teacher-skill/{tid}', 'TeacherController@saveTeacherSkill')->name("save-teacher-skill");

            Route::get('/teacher-skills/{tid}', 'TeacherController@teacherSkills')->name("teacher-skills");

            Route::get('/teacher-skills-new', 'TeacherController@teacherSkillsNew')->name("teacher-skills-new");

            //Teacher-dynamic-fields
            Route::get('/teacher-dynamic-fields', 'TeacherController@teacherDynamicFields')->name("Teacher-dynamic-fields");

            //Display-Teacher-Form
            Route::get('/display-teacher-form', 'TeacherController@displayTeacherForm')->name("Display-Teacher-Form");

            //Save-New-Teacher
            Route::post('save-new-teacher', 'TeacherController@saveNewTeacher')->name("Save-New-Teacher");

            //Teacher-Applications
            Route::get('teacher-applications', 'TeacherController@teacherApplications')->name("Teacher-Applications");

            //detail-teacher
            Route::get('detail-teacher/{id}', 'TeacherController@detailTeacher')->name("detail-teacher");

            //teacher-field-value-update
            Route::put('teacher-field-value-update', 'TeacherController@teacherFieldValueUpdate')->name('teacher-field-value-update');

            Route::post('field-value-update-teacher-file', 'TeacherController@fieldValueUpdateTeacherFile')->name('field-value-update-teacher-file');

            //Teacher-Health-Record
            Route::get('teacher-health-record/{id}', 'TeacherController@teacherHealthRecord')->name("Teacher-Health-Record");

            //teacher-blood-group
            Route::post('teacher-blood-group', 'TeacherController@teacherBloodGroup')->name('teacher-blood-group');

            //teacher-routine-check-up
            Route::post('teacher-routine-check-up/{id}', 'TeacherController@teacherRoutineCheckUp')->name('teacher-routine-check-up');

            //save-teacher-attachment
            Route::post('save-teacher-attachment/{id}', 'TeacherController@saveTeacherAttachment')->name('save-teacher-attachment');

            //Teacher-Subject-Allocation-Display
            Route::get('teacher-subject-allocation-display', 'TeacherController@teacherSubjectAllocationDisplay')->name("Teacher-Subject-Allocation-Display");

            //Teacher-Subject-Allocation-skill
            Route::get('teacher-subject-allocation', 'TeacherController@teacherSubjectAllocationSkills')->name("Teacher-Subject-Allocation");

            Route::get('teacher-subject-allocation-new', 'TeacherController@teacherSubjectAllocationSkillsNew')->name("Teacher-Subject-Allocation-New");

            //Show-Subject-Allocation
            Route::post('show-subject-allocation', 'TeacherController@showSubjectAllocation')->name("Show-Subject-Allocation");

            Route::get('show-subject-allocation', 'TeacherController@teacherSubjectAllocationDisplay')->name("Show-Subject-Allocation");


            //Save-Teacher-Subject-Allocation
            Route::post('save-teacher-subject-allocation', 'TeacherController@saveTeacherSubjectAllocation')->name('Save-Teacher-Subject-Allocation');

            //change-radio-option-teacher
            Route::post('change-radio-option-teacher', 'TeacherController@changeRadioOption')->name('change-radio-option-teacher');

            //change-check-box-option-teacher
            Route::post('change-check-box-option-teacher', 'TeacherController@changeCheckBoxOption')->name('change-check-box-option-teacher');

            //change-select-box-option-student
            Route::post('change-select-box-option-teacher', 'TeacherController@changeSelectBoxOption')->name('change-select-box-option-teacher');

            Route::post('save-teacher-section-capable/{tid}', 'TeacherController@saveTeacherSectionCapable')->name('save-teacher-section-capable');

            /* end Teacher */
        });

        //pre-admission
        Route::group(['namespace' => 'PreAdmissions'], function () {

            /* start preAdmission */

            Route::get('search-pre-admission', 'PreAdmissionController@searchPreAdmission')->name("search-pre-admission");

            Route::delete('delete-pre-fees', 'PreAdmissionController@deletePreFees')->name("delete-pre-fees");

            Route::patch('update-pre-fees-status', 'PreAdmissionController@updatePreFeesStatus')->name("update-pre-fees-status");

            Route::get('update-pre-admission-form', 'PreAdmissionController@updatePreAdmissionForm')->name("update-pre-admission-form");

            Route::get('get-pre-admission-form-details', 'PreAdmissionController@getPreAdmissionFormDetails')->name("get-pre-admission-form-details");

            Route::get('get-pre-admission-forms', 'PreAdmissionController@getPreAdmissionForms')->name("get-pre-admission-forms");

            Route::get('save-pre-admission-form', 'PreAdmissionController@savePreAdmissionForm')->name("save-pre-admission-form");

            Route::get('get-pre-admission-initial-details', 'PreAdmissionController@getPreAdmissionInitialDetails')->name("get-pre-admission-initial-details");

            Route::get('pre-admission-form', 'PreAdmissionController@preAdmissionForm')->name("pre-admission-form");

            /*Route::post('save-new-pre-admission', 'PreAdmissionController@saveNewPreAdmission')->name("Save-New-Pre-Admission");*/

            //Pre-Admission-Applications
            Route::get('pre-admission-applications/{fid?}', 'PreAdmissionController@preAdmissionApplications')->name("Pre-Admission-Applications")->middleware(['permission:pre-admission-applications-read']);

            //detail-pre-admission
            Route::get('detail-pre-admission/{id}', 'PreAdmissionController@detailPreAdmission')->name("detail-pre-admission")->middleware(['permission:pre-admission-applications-read']);

            //change-application-status
            Route::post('change-application-status/{id}', 'PreAdmissionController@changeApplicationStatus')->name('change-application-status');

            //field-value-update
            Route::put('field-value-update', 'PreAdmissionController@fieldValueUpdate')->name('field-value-update');

            //change-radio-option
            Route::post('change-radio-option', 'PreAdmissionController@changeRadioOption')->name('change-radio-option');

            //change-check-box-option
            Route::post('change-check-box-option', 'PreAdmissionController@changeCheckBoxOption')->name('change-check-box-option');

            //change-select-box-option
            Route::post('change-select-box-option', 'PreAdmissionController@changeSelectBoxOption')->name('change-select-box-option');

            /* End pre admission */


            //dynamic field part

            //dy gr status
            Route::patch('update-dynamic-group-status', 'PreAdmissionController@updateDynamicGroupStatus')->name("update-dynamic-group-status");
            //dynamic field status
            Route::patch('update-dynamic-field-status', 'PreAdmissionController@updateDynamicFieldStatus')->name("update-dynamic-field-status");

            Route::patch('update-dynamic-group-fieldspergroup', 'PreAdmissionController@updateDynamicGroupFieldspergroup')->name("update-dynamic-group-fieldspergroup");


            //map-to-student
            Route::put('map-to-student', 'PreAdmissionController@mapToStudent')->name('map-to-student');

            Route::get('/display/{fid?}', 'PreAdmissionController@displayDynamicFields')->name("Display-Pre-Admission");

            Route::get('/pre', 'PreAdmissionController@getManageStudentView')->name("Pre-Admission-Dynamic-Fields")->middleware(['permission:pre-admission-dynamic-form-write']);

            Route::post('save-new-dynamic-group', 'PreAdmissionController@saveNewDynamicGroup')->name('save-new-dynamic-group');

            Route::delete('delete-dynamic-group/{id}', 'PreAdmissionController@deleteDynamicGroup')->name('delete-dynamic-group');

            Route::put('dynamic-group-name-change/{id}', 'PreAdmissionController@dynamicGroupNameChange')->name('dynamic-group-name-change');

            Route::put('dynamic-field-type-change/{fid}/{id}', 'PreAdmissionController@dynamicFieldTypeChange')->name('dynamic-field-type-change');

            //delete-dynamic-field
            Route::delete('delete-dynamic-field/{id}', 'PreAdmissionController@deleteDynamicField')->name('delete-dynamic-field');

            //dynamic-label-name-change
            Route::put('dynamic-label-name-change/{id}', 'PreAdmissionController@dynamicLabelNameChange')->name('dynamic-label-name-change');

            //dynamic-options
            Route::put('dynamic-options/{id}', 'PreAdmissionController@dynamicOptions')->name('dynamic-options');

            //save-new-dynamic-field
            Route::post('save-new-dynamic-field/', 'PreAdmissionController@saveNewDynamicField')->name('save-new-dynamic-field');

            //dynamic-validation-type-change
            Route::put('dynamic-validation-type-change', 'PreAdmissionController@dynamicValidationTypeChange')->name('dynamic-validation-type-change');

            //dynamic-rule-type-change
            Route::put('dynamic-rule-type-change', 'PreAdmissionController@dynamicRuleTypeChange')->name('dynamic-rule-type-change');


            //sort-dynamic-fields
            Route::post('sort-dynamic-fields', 'PreAdmissionController@sortDynamicFields');

            //sort-dynamic-fields1
            Route::post('sort-dynamic-fields1', 'PreAdmissionController@sortDynamicFields1')->name('sort-dynamic-fields1');

            //sort-dynamic-groups
            Route::post('sort-dynamic-groups', 'PreAdmissionController@sortDynamicGroups');

            //sort-dynamic-groups1
            Route::post('sort-dynamic-groups1', 'PreAdmissionController@sortDynamicGroups1')->name('sort-dynamic-groups1');

            Route::patch('dynamic-char-limit-change', 'PreAdmissionController@dynamicCharLimitChange')->name('dynamic-char-limit-change');

            Route::patch('dynamic-otp-field-change', 'PreAdmissionController@dynamicOtpFieldChange')->name('dynamic-otp-field-change');

            Route::get('form-terms/{fid?}', 'PreAdmissionController@formTerms')->name('form-terms');

            Route::patch('update-terms-conditions-pre-admission-form', 'PreAdmissionController@updateTermsConditionsPreAdmissionForm')->name('update-terms-conditions-pre-admission-form');

            /* end dynamic field part */

        });

        //Route::get('/', 'Leave\LeaveController@leave')->name('/');
        //dept-class
        Route::group(['namespace' => 'DeptClass'], function () {

            //academic
            Route::get('retrieve-academic', 'DeptClassController@retrieveAcademic')->name("retrieve-academic");

            //section start
            Route::post('update-session-section', 'DeptClassController@updateSessionSection')->name('update-session-section');

            //section end

            //class start
            Route::post('update-session-class', 'DeptClassController@updateSessionClass')->name('update-session-class');

            Route::patch('update-class', 'DeptClassController@updateClass')->name('update-class');

            Route::get('retrieve-class-details', 'DeptClassController@retrieveClassDetails')->name('retrieve-class-details');

            //class end


            //specialization start

            Route::delete('specialization-delete', 'DeptClassController@specializationDelete')->name('specialization-delete');

            Route::post('update-session-specialization', 'DeptClassController@updateSessionSpecialization')->name('update-session-specialization');

            Route::patch('update-specialization', 'DeptClassController@updateSpecialization')->name('update-specialization');

            Route::get('retrieve-specialization-details', 'DeptClassController@retrieveSpecializationDetails')->name('retrieve-specialization-details');

            //specialization end

            //course start

            Route::delete('course-delete', 'DeptClassController@courseDelete')->name('course-delete');

            Route::patch('update-course', 'DeptClassController@updateCourse')->name('update-course');

            Route::get('retrieve-course-detail', 'DeptClassController@retrieveCourseDetail')->name('retrieve-course-detail');

            //course end

            //subjects start
            Route::patch('update-subject', 'DeptClassController@updateSubject')->name('update-subject');

            Route::get('get-subject-detail', 'DeptClassController@getSubjectDetail')->name('get-subject-detail');

            //subjects end

            //dept
            Route::post('update-session-course', 'DeptClassController@updateSessionCourse')->name('update-session-course');

            Route::post('update-session-department', 'DeptClassController@updateSessionDepartment')->name('update-session-department');

            Route::patch('update-department', 'DeptClassController@updateDepartment')->name('update-department');

            Route::get('retrieve-dept-details', 'DeptClassController@retrieveDeptDetails')->name('retrieve-dept-details');


            //academic
            Route::get('academic', 'DeptClassController@academic')->name('academic');

            Route::post('retrieve-class-sections', 'DeptClassController@retrieveClassSections')->name('retrieve-class-sections');

            Route::get('retrieve-base-subject', 'DeptClassController@retrieveBaseSubject')->name('retrieve-base-subject');

            Route::delete('unallocate-class-subject', 'DeptClassController@unallocateClassSubject')->name('unallocate-class-subject');

            Route::post('save-link-class-subject', 'DeptClassController@saveLinkClassSubject')->name('save-link-class-subject');

            Route::post('save-elective-subject-link-class-subject', 'DeptClassController@saveElectiveSubjectLinkClassSubject')->name('save-elective-subject-link-class-subject');

            Route::post('save-class-subject-category', 'DeptClassController@saveClassSubjectCategory')->name('save-class-subject-category');

            Route::get('get-class-subject-category', 'DeptClassController@getClassSubjectCategory')->name('get-class-subject-category');

            Route::get('link-class-subject/{cid}', 'DeptClassController@linkClassSubject')->name('link-class-subject');

            Route::get('retrieve-base-class', 'DeptClassController@retrieveBaseClass')->name('retrieve-base-class');

            Route::get('courses', 'DeptClassController@courses')->name('courses');

            Route::post('save-course', 'DeptClassController@saveCourse')->name('save-course');

            Route::get('specializations', 'DeptClassController@specializations')->name('specializations');

            Route::post('save-specialization', 'DeptClassController@saveSpecialization')->name('save-specialization');

            Route::get('retrieve-special', 'DeptClassController@retrieveSpecial')->name('retrieve-special');

            Route::get('/demo-dept', 'DeptClassController@demoDept')->name('demo-dept');

            Route::get('widgets', 'DeptClassController@widget')->name('widgets');

            Route::get('/', 'DeptClassController@dashboard')->name('dashboard');
            Route::get('/dashboard', 'DeptClassController@secondDashboard')->name('dashboard-second');

            Route::get('get-informative-dashboard-detail', 'DeptClassController@getInformativeDashboardDetail')->name('get-informative-dashboard-detail');

            Route::get('dashboard-search', 'DeptClassController@dashboardSearch')->name('dashboard-search');
            Route::get('dashboard-search-teacher-student-staff', 'DeptClassController@dashboardSearchTeacherStudentStaff')->name('dashboard-search-teacher-student-staff');

            // academic process
            Route::get('/academic-process', 'DeptClassController@academicProcess')->name('academic-process');

            //department
            Route::get('/allDept', 'DeptClassController@index')->name('allDept');
            //Route::get('/aa', 'DeptClassController@index')->name('allDept');

            Route::post('save-dept', 'DeptClassController@saveDept')->name('save-dept');
            //dept-delete
            Route::delete('dept-delete/', 'DeptClassController@deptDelete')->name('dept-delete')->middleware(['permission:department-write']);

            //update-Dept-Name
            Route::put('update-dept-name', 'DeptClassController@updateDeptName')->name('update-dept-name');

            //class
            Route::get('all-classes/{id?}', 'DeptClassController@allClasses')->name('all-classes')->middleware(['permission:class-read']);

            Route::post('save-class', 'DeptClassController@saveClass')->name('save-class');

            Route::post('add-level', 'DeptClassController@addLevel')->name('add-level');

            //update-Class-Name
            Route::put('update-class-name', 'DeptClassController@updateClassName')->name('update-Class-Name');

            Route::put('update-class-level', 'DeptClassController@updateClassLevel')->name('update-Class-level');

            //update-Class-Code
            Route::put('update-class-code', 'DeptClassController@updateClassCode')->name('update-Class-Code');

            //class-delete
            Route::delete('class-delete/', 'DeptClassController@classDelete')->name('class-delete');

            Route::delete('class-unlink/', 'DeptClassController@classUnlink')->name('class-unlink');

            //class-student-limit-update
            Route::put('class-student-limit-update', 'DeptClassController@classStudentLimitUpdate')->name('class-student-limit-update');

            //class no dept
            Route::get('all-classes-no-dept/{id?}', 'DeptClassController@allClassesNoDept')->name('all-classes-no-dept');

            Route::post('save-class-no-dept/', 'DeptClassController@saveClassNoDept')->name('save-class-no-dept');

            //section
            Route::get('all-section/{id}', 'DeptClassController@allSection')->name('all-section');

            Route::get('all-sections', 'DeptClassController@allSections')->name('all-sections');

            Route::post('save-section/{id}', 'DeptClassController@saveSection')->name('save-section');

            //section-delete
            Route::delete('section-delete/', 'DeptClassController@sectionDelete')->name('section-delete');

            //subject-delete
            Route::delete('subject-delete', 'DeptClassController@subjectDelete')->name('subject-delete');

            //update-Section-Name
            Route::put('update-section-name', 'DeptClassController@updateSectionName')->name('update-Section-Name');

            //update-Section-Code
            Route::put('update-section-code', 'DeptClassController@updateSectionCode')->name('update-Section-Code');

            Route::put('update-section-description', 'DeptClassController@updateSectionDescription')->name('update-section-description');

            //section-student-limit-update
            Route::put('section-student-limit-update', 'DeptClassController@sectionStudentLimitUpdate')->name('section-student-limit-update');


            //subject
            Route::get('all-subject', 'DeptClassController@allSubject')->name('all-subject');

            Route::post('save-subject', 'DeptClassController@saveSubject')->name('save-subject');

            //update-subject-type
            Route::put('update-subject-type', 'DeptClassController@updateSubjectType')->name('update-subject-type');

            //elective-subject-student-limit-update
            Route::put('elective-subject-student-limit-update', 'DeptClassController@electiveSubjectStudentLimitUpdate')->name('elective-subject-student-limit-update');

            //update-Subject-Name
            Route::put('update-subject-name', 'DeptClassController@updateSubjectName')->name('update-Subject-Name');

            //update-Subject-Code
            Route::put('update-subject-code', 'DeptClassController@updateSubjectCode')->name('update-Subject-Code');

            //update-Subject-Credit
            Route::put('update-subject-credit', 'DeptClassController@updateSubjectCredit')->name('update-Subject-Credit');

            Route::patch('update-type-status', 'DeptClassController@updateTypeStatus')->name("update-type-status");

            Route::patch('update-section-teacher', 'DeptClassController@updateSectionTeacher')->name("update-section-teacher");

            Route::get('unique-id-name', 'DeptClassController@uniqueIdName')->name("unique-id-name");

            Route::patch('update-subject-credit-class', 'DeptClassController@updateSubjectCreditClass')->name('update-subject-credit-class');
            /*  Route::get('search-teachers', 'DeptClassController@searchTeachers')->name("search-teachers");*/

            Route::get('class-teacher-mapping', 'DeptClassController@classTeacherMapping')->name('class-teacher-mapping');
            /*Route::get('search-primary-teacher', 'DeptClassController@searchPrimaryTeacher')->name('search-primary-teacher');
            Route::get('search-secondary-teacher', 'DeptClassController@searchSecondaryTeacher')->name('search-secondary-teacher');*/
            Route::get('save-class-teacher', 'DeptClassController@saveClassTeacher')->name('save-class-teacher');
            Route::get('retrieve-section-id', 'DeptClassController@retrieveTeacher')->name('retrieve-section-id');
            /*Route::get('search-hod', 'DeptClassController@searchHOD')->name("search-hod");*/
            Route::get('assign-teacher/{id}', 'DeptClassController@assignTeacher')->name('assign-teacher');
            Route::post('save-assign-teacher', 'DeptClassController@saveAssignTeacher')->name('save-assign-teacher');
            Route::post('update-department-hod', 'DeptClassController@saveAssignHOD')->name('update-department-hod');

            Route::patch('update-class-subject-position', 'DeptClassController@updateClassSubjectPosition')->name('update-class-subject-position');

            Route::post('save-category-academic', 'DeptClassController@saveCategory')->name('save-category-academic');
            Route::post('save-session-category', 'DeptClassController@saveSessionCategory')->name('save-session-category');

            Route::get('retrieve-elective-subject', 'DeptClassController@retrieveElectiveSubject')->name('retrieve-elective-subject');

            Route::delete('cat-delete/', 'DeptClassController@catDelete')->name('cat-delete');

            Route::patch('update-class-fourth', 'DeptClassController@updateClassFourth')->name('update-class-fourth');

            Route::put('update-Min', 'DeptClassController@updateMin')->name('update-Min');

            Route::put('update-Max', 'DeptClassController@updateMax')->name('update-Max');

            Route::get('Retreive-Min-Max', 'DeptClassController@RetreiveMinMax')->name('Retreive-Min-Max');

            Route::get('show-assigned-students/{SubId}/{ClassId}', 'DeptClassController@showAssignedStudents')->name('show-assigned-students');

            Route::post('show-assigned-students-all', 'DeptClassController@showAssignedStudentsAll')->name('show-assigned-students-all');

            Route::post('show-assigned-students-all-classwise', 'DeptClassController@showAssignedStudentsAllClasswise')->name('show-assigned-students-all-classwise');

            Route::patch('save-subject-enable-disable', 'DeptClassController@SaveSubjectEnableDisable')->name('save-subject-enable-disable');

            Route::patch('save-subject-mandatory', 'DeptClassController@saveSubjectMandatory')->name('save-subject-mandatory');

            Route::post('copy-class-section', 'DeptClassController@CopyClassSection')->name('copy-class-section');

            Route::post('copy-category', 'DeptClassController@CopyCategory')->name('copy-category');

            Route::post('copy-core-subject', 'DeptClassController@CopyCoreSubject')->name('copy-core-subject');

            Route::post('copy-elective-subject', 'DeptClassController@CopyElectiveSubject')->name('copy-elective-subject');

            Route::patch('retrieve-sess-id', 'DeptClassController@RetrieveSessId')->name('retrieve-sess-id');

            Route::patch('retrieve-core-subject-sess-id', 'DeptClassController@RetrieveCoreSubjectSessId')->name('retrieve-core-subject-sess-id');

            Route::patch('retrieve-elective-subject-sess-id', 'DeptClassController@RetrieveElectiveSubjectSessId')->name('retrieve-elective-subject-sess-id');

            Route::get('copy-academic', 'DeptClassController@copyAcademic')->name('copy-academic');

            Route::post('roll-no-sort', 'DeptClassController@rollNoSort')->name('roll-no-sort');

            Route::post('roll-no-sort-classwise', 'DeptClassController@rollNoSortClasswise')->name('roll-no-sort-classwise');

            Route::delete('section-unlink/', 'DeptClassController@sectionUnlink')->name('section-unlink');

            Route::get('statistics-student', 'DeptClassController@statisticsStudent')->name('statistics-student');

            Route::get('statistics-teacher', 'DeptClassController@statisticsTeacher')->name('statistics-teacher');

            Route::get('statistics-staff', 'DeptClassController@statisticsStaff')->name('statistics-staff');

            Route::get('online_users', 'DeptClassController@onlineUsers')->name('online_users');

            Route::get('retrieve-library-summary', 'DeptClassController@retrieveLibrarySummary')->name('retrieve-library-summary');

            Route::get('retrieve-birthday-summary', 'DeptClassController@retrieveBirthdaySummary')->name('retrieve-birthday-summary');

        });

        //library
        Route::get('issued_books', 'Library\LibraryMgmtController@issuedBook')->name("issued_books");
        Route::post('issued_books', 'Library\LibraryMgmtController@searchIssuedBook')->name("search-issued_books");

        Route::post('library-import', 'Library\LibraryMgmtController@libraryImport')->name("library-import");


        Route::group(['namespace' => 'Library', 'prefix' => 'library'], function () {

            Route::group(['middleware' => ['permission:library-write'], 'prefix' => 'book'], function () {
                Route::get('library-add-stock', 'LibraryMgmtController@libraryAddStock')->name("library-add-stock");

                Route::get('library-export', 'LibraryMgmtController@libraryExport')->name("library-export");

                Route::get('library-sample', 'LibraryMgmtController@exportSample')->name("library-sample");

                Route::post('delete-book', 'LibraryMgmtController@deleteBook')->name('delete.book');

                Route::group(['prefix' => 'publisher'], function () {

                    // all publisher list
                    Route::get('all', 'LibraryMgmtController@getAllPublisher')->name('all-publisher-get');
                    //save publisher data
                    Route::post('save', 'LibraryMgmtController@addPublisherPost')->name('save-publisher-post');
                    // edit publisher details
                    Route::post('edit', 'LibraryMgmtController@editPublisherDetails')->name('edit-publisher-post');
                    // delete publisher
                    Route::post('delete', 'LibraryMgmtController@deletePublisherDetails')->name('delete-publisher-post');

                    Route::get('publisher-detail', 'LibraryMgmtController@publisherDetail')->name('publisher-detail');
                });

                Route::group(['prefix' => 'author'], function () {

                    // all author list
                    Route::get('all', 'LibraryMgmtController@getAllAuthorList')->name('all-author-get');
                    //save author data
                    Route::post('save', 'LibraryMgmtController@addAuthorPostSave')->name('save-author-post');
                    // edit author details
                    Route::post('edit', 'LibraryMgmtController@editAuthorDetails')->name('edit-author-post');
                    // delete author
                    Route::post('delete', 'LibraryMgmtController@deleteAuthorDetails')->name('delete-author-post');

                    Route::get('details', 'LibraryMgmtController@authorDetails')->name('author-details');

                });

                Route::group(['prefix' => 'category'], function () {

                    // all book category list
                    Route::get('all', 'LibraryMgmtController@getAllBookCategory')->name('all-book-category-get');
                    //save book-category
                    Route::post('/save', 'LibraryMgmtController@addBookCategorySave')->name('save-book-category-post');
                    // edit book-category details
                    Route::post('edit', 'LibraryMgmtController@editBookCategoryPost')->name('edit-book-category-post');
                    // dynamic Field for book category
                    Route::get('field-group/{bookCatId}', 'LibraryMgmtController@viewFieldGroupForBookCategoryGET')->name('view.field.group.for.book.category');
                    // delete book-category
                    Route::post('delete', 'LibraryMgmtController@deleteBookCategoryGET')->name('delete-book-category-get');

                });

                Route::any('list', 'LibraryMgmtController@viewAllBookListANY')->name('view.all.book.list');

                Route::post('save-publisher-book-view', 'LibraryMgmtController@savePublisherBookView')->name('save-publisher-book-view');

                Route::post('save-category-book-view', 'LibraryMgmtController@saveCategoryBookView')->name('save-category-book-view');

                Route::post('save-author-book-view', 'LibraryMgmtController@saveAuthorBookView')->name('save-author-book-view');

                Route::post('save-vendor-book-stock-view', 'LibraryMgmtController@saveVendorBookStockView')->name('save-vendor-book-stock-view');

                // Ajax fetch book dynamic field group
                Route::get('fetch-dynamic-field-group', 'LibraryMgmtController@fetchBookDynamicFieldGroupGET')->name('fetch.book.dynamic.field.group');

                Route::post('add-new', 'LibraryMgmtController@addNewBookPOST')->name('save.new.book');

                // ajax fetch book details with dynamic book field content
                Route::get('get-details', 'LibraryMgmtController@getBookDetailsGET')->name('get.book.details');

                Route::post('update-details', 'LibraryMgmtController@updateBookDetailsPOST')->name('update.book.details');
                Route::get('retrieve-select-book', 'LibraryMgmtController@retrieveSelectBook')->name('retrieve-select-book');
                Route::post('delete-select-book', 'LibraryMgmtController@deleteSelectBook')->name('delete-select-book');

                Route::group(['prefix' => 'stocks'], function () {
                    Route::get('view', 'LibraryMgmtController@viewBookStockGET')->name('view.book.stocks');

                    Route::post('add', 'LibraryMgmtController@addBookStockPOST')->name('add.book.stock');
                    Route::get('check-n-show-quantity/{bookId}', 'LibraryMgmtController@checkNShowBookStockQuantityGET')->name('check.n.show.book.stock.quantity');
                });

                Route::group(['prefix' => 'damaged'], function () {
                    Route::get('view', 'LibraryMgmtController@getAllDamagedBooks')->name('view.book.damaged');
                    Route::get('copies/{id}', 'LibraryMgmtController@damagedCopies')->name('view.book.damaged.copies');
                });

                Route::group(['prefix' => 'copies'], function () {

                    Route::post('print-barcode', 'LibraryMgmtController@printBarcode')->name('print-barcode');

                    Route::get('list/{status}/{bookId}/{bsid}', 'LibraryMgmtController@viewBookCopiesGET')->name('view.book.copies');

                    Route::get('fetch-by-ref', 'LibraryMgmtController@fetchBookCopyListByBookIdGET')->name('fetch.book.copy.list.by.book.id');

                    Route::get('fetch-damage', 'LibraryMgmtController@fetchBookActiveDamageByBookIdGET')->name('fetch.book.active.damage.by.book.copy.id');

                    Route::get('get-book-copy', 'LibraryMgmtController@editBookCopyDetails')->name('get.book.copy.details');

                    Route::post('delete-copy', 'LibraryMgmtController@deleteBookCopy')->name('delete.book.copy');
                    Route::get('view-book-copy-details/{book_copy_id}', 'LibraryMgmtController@viewBookCopyDetails')->name('view-book-copy-details');

                });

                Route::group(['prefix' => 'members'], function () {
                    Route::get('delete-member', 'LibraryMemberMgmtController@deleteMember')->name("delete-member");


                    Route::any('list', 'LibraryMemberMgmtController@viewLibraryMemberListANY')->name('view.library.member.list');

                    Route::post('register', 'LibraryMemberMgmtController@registerLibraryMemberPOST')->name('register.library.member');

                    Route::get('get-member-name', 'LibraryMemberMgmtController@getMemberNameByMemberTypeGET')->name('get.member.name.by.member.type');

                    Route::get('search', 'LibraryMemberMgmtController@searchLibraryMemberGET')->name('search.library.member');

                    Route::get('fetch', 'LibraryMemberMgmtController@fetchMemberInfoByIdGET')->name('fetch.member.info.by.id');

                    Route::post('delete', 'LibraryMemberMgmtController@deleteLibraryMember')->name('delete.member.info.by.id');

                    Route::post('enable', 'LibraryMemberMgmtController@enableLibraryMember')->name('enable.member.info.by.id');

                    Route::post('renew', 'LibraryMemberMgmtController@renewLibraryMember')->name('renew.member.info.by.id');

                    Route::get('issue-history', 'LibraryMemberMgmtController@memberBookIssueHistory')->name('issue.history.member.by.id');


                });

                Route::group(['prefix' => 'issue', 'middleware' => 'add.library.settings'], function () {

                    Route::any('view', 'LibraryMgmtController@viewBookIssueANY')->name('view.book.issue');

                    Route::post('search', 'LibraryMgmtController@searchForIssuedBookPOST')->name('search.for.issued.book');

                    Route::get('fetch', 'LibraryMgmtController@fetchBookIssueHistoryOfMemberGET')->name('fetch.book.issue.history.of.member');

                    Route::group(['prefix' => 'cart'], function () {

                        Route::get('add', 'LibraryMgmtController@addBookCopyToIssueCartGET')->name('add.book.copy.to.issue.cart');

                        Route::get('add-check', 'LibraryMgmtController@checkBookCopyMoreThanOne')->name('check.book.copy.to.issue.cart');

                        Route::get('refresh', 'LibraryMgmtController@refreshBookIssueCartGET')->name('refresh.book.issue.cart');

                        Route::get('remove', 'LibraryMgmtController@removeBookFromCartGET')->name('remove.book.from.cart');

                        Route::post('issue', 'LibraryMgmtController@issueBooksFromBookCartPOST')->name('issue.books.from.book.cart');
                    });

                });

                Route::group(['prefix' => 'return', 'middleware' => 'add.library.settings'], function () {

                    Route::get('view', 'LibraryMgmtController@viewBookReturnGET')->name('view.book.return');

                    Route::get('search', 'LibraryMgmtController@searchForBookReturnGET')->name('search.book.for.return');

                    Route::get('fetch', 'LibraryMgmtController@fetchBookInfoForReturnGET')->name('fetch.book.info.for.return');

                    Route::post('submit', 'LibraryMgmtController@submitBookReturnPOST')->name('submit.book.return');

                });

            });

            Route::group(['prefix' => 'book'], function () {
                Route::group(['prefix' => 'request'], function () {

                    Route::get('view', 'LibraryMgmtController@viewBookRequestGET')->name('view.book.request');

                });

                Route::group(['prefix' => 'wish-list'], function () {
                    Route::post('add', 'LibraryMgmtController@addBookToWishListPOST')->name('add.book.to.wish.list');
                    Route::get('fetch', 'LibraryMgmtController@fetchBookWishListGET')->name('fetch.book.wish.list');
                    Route::get('remove', 'LibraryMgmtController@removeBookFromWishListGET')->name('remove.book.from.wish.list');

                });

                Route::get('search-to-issue', 'LibraryMgmtController@searchBookToIssueGET')->name('search.book.to.issue');
                Route::get('fetch-info', 'LibraryMgmtController@fetchBookInfoByRefNRefTypeGET')->name('fetch.book.info.by.ref.n.ref.type');

            });

        });
        //settings
        Route::group(['namespace' => 'Settings', 'prefix' => 'settings'], function () {

            Route::get('view', 'SettingsMgmtControler@viewLibrarySettingsGET')->name('view.library.settings');

            Route::post('save', 'SettingsMgmtControler@saveLibrarySettingsPOST')->name('save.library.settings');

        });

        //training & placement
        Route::group(['namespace' => 'TrainingPlacement', 'prefix' => 'trainingplacement'], function () {

            Route::group(['prefix' => 'training'], function () {

                Route::get('training', 'TrainingController@trainingPage')->name('get-training');
                Route::post('training', 'TrainingController@saveTraining')->name('post-training');
                Route::post('delete', 'TrainingController@deleteTraining')->name('delete-training');
                Route::get('get-class', 'TrainingController@getClasses')->name('get-class-ajax');
                Route::get('get-section', 'TrainingController@getSection')->name('get-section-ajax');
                Route::get('all-training', 'TrainingController@allTraining')->name('all-training');
                Route::get('training-detail-ajax', 'TrainingController@trainingDetailAjax')->name('get-training-detail-ajax');
                Route::post('enroll-training', 'TrainingController@enrollStudentTraining')->name('post-enroll-training');
                Route::get('all-applicants/{id}', 'TrainingController@allApplicant')->name('get-all-applicants');
                Route::post('accept-reject-applicant', 'TrainingController@acceptRejectApplicant')->name('ajax-accept-reject-applicant');
                Route::post('accept-reject-all-applicant', 'TrainingController@acceptRejectAllApplicant')->name('ajax-accept-reject-all-applicant');
                Route::get('build-training-questionaire', 'TrainingController@trainingQuestionaire')->name('get-build-training-questionaire');
                Route::post('save-training-questionaire', 'TrainingController@saveTrainingQuestion')->name('post-training-questionaire');
                Route::post('delete-question', 'TrainingController@deleteQuestion')->name('delete-questionaire');
                Route::get('build-training-question/{id}', 'TrainingController@buildTrainingQuestionaire')->name('build-training-questionaire');
                Route::post('build-training-question', 'TrainingController@postBuildTrainingQuestionaire')->name('post-build-training-questionaire');
                Route::get('feedback/{id}', 'TrainingController@studentFeedback')->name('get-feedback');
                Route::post('feedback', 'TrainingController@saveStudentFeedback')->name('post-feedback');
                Route::get('preview/{id}', 'TrainingController@previewTrainingQuestionaire')->name('get-preview');
                Route::post('delete-training-question', 'TrainingController@deleteFeedbackQuestionTraining')->name('post-delete-training-question');
                Route::get('student-feedback', 'TrainingController@displayStudentFeedback')->name('get-student-feedback');
                Route::get('training-ajax', 'TrainingController@trainingDetailsAjax')->name('get-training-ajax');
                Route::post('edit-training', 'TrainingController@editTraining')->name('post-edit-training');
            });


            Route::group(['prefix' => 'placement'], function () {

                Route::get('manage-placement', 'PlacementController@managePlacement')->name('get-manage-placement');
                Route::post('save-job-post', 'PlacementController@saveJobPost')->name('post-save-job-post');
                Route::post('save-job-post-applicable', 'PlacementController@jobPostApplicable')->name('post-save-job-post-applicable');
                Route::post('edit-job-post', 'PlacementController@editJobPost')->name('post-edit-job-post');
                Route::post('delete-job', 'PlacementController@deleteJobPost')->name('delete-job-post');
                Route::get('job-post', 'PlacementController@jobPostPage')->name('get-job-post');
                Route::post('apply-job-post', 'PlacementController@applyForJob')->name('post-apply-job-post');
                Route::get('job-applicants/{id}', 'PlacementController@getAllJobApplicants')->name('get-all-job-applicants');
                Route::get('job-applicants-detail-ajax', 'PlacementController@getStudentDetailsAjax')->name('get-all-job-applicants-detail-ajax');
                Route::post('job-applicants-action-ajax', 'PlacementController@acceptRejectJobApplication')->name('job-applicants-action-ajax-post');
                Route::post('interview-scheduler', 'PlacementController@interviewScheduler')->name('interview-scheduler-post');
                Route::get('interview-detail', 'PlacementController@interviewScheduleDetail')->name('interview-detail-get');
                Route::post('interview-invitation', 'PlacementController@inviteStudentInterview')->name('interview-invitation-post');
                Route::get('applicant-interview/{id}', 'PlacementController@applicantInterviewPage')->name('get-applicant-interview');
                Route::post('pass-interview', 'PlacementController@interviewRoundPass')->name('post-pass-interview');
                Route::get('interview-ajax', 'PlacementController@interviewProgress')->name('interview-ajax-get');
                Route::get('get-job-feedback/{id}', 'PlacementController@buildJobFeedback')->name('get-job-feedback');
                Route::post('assign-job-feedback', 'PlacementController@assignedJobQuestionFeedback')->name('assign-job-feedback');
                Route::post('delete-job-feedback', 'PlacementController@deleteAssignedQuestion')->name('delete-job-feedback-post');
                Route::get('preview-job-feedback/{id}', 'PlacementController@previewFeedbackForm')->name('preview-job-feedback-get');
                Route::get('job-feedback/{id}', 'PlacementController@feedbackFormPage')->name('job-feedback-get');
                Route::post('save-job-feedback', 'PlacementController@saveStudentFeedback')->name('save-job-feedback');
                Route::get('display-job-feedback', 'PlacementController@displayStudentFeedback')->name('display-job-feedback');
                Route::get('job-detail-ajax', 'PlacementController@jobDetailAjax')->name('get-job-detail-ajax');
                Route::post('edit-job', 'PlacementController@editJobPost')->name('post-edit-job');
            });
        });

        //cafeteria
        Route::group(['namespace' => 'Cafeteria'], function () {
            Route::get('/cafe-manage', 'CafeteriaController@getManageCafeteriaPage')->name('cafe-manage');
            Route::post('/cafe-save', 'CafeteriaController@saveNewCafeteria')->name('cafe-save');
            Route::put('/cafe-name-update', 'CafeteriaController@updateCafeName')->name('cafe-name-update');
            Route::put('/cafe-phone-update', 'CafeteriaController@updateCafePhone')->name('cafe-phone-update');
            Route::get('/cafe-manage-menu/{id}', 'CafeteriaController@addManagerCafeteria')->name('cafe-manage-menu');
            Route::post('/save-item-category', 'CafeteriaController@addItemCategoryCafe')->name('save-item-category');
            Route::get('/save-food-item/{id}', 'CafeteriaController@saveFoodItemUnderCategory')->name('save-food-item');
            Route::put('/category-name-update', 'CafeteriaController@updateCategoryName')->name('category-name-update');
            Route::post('/save-food-item-post', 'CafeteriaController@saveFoodItemUnderCategoryPost')->name('save-food-item-post');
            Route::delete('/delete-food-item', 'CafeteriaController@deleteFoodItem')->name('delete-food-item');
            Route::post('/update-food-item-item', 'CafeteriaController@updateFoodItemStock')->name('update-food-item-item');
            Route::get('/serving-category', 'CafeteriaController@manageServingCategory')->name('serving-category');
            Route::post('/save-serving-category', 'CafeteriaController@saveServingCategory')->name('save-serving-category');
            Route::delete('/delete-serving-category', 'CafeteriaController@deleteServingCategory')->name('delete-serving-category');
            Route::post('/edit-serving-category', 'CafeteriaController@editServingCategory')->name('edit-serving-category');
            Route::get('/manage-everyday-menu/{id}', 'CafeteriaController@manageEverydayMenu')->name('manage-everyday-menu');
            Route::post('/manage-everyday-menu-post', 'CafeteriaController@postEverydayMenu')->name('manage-everyday-menu-post');
            Route::delete('/delete-everyday-menu-item', 'CafeteriaController@deleteEverydayMenuItem')->name('delete-everyday-menu-item');
            Route::get('/display-cafe', 'CafeteriaController@displayCafe')->name('display-cafe');
            Route::get('/display-menu/{id}', 'CafeteriaController@displayMenuCafe')->name('display-menu');
            Route::delete('/disable-category', 'CafeteriaController@enableDisableFoodCategory')->name('disable-category');
            Route::delete('/disable-cafeteria', 'CafeteriaController@enableDisableCafeteria')->name('disable-cafeteria');
            Route::get('/list-cafeteria-menu', 'CafeteriaController@cafeteriaListEverydayMenu')->name('list-cafeteria-menu');

            //cart
            Route::post('/add-to-cart', 'CafeteriaController@addToCartCafe')->name('add-to-cart');
            Route::get('/show-cart/{id}', 'CafeteriaController@ShowInCart')->name('show-cart');
            Route::post('/edit-in-cart', 'CafeteriaController@editItemInCart')->name('edit-in-cart');
            Route::post('/order-now', 'CafeteriaController@OrderFromCafeteria')->name('order-now');
            Route::get('/order-now-page/{id}', 'CafeteriaController@getOrderIDPage')->name('order-now-page');
            Route::get('/all-orders', 'CafeteriaController@getAllOrdersListCafe')->name('all-orders');

            //my orders
            Route::get('/my-orders', 'CafeteriaController@myOrders')->name('my-orders');
            //accept order
            Route::post('/accept-orders', 'CafeteriaController@acceptOrderManager')->name('accept-orders');
            //change order status
            Route::put('/change-order-status', 'CafeteriaController@changeOrderStatusAjax')->name('change-order-status');
            //cancel order
            Route::post('/cancel-order', 'CafeteriaController@cancelMyOrder')->name('cancel-order');
            //reorder
            Route::get('/reorder-previous/{id}', 'CafeteriaController@reorderFromMyCart')->name('reorder-previous');
            //reject
            Route::post('/cannot-accept', 'CafeteriaController@rejectOrderManager')->name('reject-order');
            //reorder-ajax
            Route::post('/reorder-check-ajax', 'CafeteriaController@checkIfCartEmpty')->name('reorder-check-ajax');
            //empty cart to reorder
            Route::delete('/reorder-empty-cart-ajax', 'CafeteriaController@emptyCartAjax')->name('reorder-empty-cart-ajax');
            //edit item details
            Route::post('/edit-item-detail', 'CafeteriaController@editItemDetails')->name('post-edit-item-detail');

        });


        //complain
        Route::group(['namespace' => 'Complain'], function () {
            Route::get('/all-complain', 'ComplainController@getAllComplains')->name('all-complain');
            Route::get('/my-complain', 'ComplainController@myComplains')->name('my-complain');
            Route::get('/assign-complain', 'ComplainController@assignComplains')->name('assign-complain');
            Route::get('/complain-manager', 'ComplainController@complainManager')->name('complain-manager');
            Route::get('/complain-category', 'ComplainController@complainCategory')->name('complain-category');
            Route::post('/edit-complain-category', 'ComplainController@editComplainCategory')->name('edit-complain-category');
            Route::post('/save-complain-category', 'ComplainController@saveComplainCategory')->name('save-complain-category');
            Route::post('/save-head-complain-category', 'ComplainController@assignHeadComplainCategory')->name('save-head-complain-category');
            //        Route::get('/get-complain-category-head','ComplainController@complainHeadDeleteAjax')->name('get-complain-category-head');
            Route::get('/add-complain', 'ComplainController@complainForm')->name('add-complain');
            Route::post('/add-complain-post', 'ComplainController@addComplainPost')->name('add-complain-post');
            //Route::get('retrieve-base-class', 'ComplainController@retrieveBaseClass')->name('retrieve-base-class');
            Route::get('retrieve-section-complain', 'ComplainController@retrieveSection')->name('retrieve-section-complain');
            Route::get('display-section-complain', 'ComplainController@displayStudent')->name('display-section-complain');
            Route::get('get-all-users/{type}/{id}', 'ComplainController@getAllUsers')->name('get-all-users');
            Route::post('dis-en-category', 'ComplainController@enableDisableCategory')->name('dis-en-category');
            Route::get('get-teacher/{type}', 'ComplainController@getTeachers')->name('get-teacher');
            Route::get('complain-details/{tid}/{com}', 'ComplainController@complainDetails')->name('complain-details');
            Route::post('complain-assign/{com}', 'ComplainController@assignComplain')->name('complain-assign');
            Route::post('complain-visible', 'ComplainController@complainVisible')->name('complain-visible');
            Route::post('update-complain-status', 'ComplainController@updateComplainStatus')->name('update-complain-status');
            Route::post('update-complain-feedback', 'ComplainController@complainFeedback')->name('update-complain-feedback');
            Route::post('complain-again', 'ComplainController@complainAgainstComplain')->name('complain-again');
            Route::post('complain-assessment/{com}', 'ComplainController@complainAssessment')->name('complain-assessment');
        });

        //Admin
        Route::group(['namespace' => 'Admin'], function () {
            Route::get('user-active', 'AdminController@userActive')->name('user-active');

            Route::get('user-group', 'AdminController@userGroup')->name('user-group');

            Route::post('save-new-user-group', 'AdminController@saveNewUserGroup')->name('save-new-user-group');

            Route::delete('delete-user-group', 'AdminController@deleteUserGroup')->name('delete-user-group');

        });

        // Route::group(['namespace' => 'Template'], function ()
        // {
        //     Route::get('/template/students_id_card', [TemplateController::class, 'StudentIDCard'])->name('students_id_card');
        // });

    });

    Route::get('zip-download', 'DemoController@zipDownload')->name('zip-download');
    Route::get('test-discount', 'DemoController@testDiscount')->name('test-discount');

    Route::get('/math_editor_create', function () {
        return view('math_editor.index');
    })->name('math_editor');


    Route::get('db_fields', 'DemoController@dbFields')->name('db_fields');
    Route::get('template', 'DemoController@template')->name('template');
    Route::get('delete-error-section-table', 'DemoController@deleteErrorSectionTable')->name('delete-error-section-table');
    Route::group(['namespace' => 'SMS'], function () {
        Route::get('test-message/{sid}/{sms_id}', 'SMSController@testMessage')->name('test-message');
    });

});
//save-student
//Route::post('save-student','students\StudentsController@saveStudent')->name('save-student');

//pre-admission
//Route::get('pre-admission','students\StudentsController@preAdmission')->name('pre-admission');

//save pre-admission
//Route::post('save-pre-admission','students\StudentsController@savePreAdmission')->name('save-pre-admission');

//application detail
//Route::get('application-detail/{id}','students\StudentsController@applicationDetail')->name('application-detail');

//change-status
//Route::post('change-status/{id}','students\StudentsController@changeStatus')->name('change-status');

//elective-subject-allocation
//Route::get('elective-subject-allocation','students\StudentsController@electiveSubjectAllocation')->name('elective-subject-allocation');

//retrieve-students
//Route::get('retrieve-students','students\StudentsController@retrieveStudents')->name('retrieve-students');



//////////////////////////////////// Mobile Routes /////////////////////////////////




////////////////////////////// Export Question Bank Question /////////////////////////////

