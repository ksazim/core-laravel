<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Country extends Model
{
    protected $fillable = [
        'name',
        'flag',
        'short_description',
        'status'
    ];

    public function programs()
    {
        return $this->hasMany(CountryProgram::class);
    }
}
