<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Game extends Model
{
    protected $fillable = [
        'name',
        'surname',
        'price',
        'stock',
        'desc',


        'link',
        'release',
        'platforms',
        'genre',
        'developers',
        'publishers',
        'rating',
        'cover',
        'footage',
        'extra_attributes',
    ];

    protected $casts = [
        'footage' => 'array',
        'extra_attributes' => 'array',
    ];

    public function ratings()
    {
        return $this->hasMany(Rating::class);
    }

    public function variants()
    {
        return $this->hasMany(Variant::class);
    }
}
