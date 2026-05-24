<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Apartment extends Model {
    protected $fillable = [
        'title', 'description', 'price', 'price_unit', 'address', 'rooms', 'bathrooms', 'stars', 'video', 'status',
        'has_wifi', 'has_ac', 'has_parking', 'has_tv'
    ];

    public function images() {
        return $this->hasMany(ApartmentImage::class);
    }

    public function reservations() {
        return $this->hasMany(Reservation::class);
    }
}
