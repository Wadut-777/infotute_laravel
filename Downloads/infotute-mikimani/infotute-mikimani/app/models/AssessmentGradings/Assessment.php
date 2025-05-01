<?php

namespace App\models\AssessmentGradings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Assessment extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected $table    =   "assessments";

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;

}
