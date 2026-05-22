<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Apartment;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApartmentController extends Controller {
    public function index(Request $request) {
        $query = Apartment::query();
        if ($request->has('search')) {
            $search = $request->search;
            $query->where('title', 'like', "%$search%")
                  ->orWhere('address', 'like', "%$search%");
        }
        $apartments = $query->orderBy('created_at', 'desc')->get();
        return view('admin.apartments.index', compact('apartments'));
    }

    public function create() {
        return view('admin.apartments.create');
    }

    public function store(Request $request) {
        $validated = $request->validate([
            'title' => 'required', 'description' => 'required', 'price' => 'required|numeric', 'price_unit' => 'required',
            'address' => 'required', 'rooms' => 'required|integer', 'bathrooms' => 'required|integer',
            'stars' => 'required', 'status' => 'required'
        ]);

        $validated['has_wifi'] = $request->has('has_wifi');
        $validated['has_ac'] = $request->has('has_ac');
        $validated['has_parking'] = $request->has('has_parking');
        $validated['has_tv'] = $request->has('has_tv');

        if($request->hasFile('video')){
            $filename = time() . '.' . $request->video->extension();
            $request->video->move(public_path('uploads/videos'), $filename);
            $validated['video'] = $filename;
        }

        $apartment = Apartment::create($validated);

        if($request->hasFile('images')){
            foreach($request->file('images') as $image){
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/apartments'), $imageName);
                $apartment->images()->create(['image' => $imageName]);
            }
        }

        return redirect('/admin/apartments')->with('success', 'Appartement ajouté avec succès.');
    }

    public function edit(Apartment $apartment) {
        return view('admin.apartments.edit', compact('apartment'));
    }

    public function update(Request $request, Apartment $apartment) {
        $validated = $request->validate([
            'title' => 'required', 'description' => 'required', 'price' => 'required|numeric', 'price_unit' => 'required',
            'address' => 'required', 'rooms' => 'required|integer', 'bathrooms' => 'required|integer',
            'stars' => 'required', 'status' => 'required'
        ]);

        $validated['has_wifi'] = $request->has('has_wifi');
        $validated['has_ac'] = $request->has('has_ac');
        $validated['has_parking'] = $request->has('has_parking');
        $validated['has_tv'] = $request->has('has_tv');

        $apartment->update($validated);

        if($request->hasFile('images')){
            foreach($request->file('images') as $image){
                $imageName = time() . '_' . $image->getClientOriginalName();
                $image->move(public_path('uploads/apartments'), $imageName);
                $apartment->images()->create(['image' => $imageName]);
            }
        }

        return redirect('/admin/apartments')->with('success', 'Appartement mis à jour.');
    }

    public function destroy(Apartment $apartment) {
        $apartment->delete();
        return redirect('/admin/apartments')->with('success', 'Appartement supprimé.');
    }
}
