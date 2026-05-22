<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Reservation;
use Illuminate\Http\Request;

class ReservationController extends Controller {
    public function index(Request $request) {
        $query = Reservation::with(['user', 'apartment']);

        if ($request->has('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('client_nom', 'like', "%$search%")
                  ->orWhere('client_postnom', 'like', "%$search%")
                  ->orWhere('client_prenom', 'like', "%$search%")
                  ->orWhere('client_email', 'like', "%$search%")
                  ->orWhere('client_telephone', 'like', "%$search%")
                  ->orWhere('client_sexe', '=', "$search"); // exact match for sex
            });
        }

        $reservations = $query->orderBy('created_at', 'desc')->get();
        // Mark as read when admin views the list
        Reservation::where('is_read', false)->update(['is_read' => true]);
        return view('admin.reservations.index', compact('reservations'));
    }
    public function update(Request $request, $id) {
        $reservation = Reservation::findOrFail($id);
        $reservation->update([
            'status' => $request->status
        ]);

        // Plan 1: Sync apartment status if approved
        if($request->status == 'Approuvée') {
            $reservation->apartment->update(['status' => 'Occupé']);
        } elseif($request->status == 'Refusée' || $request->status == 'En attente') {
            $reservation->apartment->update(['status' => 'Libre']);
        }

        return redirect()->back()->with('success', 'Statut de la réservation mis à jour et synchronisé avec l\'appartement !');
    }

    public function destroy($id) {
        $reservation = Reservation::findOrFail($id);
        $reservation->delete();
        return redirect()->back()->with('success', 'Réservation supprimée.');
    }
}
