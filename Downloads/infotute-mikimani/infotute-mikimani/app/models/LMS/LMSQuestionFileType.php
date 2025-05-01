<?php

namespace App\models\LMS;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class LMSQuestionFileType extends Model
{
    protected $fillable = ['qn_id', 'file_type_id'];
    /*use SoftDeletes;


    protected $dates = ['deleted_at'];*/

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
