<?php
namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Log;

class ForgotPasswordController extends Controller {
    public function showLinkRequestForm() {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request) {
        $request->validate(['email' => 'required|email|exists:users,email']);
        
        $user = User::where('email', $request->email)->first();
        
        // Generate a temporary password (for simulation)
        $tempPassword = Str::random(10);
        $user->update(['password' => Hash::make($tempPassword)]);

        // Simulate sending Email and SMS
        Log::info("PASSWORD RESET for {$user->email}: New Password is {$tempPassword}");
        Log::info("SMS SENT to {$user->phone}: Votre nouveau mot de passe est {$tempPassword}");

        return redirect()->back()->with('success', 'Un nouveau mot de passe a été envoyé par Email et SMS.');
    }
}
