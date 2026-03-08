<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Carousel extends Model
{
    protected $fillable = [
        'file_name',
        'title',
        'secondary_title',
        'link_title',
        'link_path',
        'status'
    ];
}
