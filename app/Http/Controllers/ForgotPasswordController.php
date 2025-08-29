<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class ForgotPasswordController extends Controller
{
    public function sendResetLinkToMobile(Request $request)
    {
        //dd($request->all());
        // Validate the mobile number
        $request->validate([
            'mobile_number' => ['required', 'numeric'], // You might need additional validation
        ]);

        // Generate a unique token (you can use a package like Laravel Sanctum for this)
        $token = Str::random(60);

        // Save the token in the database along with the user's mobile number
        DB::table('password_resets')->insert([
            'mobile_number' => $request->mobile_number,
            'token' => $token,
            'created_at' => now(),
        ]);

        // Send the password reset link to the user's mobile number (you'll need to implement this part)
        // Example: send SMS with a link containing the token

        return back()->with('success', 'Password reset link sent to your mobile number.');
    }
}
