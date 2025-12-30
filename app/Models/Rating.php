<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Rating extends Model
{
    protected $fillable = ['game_id', 'rating', 'session_id', 'reviewer_name', 'review'];
}
