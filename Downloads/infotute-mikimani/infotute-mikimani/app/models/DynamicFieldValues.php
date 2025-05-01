<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class DynamicFieldValues extends Model
{
    protected $fillable = ['reference_id','reference_table','dynamic_field_id','dynamic_field_value'];

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
