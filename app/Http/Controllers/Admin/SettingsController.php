<?php
namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class SettingsController extends Controller {
    public function index() {
        return view('admin.settings.index');
    }

    public function update(Request $request) {
        $user = Auth::user();

        // Site Settings
        if ($request->has('site_name')) { Setting::set('site_name', $request->site_name); }
        if ($request->has('contact_map_url')) { Setting::set('contact_map_url', $request->contact_map_url); }
        if ($request->has('site_address')) { Setting::set('site_address', $request->site_address); }
        if ($request->has('site_phone')) { Setting::set('site_phone', $request->site_phone); }
        if ($request->has('site_email')) { Setting::set('site_email', $request->site_email); }

        // Security Settings
        if ($request->filled('new_password')) {
            $request->validate([
                'current_password' => 'required',
                'new_password' => 'required|min:8|confirmed',
            ]);

            if (!Hash::check($request->current_password, $user->password)) {
                return redirect()->back()->withErrors(['current_password' => 'L\'ancien mot de passe est incorrect.']);
            }

            $user->update([
                'password' => Hash::make($request->new_password)
            ]);
        }

        return redirect()->back()->with('success', 'Paramètres mis à jour avec succès.');
    }
}
