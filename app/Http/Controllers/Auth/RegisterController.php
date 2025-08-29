<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Foundation\Auth\RegistersUsers;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Http\Request;

class RegisterController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Register Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles the registration of new users as well as their
    | validation and creation. By default, this controller uses a trait to
    | provide this functionality without requiring any additional code.
    |
    */

    use RegistersUsers;

    /**
     * Where to redirect users after registration.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest');
    }

    /**
     * Get a validator for an incoming registration request.
     *
     * @param  array  $data
     * @return \Illuminate\Contracts\Validation\Validator
     */
    protected function validator(array $data)
    {
        return Validator::make($data, [
            'name' => 'required|string|max:255',
            'phone' => ['required','regex:/[0-9]{10}/','unique:users'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
            'aadhar_number'=>['required', 'regex:/[0-9]{12}/', 'unique:users'],
            'aadhar_image_front'=>['required', 'image', 'max:2048'],
            'aadhar_image_back'=>['required', 'image', 'max:2048'],
            'driving_license_image'=>['required', 'image', 'max:2048'],
            'driving_license_number'=>['required', 'string', 'unique:users'],
            'occ_image'=>['required', 'image', 'max:2048'],
            'occupation'=>['required'],
            'occupation_id'=>['required'],
            'emergency_contact'=>['required'], 
            'profile_image'=>['nullable', 'image', 'max:2048']
        ],[
            'name.required' => 'The name field is required.',
            'phone.required' => 'The phone number field is required.',
            'email.required' => 'The email field is required.',
            'password.required' => 'The password field is required.',
            'aadhar_number.required' => 'The Aadhar number field is required.',
            'driving_license_number.required' => 'The driving license number field is required.',
            'emergency_contact.required' => 'The emergency contact field is required.',
        ]);
    }

    /**
     * Create a new user instance after a valid registration.
     *
     * @param  array  $data
     * @return \App\Models\User
     */
    public function create(array $data)
    {
        return User::create([
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'aadhar_number' => $data['aadhar_number'],
            'aadhar_image_front' => $data['aadhar_image_front']->store('aadhar', 'public'),
            'aadhar_image_back' => $data['aadhar_image_back']->store('aadhar', 'public'),
            'driving_license_image' => $data['driving_license_image']->store('driving_license', 'public'),
            'driving_license_number' => $data['driving_license_number'],
            'occ_image' => $data['occ_image']->store('occupation_document', 'public'),
            'occupation' => $data['occupation'],
            'occupation_id' => $data['occupation_id'],
            'emergency_contact' => $data['emergency_contact'],
            'profile_image' => isset($data['profile_image']) 
                ? $data['profile_image']->store('profile_image', 'public') 
                : null
        ]);
    }

    /**
     * Custom redirect logic to handle checkout route with parameters.
     *
     * @return string
     */
    protected function redirectTo()
    {
        // Check if there's an intended URL in session, default to /home
        return session()->get('url.intended', $this->redirectTo);
    }

    /**
     * Handle a registration request for the application.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\Response
     */
    public function register(Request $request)
    {
        // Validate the user input
        $this->validator($request->all())->validate();

        // Create the user and log them in
        $user = $this->create($request->all());
        $this->guard()->login($user);

        // Retrieve the vehicle name and ID from the session
        $vehiclename = session('vehiclename');
        $vehicle_id = session('vehicle_id');

        // Ensure vehicle name and ID are present before redirecting
        if (!$vehiclename || !$vehicle_id) {
            // Redirect to a fallback route or error page if session data is missing
            return redirect()->route('home'); // Replace 'fallback_route' with a valid route
        }

        // Redirect to the checkout route with the vehicle parameters
        return $this->registered($request, $user)
            ?: redirect()->intended(route('checkout', [
                'vehiclename' => $vehiclename, 
                'id' => $vehicle_id
            ]));
    }
}
