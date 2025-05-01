<?php

namespace App\Http\Controllers\Settings;

use App\models\Library\LibrarySettings;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Redirect;

class SettingsMgmtControler extends Controller
{
    public function viewLibrarySettingsGET()
    {
        $librarySettingsCommon  = LibrarySettings::where('ls_applicable_for','common')->first();
        $librarySettingsTeacher = LibrarySettings::where('ls_applicable_for','teacher')->first();
        $librarySettingsStudent = LibrarySettings::where('ls_applicable_for','student')->first();

        $data = [
            'librarySettingsCommon' => $librarySettingsCommon,
            'librarySettingsTeacher' => $librarySettingsTeacher,
            'librarySettingsStudent' => $librarySettingsStudent
        ];
    //    return view('settings.index',$data);
        return view('settings.index_new',$data);
    }

    public function saveLibrarySettingsPOST(Request $request)
    {
        $request->validate([
            'maxBookAllowed' => 'required|numeric',
            'maxBookOnHold'  => 'required|numeric',
            'maxNoOfDays'    => 'required|numeric',
            'penaltyPerDay'  => 'required|regex:/^\d+\.?\d{0,2}$/',
            'penaltyType'    => 'required|in:inr,percent',
            'applicableFor'  => 'required|in:common,teacher,student'
        ]);

        $librarySettings = LibrarySettings::where('ls_applicable_for',$request->applicableFor)->first();

        if(!isset($librarySettings)){
            $librarySettings                     = new LibrarySettings();
            $librarySettings->ls_applicable_for  = $request->applicableFor;
        }

        $librarySettings->max_book_allowed       = $request->maxBookAllowed;
        $librarySettings->max_book_on_hold       = $request->maxBookOnHold;
        $librarySettings->max_day_to_hold_a_book = $request->maxNoOfDays;
        $librarySettings->penalty_per_day        = $request->penaltyPerDay;
        $librarySettings->penalty_in             = $request->penaltyType;
        $librarySettings->book_damage_penalty    = $request->bookDamagePenalty;
        $librarySettings->book_damage_penalty_in = $request->bookDamagePenaltyType;
        $librarySettings->book_lost_penalty      = $request->bookLostPenalty;
        $librarySettings->book_lost_penalty_in   = $request->bookLostPenaltyType;
        $librarySettings->book_stolen_penalty    = $request->bookStolenPenalty;
        $librarySettings->book_stolen_penalty_in = $request->bookStolenPenaltyType;

        if($librarySettings->save())
        {
            toast('Library Setting saved successfully','success')->autoclose(10000);
            return Redirect::back();
        }
        else
        {
            toast('Unable to save settings. Please try again','error')->autoclose(10000);
            return Redirect::back();
        }
    }
}
