<?php
namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Reservation extends Model {
    protected $fillable = [
        'user_id', 'apartment_id', 'check_in', 'check_out', 'message', 'status',
        'client_nom', 'client_postnom', 'client_prenom', 'client_sexe', 
        'client_telephone', 'client_email', 'client_nationalite', 'client_photo', 'is_read'
    ];

    public function user() {
        return $this->belongsTo(User::class);
    }

    public function apartment() {
        return $this->belongsTo(Apartment::class);
    }
}
