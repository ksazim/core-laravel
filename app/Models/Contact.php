<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Contact extends Model
{
    protected $fillable = [
        'name',
        'email',
        'phone',
        'subject',
        'preferred_country',
        'message',
        'send_updates',
        'terms_conditions',
        'read'
    ];
}
