<?php

namespace App\models\Settings;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class EmptyTableMessage extends Model
{
    use LogsActivity;
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
