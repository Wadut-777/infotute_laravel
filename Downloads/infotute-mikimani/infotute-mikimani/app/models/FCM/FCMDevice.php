<?php

namespace App\models\FCM;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class FCMDevice extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];
}
