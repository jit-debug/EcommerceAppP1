<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    // Add this array
    protected $fillable = [
        'name',
        'description',
        'price',
        'image',
    ];
}
