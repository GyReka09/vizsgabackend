<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Event extends Model
{
    protected $fillable = [
        'category_id',
        'event_name',
        'description',
        'date',
        'participants',
        'price',
        'imgURL',
    ];
}
