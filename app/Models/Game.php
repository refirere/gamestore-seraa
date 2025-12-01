<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'price',
        'developer',
        'publisher',
        'release_date',
        'platform',
        'genre',
        'image',
        'stock',
        'is_featured'
    ];
}