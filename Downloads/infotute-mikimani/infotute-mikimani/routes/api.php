<?php

use Illuminate\Http\Request;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
|
| Here is where you can register API routes for your application. These
| routes are loaded by the RouteServiceProvider within a group which
| is assigned the "api" middleware group. Enjoy building your API!
|
*/

Route::get('/myapi',function(){
    return "Test api";
});

Route::middleware([myToken::class])->group(function () {
    Route::group(['namespace' => 'Admin'], function () {

        Route::get('finance', 'AdminController@finance')->name("finance");

        Route::get('index', 'AdminController@index')->name("index");

        /*Route::post('connection-failed', 'AdminController@connectionFailed')->name("connection-failed");*/

    });
});

Route::group(['namespace' => 'Template'], function () {

	Route::delete('custom-image-delete', 'TemplateController@customImageDelete')->name("custom-image-delete");
	Route::delete('custom-image-delete-bulk', 'TemplateController@customImageDeleteBulk')->name("custom-image-delete-bulk");

	Route::post('template-image-save', 'TemplateController@templateImageSave')->name("template-image-save");
	Route::post('template-image-save-open', 'TemplateController@templateImageSaveOpen')->name("template-image-save-open");

    Route::post('template-post', 'TemplateController@templatePost')->name("template-post");

    Route::get('template-get', 'TemplateController@templateGet')->name("template-get");
    Route::get('template-get-open', 'TemplateController@templateGetOpen')->name("template-get-open");

    Route::get('template-get-demo', 'TemplateController@templateGetDemo')->name("template-get-demo");
    Route::get('template-get-section', 'TemplateController@templateGetSection')->name("template-get-section");

    Route::get('/photo_api', 'TemplateController@TemplatePhotoApi')->name('photo_api');
    Route::get('section-students', 'TemplateController@sectionStudents')->name('section-students');

    Route::get('users', 'TemplateController@users')->name('users');

});

Route::middleware('auth:api')->group(function () {

    Route::group(['namespace' => 'Leave'],function (){

        Route::post('save-leave-type','LeaveController@saveLeaveType');

        Route::get('get-leave','LeaveController@getLeave')->name('get-leave');

    });

});


