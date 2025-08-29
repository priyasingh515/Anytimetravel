<?php

namespace App\Http\Controllers\Auth;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use App\Models\Selfdriving_Booking;
use App\Models\User;
use Session, URL;
use Redirect;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Hash;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
    }

    public function login(Request $request)
{
    // Find user by phone (email) and ensure they are not a regular user (is_user = 0)
    $user = User::where('phone', '=', $request->get('email'))->where('is_user', '=', 0)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        // Invalid credentials: redirect back with error message
        return redirect()->back()->withErrors(['email' => 'Invalid email or password']);
    }

    // Attempt to log the user in
    if (Auth::attempt(['phone' => $request->get('email'), 'password' => $request->password])) {
        // Check if there's a 'bookid' in the session (i.e., an ongoing booking)
        if (Session::has('bookid')) {
            $bookid = Session::get('bookid');
            $user = Auth::user(); // Get the authenticated user details
            
            // Update booking with user phone
            Selfdriving_Booking::where('id', $bookid)->update(['mobile' => $user->phone]);
            
            // Retrieve the booking
            $self = Selfdriving_Booking::find($bookid);
            
            if ($self) {
                // Send booking confirmation email
                Mail::send('user.bookingmail_send', [
                    'order_id' => $self->unique_no,
                    'name' => $user->name,
                    'email' => $user->email,
                    'mobile' => $user->phone,
                    'price' => $self->price,
                    'vehiclename' => $self->carname,
                    'start_date' => $self->start_date,
                    'start_time' => $self->start_time,
                    'end_date' => $self->end_date,
                    'end_time' => $self->end_time,
                    'startaddress' => $self->start_address,
                    'endaddress' => $self->end_address
                ], function($message) use ($user) {
                    $message->from($user->email);
                    $message->to(['booking@aapnicar.com', 'saurabh@aapnicar.com'])
                            ->subject('New Booking')
                            ->bcc($user->email); // BCC to user's email
                });
            }

            // Redirect to the payment gateway
            return redirect('paytm');
        } else {
            // Check if the session has vehiclename and vehicle_id for the checkout process
            if (Session::has('vehiclename') && Session::has('vehicle_id')) {
                // Redirect to checkout with the session values
                return redirect()->route('checkout', [
                    'vehiclename' => session('vehiclename'),
                    'id' => session('vehicle_id')
                ]);
            } elseif (session()->has('url.intended')) {
                // Fallback: check if there is an intended URL
                return redirect()->intended();
            } else {
                // No session values or intended URL, redirect to home
                return redirect()->route('home');
            }
        }
    } else {
        // Failed authentication: redirect back with error message
        return redirect()->back()->withErrors(['email' => 'Invalid email or password']);
    }
}



    // protected function redirectTo()
    // {
    //     // Check if there's an intended URL in session, default to /home
    //     return session()->get('url.intended', $this->redirectTo);
    // }

    // public function log(Request $request)
    // {
    //     // Validate the user input
    //     $this->validator($request->all())->validate();

    //     // Create the user and log them in
    //     $user = $this->create($request->all());
    //     $this->guard()->login($user);

    //     // Check if there's an intended URL with parameters and redirect to it
    //     return $this->registered($request, $user)
    //                 ?: redirect()->intended(route('checkout', [
    //                     'vehiclename' => session('vehiclename'), 
    //                     'id' => session('vehicle_id')
    //                 ]));
    // }
}
