<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class RoomTour extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'image_detail',
        'image_cover',
    ];
}
