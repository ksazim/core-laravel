<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Appointment extends Model
{
    protected $fillable = [
        'first_name',
        'last_name',
        'email',
        'phone',
        'program_id',
        'country_id',
        'field_of_study',
        'preferred_country',
        'current_education',
        'preferred_intake',
        'preferred_appointment_date',
        'preferred_appointment_slot',
        'appointment_information',
        'terms_conditions',
        'read'
    ];
}
