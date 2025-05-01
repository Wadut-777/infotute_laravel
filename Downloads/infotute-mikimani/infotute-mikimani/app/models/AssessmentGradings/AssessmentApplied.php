<?php

namespace App\models\AssessmentGradings;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class AssessmentApplied extends Model
{
    protected $table="assessment_applies";
    /*protected $table='classes';

    use SoftDeletes;

    protected $dates = ['deleted_at'];*/

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
