<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class ProgramApplicationProcess extends Model
{
    protected $fillable = [
        'title',
        'country_program_id',
        'short_description'
    ];
}
