<?php

namespace App\models\AssessmentGradings;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class GradePeriodFee extends Model
{

    protected $table='finance_grade_period_fees';
    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
