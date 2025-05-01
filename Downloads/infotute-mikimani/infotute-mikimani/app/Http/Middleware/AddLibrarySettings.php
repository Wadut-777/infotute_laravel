<?php

namespace App\Http\Middleware;

use App\models\Library\LibrarySettings;
use Closure;
use Illuminate\Support\Facades\Session;

class AddLibrarySettings
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        $librarySettings = LibrarySettings::select('ls_applicable_for','max_book_allowed','max_book_on_hold','max_day_to_hold_a_book','penalty_per_day','penalty_in','book_damage_penalty','book_damage_penalty_in','book_lost_penalty','book_lost_penalty_in','book_stolen_penalty','book_stolen_penalty_in')
            ->get();

        $modifiedSettings  = [];
        if($librarySettings->count()){
            foreach ($librarySettings as $librarySetting){
                switch ($librarySetting->ls_applicable_for){
                    case 'teacher';
                        $modifiedSettings['teacher'] = $this->getMappedLibSettings($librarySetting);
                        break;
                    case 'student';
                        $modifiedSettings['student'] = $this->getMappedLibSettings($librarySetting);
                        break;
                    default:
                        $modifiedSettings['common'] = $this->getMappedLibSettings($librarySetting);
                        break;
                }

            }
        }

        Session::put('librarySettings',$modifiedSettings);
        return $next($request);
    }

    private function getMappedLibSettings($librarySetting)
    {
        return [
            'maxBookAllowed'      => $librarySetting->max_book_allowed,
            'maxBookOnHold'       => $librarySetting->max_book_on_hold,
            'maxDayToHoldABook'   => $librarySetting->max_day_to_hold_a_book,
            'penaltyPerDay'       => $librarySetting->penalty_per_day,
            'penaltyIn'           => $librarySetting->penalty_in,
            'bookDamagePenalty'   => $librarySetting->book_damage_penalty,
            'bookDamagePenaltyIn' => $librarySetting->book_damage_penalty_in,
            'bookLostPenalty'     => $librarySetting->book_lost_penalty,
            'bookLostPenaltyIn'   => $librarySetting->book_lost_penalty_in,
            'bookStolenPenalty'   => $librarySetting->book_stolen_penalty,
            'bookStolenPenaltyIn' => $librarySetting->book_stolen_penalty_in,
        ];
    }
}
