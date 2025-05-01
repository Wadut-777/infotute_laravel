<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Section extends Model
{
    //
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public function myClass()
    {
        return $this->belongsTo('App\models\Clas');
    }

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
