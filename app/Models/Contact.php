<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'phone_number_1',
        'phone_number_2',
        'email',
        'notes',
    ];
}