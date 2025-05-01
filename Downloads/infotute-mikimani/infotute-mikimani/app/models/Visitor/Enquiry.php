<?php

namespace App\models\Visitor;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class Enquiry extends Model
{
    protected $fillable = ['name','contact_no','email','address','description',
        'date',
        'source'];

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
