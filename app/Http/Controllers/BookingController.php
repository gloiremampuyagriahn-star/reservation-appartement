<?php
namespace App\Http\Controllers;

use App\Models\Reservation;
use App\Models\Notification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class BookingController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'apartment_id' => 'required|exists:apartments,id',
            'check_in' => 'required|date',
            'check_out' => 'required|date|after:check_in',
            'client_nom' => 'required|string|max:255',
            'client_postnom' => 'required|string|max:255',
            'client_prenom' => 'required|string|max:255',
            'client_sexe' => 'required|in:M,F',
            'client_telephone' => 'required|string|max:20',
            'client_email' => 'required|email|max:255',
            'client_nationalite' => 'required|string|max:100',
            'client_photo_data' => 'required|string', // Base64 data from camera
        ]);

        $photoName = null;
        if($request->client_photo_data){
            $data = $request->client_photo_data;
            if (preg_match('/^data:image\/(\w+);base64,/', $data, $type)) {
                $data = substr($data, strpos($data, ',') + 1);
                $type = strtolower($type[1]); // jpg, png, gif
                $data = base64_decode($data);
                $photoName = time() . '_capture.' . $type;
                file_put_contents(public_path('uploads/identities/' . $photoName), $data);
            }
        }

        $reservation = Reservation::create([
            'user_id' => Auth::id() ?? null,
            'apartment_id' => $request->apartment_id,
            'check_in' => $request->check_in,
            'check_out' => $request->check_out,
            'client_nom' => $request->client_nom,
            'client_postnom' => $request->client_postnom,
            'client_prenom' => $request->client_prenom,
            'client_sexe' => $request->client_sexe,
            'client_telephone' => $request->client_telephone,
            'client_email' => $request->client_email,
            'client_nationalite' => $request->client_nationalite,
            'client_photo' => $photoName,
            'message' => $request->message,
            'status' => 'En attente',
            'is_read' => false
        ]);

        Notification::create([
            'title' => 'Nouvelle Réservation',
            'message' => 'Une réservation a été effectuée pour l\'appartement ID: ' . $request->apartment_id,
            'status' => 0
        ]);

        return back()->with('success', 'Votre demande de réservation a été envoyée avec succès.');
    }
}
