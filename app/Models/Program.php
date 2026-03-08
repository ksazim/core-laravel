<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Program extends Model
{
    protected $fillable = [
        'name',
        'short_description',
        'status'
    ];

    protected $casts = [
        'features' => 'array',
        'created_date' => 'date',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    // Accessor to format createdDate for frontend
    public function getCreatedDateAttribute($value)
    {
        return $value ?? $this->created_at->format('Y-m-d');
    }

    // Relationship with categories (if you have a categories table)
    public function categories()
    {
        return $this->belongsToMany(Category::class, 'program_category');
    }

    public function services()
    {
        return $this->hasMany(GeneralProgramService::class, 'program_id');
    }

    public function countries()
    {
        return $this->hasMany(CountryProgram::class);
    }
}
