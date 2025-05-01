<?php

namespace App\models\Book;

use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;

class BookAuthor extends Model
{
    protected $primaryKey = 'book_author_id';
    protected $fillable = ['book_id','author_id'];

    use LogsActivity;

    protected static $logAttributes = ['*'];

    protected static $logOnlyDirty = true;

    protected static $logName = self::class;
}
