<?php

namespace App\models\Rating;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class RatingQnCategory extends Model
{
    use SoftDeletes;

    protected $dates = ['deleted_at'];
}
