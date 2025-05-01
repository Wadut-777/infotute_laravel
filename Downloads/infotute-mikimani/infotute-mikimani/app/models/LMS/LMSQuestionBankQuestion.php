<?php

namespace App\models\LMS;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class LMSQuestionBankQuestion extends Model
{
    use SoftDeletes;

    protected $fillable = [
        'created_by',
        'created_by_id',
        'question',
        'description',
        'qbCategory_id',
        'qn_type',
        'mark',
        'max_char',
        'max_file_size',
        'status',
        'acc_session_id'
    ];

    protected $dates = ['deleted_at'];

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
