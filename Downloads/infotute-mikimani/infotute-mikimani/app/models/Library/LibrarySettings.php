<?php

namespace App\models\Library;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class LibrarySettings extends Model
{
    protected  $primaryKey = 'ls_id';

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
