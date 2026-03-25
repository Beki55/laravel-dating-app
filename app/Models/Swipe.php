<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable(['swiper_id', 'swiped_id', 'type'])]
class Swipe extends Model
{
    use HasFactory;

    protected $casts = [
        'created_at' => 'datetime',
    ];

    public function swiperUser()
    {
        return $this->belongsTo(User::class, 'swiper_id');
    }

    public function swipedUser()
    {
        return $this->belongsTo(User::class, 'swiped_id');
    }

    public function reciprocalSwipe()
    {
        return $this->hasOne(Swipe::class, 'swiper_id', 'swiped_id')
            ->where('swiped_id', $this->swiper_id);
    }
}
