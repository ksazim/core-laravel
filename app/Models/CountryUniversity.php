<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryUniversity extends Model
{
    protected $fillable = [
        "id",
        "name",
        "logo",
        "city",
        "country_id",
        "ranking",
        "established",
        "students_enrolled",
        "acceptance_rate",
        "tuition_fee",
        "duration",
        "intake_session",
        "language",
        "programs",
        "website"
    ];

    public function country()
    {
        return $this->belongsTo(Country::class);
    }

}
