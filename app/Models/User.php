<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Tymon\JWTAuth\Contracts\JWTSubject;

class User extends Authenticatable implements JWTSubject
{
    protected $fillable = ['name', 'email', 'password', 'position_id'];

    public function position()
    {
        return $this->belongsTo(Position::class);
    }

    public function bookings()
    {
        return $this->hasMany(Booking::class);
    }

    // JWT методы
    public function getJWTIdentifier()
    {
        return $this->getKey();
    }

    public function getJWTCustomClaims()
    {
        return [];
    }
}
