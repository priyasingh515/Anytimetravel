<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Register;
use Illuminate\Support\Facades\Hash;
use App\Models\{User,Slider,Generalsetting,Vehicle,Location,VehicleType,Enquiry,Feedback,Bookingdetail,Coupon,Selfdriving_Booking,Terms};
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\File;

class ApiController extends Controller
{

    public function checkLoginData(Request $request)
    {
        $data = json_decode($request->getContent(), true);

        $mobile = $data['mobile'];
        $password = $data['password'];

        $user = User::where('phone', $mobile)->first();

        if ($user && Hash::check($password, $user->password)) {
            $response = [
                'response' => 'success',
                'status' => 201,
                'messages' => [
                    'success' => 'Login successful!',
                    'id' => $user->id,
                    'name' => $user->name,
                    'mobile' => $user->phone,
                ],
            ];
        } else {
            $response = [
                'response' => 'failed',
                'status' => 404,
                'messages' => [
                    'error' => 'Invalid credentials',
                ],
            ];
        }

        return response()->json($response);
    }

    public function registerData(Request $request)
    {
        try {
            $user = new User();

            $user->name = $request->input('name');
            $user->email = $request->input('email');
            $user->password = Hash::make($request->input('password'));
            $user->address = $request->input('address');
            $user->phone = $request->input('mobileNumber');
            $user->aadhar_number = $request->input('aadhaarNumber');
            $user->driving_license_number = $request->input('drivingLicenceNumber');
            $user->occupation = $request->input('occupation');
            $user->occupation_id = $request->input('idType');
            $user->emergency_contact = $request->input('emergencyContactNumber');
            $user->aadhar_image_front = $request->file('frontSideAadhaarImage')->store('aadhar', 'public');
            $user->aadhar_image_back = $request->file('backSideAadhaarImage')->store('aadhar', 'public');
            $user->driving_license_image = $request->file('drivingLicenceImage')->store('driving_license', 'public');
            $user->occ_image = $request->file('occupationalDocumentImage')->store('occupation_document', 'public');
            $user->profile_image = $request->file('profileImage')->store('profile_image', 'public');
            $user->remember_token = '';

            $user->save();

            return response()->json([
                'response' => 'success',
                'status' => 201,
                'messages' => [
                    'success' => 'User registered successfully!',
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'response' => 'failed',
                'status' => 500,
                'messages' => [
                    'error' => 'User registration failed.',
                ],
            ]);
        }
    }



    public function getProfileData(Request $request)
    {
        try {
            $userID = $request->input('userID');

            $user = User::where('id', $userID)->first();

            if (!$user) {
                return response()->json(['error' => 'User not found'], 404);
            }

            $data = compact('user');

            return response()->json($data);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function updateUserProfile(Request $request)
    {
        $input_data = json_decode($request->getContent(), true);

        $data = [
            'name' => $input_data['name'],
            'email' => $input_data['email'],
            // 'password' => Hash::make($input_data['password']),
            'phone' => $input_data['mobileNo'],
            'emergency_contact' => $input_data['emergencyContactNumber'],
        ];

        $result = User::where('id', $input_data['userID'])->update($data);

        if ($result) {
            $response = array(
                'response' => "success",
                'status' => 201,
                'messages' => array(
                    'success' => 'Profile Updated successfully',
                )
            );
        } else {
            $response = array(
                'response' => "failed",
                'status' => 404,
                'messages' => array(
                    'success' => 'failed'
                )
            );
        }

        return response()->json($response);
    }


    public function updateProfileImage(Request $request)
    {
        $id = $request->input('id');

        $user = User::find($id);

        if (!$user) {
            $response = [
                'response' => 'failed',
                'status' => 404,
                'messages' => [
                    'error' => 'User not found',
                ],
            ];
            return response()->json($response, 404);
        }

        if ($request->hasFile('profileImage')) {
            try {
                $profileImage = $request->file('profileImage')->store('profile_image', 'public');
            } catch (\Exception $e) {
                $response = [
                    'response' => 'failed',
                    'status' => 500,
                    'messages' => [
                        'error' => 'Image upload failed: ' . $e->getMessage(),
                    ],
                ];
                return response()->json($response, 500);
            }

            if ($user->profile_image) {
                Storage::disk('public')->delete($user->profile_image);
            }

            $user->profile_image = $profileImage;
            $user->save();

            $response = [
                'response' => 'success',
                'status' => 200,
                'messages' => [
                    'success' => 'Profile updated successfully',
                ],
            ];
        } else {
            $response = [
                'response' => 'failed',
                'status' => 400,
                'messages' => [
                    'error' => 'Image upload failed. No file uploaded.',
                ],
            ];
            return response()->json($response, 400);
        }

        return response()->json($response);
    }


    public function updateDocuments(Request $request)
    {
        try {
            $userId = $request->input('id');

            $user = User::findOrFail($userId);

            $user->aadhar_number = $request->input('aadhaarNumber');
            $user->driving_license_number = $request->input('drivingLicenceNumber');
            $user->occupation = $request->input('occupation');

            if ($request->hasFile('frontSideAadhaarImage') && $request->file('frontSideAadhaarImage')->getSize() > 0) {
                if ($user->aadhar_image_front) {
                    Storage::disk('public')->delete($user->aadhar_image_front);
                }
                $user->aadhar_image_front = $request->file('frontSideAadhaarImage')->store('aadhar', 'public');
            }

            if ($request->hasFile('backSideAadhaarImage') && $request->file('backSideAadhaarImage')->getSize() > 0) {
                if ($user->aadhar_image_back) {
                    Storage::disk('public')->delete($user->aadhar_image_back);
                }
                $user->aadhar_image_back = $request->file('backSideAadhaarImage')->store('aadhar', 'public');
            }

            if ($request->hasFile('drivingLicenceImage') && $request->file('drivingLicenceImage')->getSize() > 0) {
                if ($user->driving_license_image) {
                    Storage::disk('public')->delete($user->driving_license_image);
                }
                $user->driving_license_image = $request->file('drivingLicenceImage')->store('driving_license', 'public');
            }

            if ($request->hasFile('occupationalDocumentImage') && $request->file('occupationalDocumentImage')->getSize() > 0) {
                if ($user->occ_image) {
                    Storage::disk('public')->delete($user->occ_image);
                }
                $user->occ_image = $request->file('occupationalDocumentImage')->store('occupation_document', 'public');
            }

            $user->save();

            return response()->json([
                'response' => 'success',
                'status' => 200,
                'messages' => [
                    'success' => 'Data updated successfully!',
                ],
            ]);
        } catch (\Exception $e) {
            // print_r($e);
            return response()->json([
                'response' => 'failed',
                'status' => 500,
                'messages' => [
                    'error' => 'Data update failed.',
                ],
            ]);
        }
    }

    public function getLocation()
    {
        $locations = Location::all();
        $data = compact('locations');
        return response()->json($data);
    }

    public function getCarListing(Request $request)
    {
        // Fetch general settings and vehicle types
        $setting = Generalsetting::first();
        $vehicletype = VehicleType::get();

        // Store pickup and drop dates
        $date1 = $request->input('pickup_date');
        $date2 = $request->input('drop_date');

        // Calculate total days, hours, and minutes for the rental period
        $date11 = date('Y-m-d H:i:s', strtotime($date1));
        $date12 = date('Y-m-d H:i:s', strtotime($date2));
        $date21 =  \Carbon\Carbon::createFromFormat('Y-m-d H:s:i', $date11);
        $date22 =  \Carbon\Carbon::createFromFormat('Y-m-d H:s:i', $date12);
        $totaldays = $date21->diffInDays($date22);
        $totalhour = $date21->diffInHours($date22);
        $totalminute = $date21->diffInMinutes($date22);

        $days = 0;
        if ($totalhour >= 24) {
           $days =  $totaldays;
        } else {
            $days =  1;
        }

        // Calculate rental hours and minutes
        $time1 = explode(' ', $date1);
        $time2 = explode(' ', $date2);
        $dateTimeObject1 = strtotime($time1[1]);
        $dateTimeObject2 = strtotime($time2[1]);
        $difft = ($dateTimeObject2 - $dateTimeObject1) / 60;
        $hours = $difft / 60;
        $rhours = floor($hours);
        $minutes = ($hours - $rhours) * 60;
        $rminutes = round($minutes);

        // Calculate extra km based on rental hours
        $km = 0;
        if ($totalhour % 24 == 0) {
            $km = ($totalhour / 24) * 180;
        } elseif ($totalhour % 24 != 0) {
            $n = $totalhour / 24;
            $w = floor($n);
            $s = $n - $w;
            if ($s < 0.5) {
                $km = $w * 180;
            } elseif ($s >= 0.5 && $s < 0.9) {
                $km = ($w * 180) + 120;
            }
        }

        // Calculate extra hours if rental period exceeds 24 hours
        $extrahours = 0;
        $extramin = 0;
        if ($totalhour >= 24) {
            if ($difft > 0 && $difft <= 60) {
                $extrahours = $difft . " min";
            } elseif ($difft >= 60) {
                $h1 = floor($difft / 60);
                $h2 = round((($difft / 60) - (floor($difft / 60))) * 60);
                $extrahours = $h1 . " hrs " . $h2 . " min";
                $extramin = $h2;
            }
        }

        // Save booking details
        $carrental = new Bookingdetail();
        $carrental->pick_up_location = $request->input('pickup_location');
        $carrental->start_date = date('Y-m-d H:i:s', strtotime($request->input('pickup_date')));
        $carrental->drop_off_location = $request->input('drop_location');
        $carrental->end_date = date('Y-m-d H:i:s', strtotime($request->input('drop_date')));
        $carrental->days = $totaldays;
        // $carrental->radio = $request->get('radio');
        $carrental->save();

        // Retrieve available vehicles based on drop-off date and time
        $default_time = strtotime('0000-00-00');
        $time1 = explode(' ', $date2);
        $time1d = $time1[0];
        $time1t = $time1[1];
        $vehicle = Vehicle::where(function ($query) use ($time1d, $time1t) {
            $query->where(function ($query) use ($time1d, $time1t) {
                $query->where('drop_date', '<=', $time1d)
                    ->where('drop_time', '<', $time1t);
            })->orWhere(function ($query) use ($time1d, $time1t) {
                $query->where('drop_date', '<', $time1d)
                    ->where('drop_time', '>', $time1t);
            });
        })->orWhere('drop_date', '=', $default_time)
            ->orWhere('status', '=', 1)
            ->get();

        // Return the data as a JSON response
        return response()->json([
            'setting' => $setting,
            'vehicleType' => $vehicletype,
            'vehicle' => $vehicle,
            'carrental' => $carrental,
            'totalDays' => $totaldays,
            'totalHour' => $totalhour,
            'totalMinute' => $totalminute,
            'rHours' => $rhours,
            'rMinutes' => $rminutes,
            'minutes1' => $difft,
            'km' => $km,
            'extraHours' => $extrahours,
            'extraMinutes' => $extramin,
            'days' => $days,
        ]);
    }

    public function getCheckoutData(Request $request)
    {
        $vehiclename = $request->input('vehicleName');
        $id = $request->input('id');

        $setting = Generalsetting::first();
        $vehicletype = VehicleType::get();
        $vehicle = Vehicle::where('name', $vehiclename)->first();

        Bookingdetail::where('id', $id)->update(array('vehiclename' => $vehiclename));
        $carrentals = Bookingdetail::where('id', $id)->first();

        $mytime = \Carbon\Carbon::now();
        $mytime = $mytime->toDateTimeString();
        $coupon = Coupon::all();
        $coupon = json_decode($coupon);
        if ($coupon[0]->end_date >= $mytime) {
            $coupon_code = $coupon[0]->coupon_code;
            $coupon= $coupon[0]->coupon_discount;
        }else{
            $coupon = null;
            $coupon_code = null;
        } 

        $data = compact('vehicle', 'setting', 'vehicletype', 'coupon', 'coupon_code', 'carrentals');

        return response()->json($data);
    }





    // public function registerData(Request $request)
    // {
    //     try {
    //         $userData = json_decode($request->getContent(), true);

    //         // $nameParts = explode(" ", $userData['name']);
    //         // $firstName = $nameParts[0];
    //         // $lastName = implode(" ", array_slice($nameParts, 1));

    //         $user = User::create([
    //             'name' => $userData['name'],
    //             // 'first_name' => $firstName,
    //             'last_name' => '',
    //             'email' => $userData['email'],
    //             'password' => Hash::make($userData['password']),
    //             'phone' => $userData['mobileNumber'],
    //             'aadhar_number' => $userData['aadhaarNumber'],
    //             'driving_license_number' => $userData['drivingLicenceNumber'],
    //             'occupation' => $userData['occupation'],
    //             // 'id_type' => $userData['idType'],
    //             'emergency_contact' => $userData['emergencyContactNumber'],
    //             'aadhar_image_front' => $userData['frontSideAadhaarImage']->store('aadhar', 'public'),
    //             'aadhar_image_back' => $userData['backSideAadhaarImage']->store('aadhar', 'public'),
    //             'driving_license_image' => $userData['drivingLicenceImage']->store('driving_license', 'public'),
    //             'occupation_doc' => $userData['occupationalDocumentImage']->store('occupation_document', 'public'),
    //             'profile_image' => $userData['profileImage']->store('profile_image', 'public'),
    //             'remember_token' => '',
    //         ]);


    //         // Saving the user
    //         // $user->save();

    //         return response()->json([
    //             'response' => 'success',
    //             'status' => 201,
    //             'messages' => [
    //                 'success' => 'User registered successfully!',
    //             ],
    //         ]);
    //     } catch (\Exception $e) {
    //         return response()->json([
    //             'response' => 'failed',
    //             'status' => 500,
    //             'messages' => [
    //                 'error' => 'User registration failed.',
    //             ],
    //         ]);
    //     }
    // }

    // public function handleFileUpload($request, $user, $fieldName, $inputName)
    // {

    //     $this->handleFileUpload($request, $user, 'aadhar_image_front', 'frontSideAadhaarImage');
    //         $this->handleFileUpload($request, $user, 'aadhar_image_back', 'backSideAadhaarImage');
    //         $this->handleFileUpload($request, $user, 'driving_license_image', 'drivingLicenceImage');
    //         $this->handleFileUpload($request, $user, 'occupation_doc', 'occupationalDocumentImage');
    //         $this->handleFileUpload($request, $user, 'profile_image', 'profileImage');

    //     if ($request->hasFile($inputName)) {
    //         $destination = public_path('register_data/' . $fieldName);

    //         if (!File::exists($destination)) {
    //             File::makeDirectory($destination, 0777, true, true);
    //         }

    //         if (File::exists($destination . '/' . $user->$fieldName)) {
    //             File::delete($destination . '/' . $user->$fieldName);
    //         }

    //         $file = $request->file($inputName);
    //         $extension = $file->getClientOriginalExtension();
    //         $filename = time() . '-' . $fieldName . '.' . $extension;
    //         $file->move($destination, $filename);
    //         $user->$fieldName = $filename;
    //     }
    // }


    // public function handleFileUpload($request, $user, $fieldName, $inputName)
    // {
    //     if ($request->hasFile($inputName)) {
    //         $destination = 'storage/' . $fieldName . '/' . $user->{$fieldName};

    //         if (File::exists($destination)) {
    //             File::delete($destination);
    //         }
    //         $file = $request->file($inputName);
    //         $extension = $file->getClientOriginalExtension();
    //         $filename = time() . '-' . $fieldName . '.' . $extension;
    //         $file->move('storage/' . $fieldName . '/', $filename);
    //         $user->{$fieldName} = $filename;
    //     }
    // }

}
