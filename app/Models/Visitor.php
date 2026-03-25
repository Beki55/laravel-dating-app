<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['visitor_id', 'visited_id', 'visited_at'])]
class Visitor extends Model
{
    use HasFactory;

    protected $casts = [
        'visited_at' => 'datetime',
    ];

    public function visitorUser()
    {
        return $this->belongsTo(User::class, 'visitor_id');
    }

    public function visitedUser()
    {
        return $this->belongsTo(User::class, 'visited_id');
    }
}
