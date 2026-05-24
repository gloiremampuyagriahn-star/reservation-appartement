<?php
namespace App\Http\Controllers;

use App\Models\Apartment;
use Illuminate\Http\Request;

class PublicApartmentController extends Controller {
    public function index() {
        $apartments = Apartment::with('images')->get();
        return view('public.apartments', compact('apartments'));
    }

    public function show($id) {
        $apartment = Apartment::with('images')->findOrFail($id);
        return view('public.apartment-details', compact('apartment'));
    }
}
