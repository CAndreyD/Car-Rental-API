<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Car extends Model
{
    protected $fillable = ['model', 'comfort_category_id', 'driver_id'];

    public function comfortCategory() {
        return $this->belongsTo(ComfortCategory::class, 'comfort_category_id');
    }

    public function driver() {
        return $this->belongsTo(Driver::class);
    }

    public function bookings() {
        return $this->hasMany(Booking::class);
    }
}
