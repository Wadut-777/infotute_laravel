<?php

namespace App\models\Students;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Spatie\Activitylog\Traits\LogsActivity;

class AdmittedStudent extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];

    /*public function getQualifiedDeletedAtColumn()
    {
        return 'aStu.deleted_at';
    }*/

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;

    public static function whereNotIn(string $string, $student_id)
    {
    }
}
