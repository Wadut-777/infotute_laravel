<?php

namespace App\models\LMS;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class LMSQuestionBankAnswer extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'qn_id',
        'answer',
        'correct',
    ];

    protected $dates = ['deleted_at'];

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
