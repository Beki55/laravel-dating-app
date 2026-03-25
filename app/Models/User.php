<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

#[Fillable([
    'name', 
    'email', 
    'password',
    'phone',
    'birth_date',
    'gender',
    'bio',
    'location',
    'latitude',
    'longitude',
    'max_distance',
    'age_preference',
    'gender_preference',
    'is_premium',
    'premium_expires_at',
    'is_incognito',
    'super_likes_remaining',
    'boosts_remaining',
    'last_active',
    'is_active',
    'is_verified'
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable, HasApiTokens;

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'birth_date' => 'date',
            'premium_expires_at' => 'datetime',
            'last_active' => 'datetime',
            'is_premium' => 'boolean',
            'is_incognito' => 'boolean',
            'is_active' => 'boolean',
            'is_verified' => 'boolean',
        ];
    }

    public function photos()
    {
        return $this->hasMany(Photo::class);
    }

    public function swipesGiven()
    {
        return $this->hasMany(Swipe::class, 'swiper_id');
    }

    public function swipesReceived()
    {
        return $this->hasMany(Swipe::class, 'swiped_id');
    }

    public function matches()
    {
        return $this->hasMany(DatingMatch::class, 'user1_id')
            ->orWhere('user2_id', $this->id);
    }

    public function messages()
    {
        return $this->hasMany(Message::class);
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class);
    }

    public function visitors()
    {
        return $this->hasMany(Visitor::class, 'visited_id');
    }

    public function visitedProfiles()
    {
        return $this->hasMany(Visitor::class, 'visitor_id');
    }

    public function boosts()
    {
        return $this->hasMany(Boost::class);
    }

    public function premiumSubscription()
    {
        return $this->hasOne(PremiumSubscription::class);
    }

    public function getAgeAttribute()
    {
        return $this->birth_date ? $this->birth_date->age : null;
    }
}
