<?php

namespace App\models\PreAdmissions;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class PreAdmissionValueData extends Model
{
    use SoftDeletes;
    protected $dates = ['deleted_at'];
    protected $table='pre_admission_value_datas';

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
