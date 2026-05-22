<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Testimonial;
use Illuminate\Http\Request;

class TestimonialController extends Controller {
    public function store(Request $request) {
        $request->validate([
            'name' => 'required',
            'content' => 'required',
            'stars' => 'required|integer|min:1|max:5',
        ]);

        $data = $request->except('photo');

        if($request->hasFile('photo')){
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('uploads/testimonials'), $filename);
            $data['photo'] = $filename;
        }

        Testimonial::create($data);
        return redirect()->back()->with('success', 'Témoignage ajouté avec succès !');
    }

    public function update(Request $request, Testimonial $testimonial) {
        $request->validate([
            'name' => 'required',
            'content' => 'required',
            'stars' => 'required|integer|min:1|max:5',
        ]);

        $data = $request->except('photo');

        if($request->hasFile('photo')){
            // Delete old photo if needed could be added here
            $filename = time() . '_' . $request->file('photo')->getClientOriginalName();
            $request->file('photo')->move(public_path('uploads/testimonials'), $filename);
            $data['photo'] = $filename;
        }

        $testimonial->update($data);
        return redirect()->back()->with('success', 'Témoignage mis à jour avec succès !');
    }

    public function destroy(Testimonial $testimonial) {
        $testimonial->delete();
        return redirect()->back()->with('success', 'Témoignage supprimé !');
    }
}
