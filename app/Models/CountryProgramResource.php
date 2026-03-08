<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryProgramResource extends Model
{
    protected $fillable = [
        'country_program_id',
        'file_name',
        'file_path',
        'status'
    ];
}
