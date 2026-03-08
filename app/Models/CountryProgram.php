<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CountryProgram extends Model
{
    protected $fillable = [
        'program_id',
        'country_id',
        'duration',
        'partner_university_count',
        'success_rate',
        'overview',
        'features',
        'intake',
        'international_students_count',
        'average_tution',
        'program_level',
        'application_fee',
        'application_deadline',
        'visa_processing_time',
        'work_permit',
        'status'
    ];

    public function eligibilities()
    {
        return $this->hasMany(CountryProgramEligibility::class);
    }

    public function services()
    {
        return $this->hasMany(CountryProgramService::class);
    }

    public function resources()
    {
        return $this->hasMany(CountryProgramResource::class);
    }

    public function applicationProcess()
    {
        return $this->hasMany(ProgramApplicationProcess::class);
    }

    public function specializations()
    {
        return $this->hasMany(CountryProgramSpecialization::class);
    }

    public function program()
    {
        return $this->belongsTo(Program::class, 'program_id');
    } 
}
