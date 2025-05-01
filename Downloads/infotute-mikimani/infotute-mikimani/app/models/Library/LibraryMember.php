<?php

namespace App\models\Library;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class LibraryMember extends Model
{
    protected $primaryKey = 'lm_id';
    protected $fillable = ['lm_type','lm_ref_id','lm_unique_id','lm_activation_date','lm_expiry_date','lm_status','created_at'];

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
