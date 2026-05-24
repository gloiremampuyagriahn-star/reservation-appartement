<?php
namespace App\Http\Controllers;

use App\Models\Apartment;
use Illuminate\Http\Request;

class HomeController extends Controller {
    public function index() {
        $apartments = Apartment::with('images')->take(6)->get();
        return view('public.home', compact('apartments'));
    }

    public function about() {
        $testimonials = \App\Models\Testimonial::all();
        return view('public.about', compact('testimonials'));
    }
}
