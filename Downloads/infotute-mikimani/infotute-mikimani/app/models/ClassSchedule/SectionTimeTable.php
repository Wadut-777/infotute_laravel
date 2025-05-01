<?php

namespace App\models\ClassSchedule;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class SectionTimeTable extends Model
{
    use SoftDeletes,LogsActivity;

    protected $fillable = [
        'section_id',
        'day',
        'date',
        'period_id',
        'teacher_id',
        'subject_id',
        'room_id',
        'category_id',
        'status',
        'deleted_at'
    ];

    protected $dates = ['deleted_at'];

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
