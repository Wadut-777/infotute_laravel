<?php

namespace App\models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class Clas extends Model
{
    protected $table='classes';

    use SoftDeletes;

    protected $dates = ['deleted_at'];

    public function sections()
    {
        return $this->hasMany('App\models\Section');
    }

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
