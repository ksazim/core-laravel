<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryProgramEligibility extends Model
{
    protected $fillable = [
        'country_program_id',
        'icon',
        'details'
    ];
}
