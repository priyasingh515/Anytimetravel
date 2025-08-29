<?php
// namespace App\Http\Controllers\Auth;

namespace App\Http\Controllers;


use Illuminate\Http\Request;
use App\Models\Selfdriving_Booking;
use App\Models\Settlement;
use App\Models\Vehicle;
use App\Models\Generalsetting;
// use App\Http\Controllers\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\DB;
use Auth;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class UserController extends Controller
{
    /**
     * Create a new controller instance.
     *
     * @return void
     */
    // public function __construct()
    // {
    //     $this->middleware('auth');
    // }

    /**
     * Show the application dashboard.
     *
     * @return \Illuminate\Contracts\Support\Renderable
     */
    public function index()
    {
        $setting = Generalsetting::first();
        return view('user.dashboard',compact('setting'));
    }

    public function book(Request $request)
    {
        $setting = Generalsetting::first();
        $mobile=Auth::user()->phone ; 
        //echo $mobile; die();
        $selfdriving = Selfdriving_Booking::where('mobile',$mobile)->get();
           return view('user.booking',compact('setting','selfdriving'));
    }

    public function editProfile()

      {
        $setting = Generalsetting::first();

       $user = auth()->user();
       $originalUser = auth()->user()->getOriginal();
       return view('user.editprofile',compact('setting','user','originalUser'));
     }

     public function update(Request $request)
    {
        $user = auth()->user();

    if ($request->hasFile('profile_image')) {
        $destination = 'public/' . $user->profile_image;
        if (File::exists($destination)) {
            File::delete($destination);
        }
        $file = $request->file('profile_image');
        $extension = $file->getClientOriginalExtension();
        $filename = time() . '-profile.' . $extension;
        $file->move(public_path('uploads/profile_image/'), $filename);
        $user->profile_image = 'uploads/profile_image/' . $filename;
    }


   if ($request->hasFile('aadhar_image_front')) {
        $destination1 = 'public/' . $user->aadhar_image_front;
        if (File::exists($destination1)) {
            File::delete($destination1);
        }
        $file1 = $request->file('aadhar_image_front');
        $extension1 = $file1->getClientOriginalExtension();
        $filename1 = time() . '-aadhar.' . $extension1;
        $file1->move(public_path('uploads/aadhar/'), $filename1);
        $user->aadhar_image_front = 'uploads/aadhar/' . $filename1;
    }

    if ($request->hasFile('aadhar_image_back')) {
        $destination2 = 'public/' . $user->aadhar_image_back;
        if (File::exists($destination2)) {
            File::delete($destination2);
        }
        $file2 = $request->file('aadhar_image_back');
        $extension2 = $file2->getClientOriginalExtension();
        $filename2 = time() . '-aadharback.' . $extension2;
        $file2->move(public_path('uploads/aadhar/'), $filename2);
        $user->aadhar_image_back = 'uploads/aadhar/' . $filename2;
    }

    if ($request->hasFile('occ_image')) {
        $destination3 = 'public/' . $user->occ_image;
        if (File::exists($destination3)) {
            File::delete($destination3);
        }
        $file3 = $request->file('occ_image');
        $extension3 = $file3->getClientOriginalExtension();
        $filename3 = time() . '-occupation.' . $extension3;
        $file3->move(public_path('uploads/occupation_document/'), $filename3);
        $user->occ_image = 'uploads/occupation_document/' . $filename3;
    }

    if ($request->hasFile('driving_license_image')) {
        $destination4 = 'public/' . $user->driving_license_image;
        if (File::exists($destination4)) {
            File::delete($destination4);
        }
        $file4 = $request->file('driving_license_image');
        $extension4 = $file4->getClientOriginalExtension();
        $filename4 = time() . '-license.' . $extension4;
        $file4->move(public_path('uploads/driving_license/'), $filename4);
        $user->driving_license_image = 'uploads/driving_license/' . $filename4;
    }

         $user->fill([
        'name' => $request->get('name'),
        'occupation_id' => $request->get('occupation_id'),
        'last_name' => $request->get('last_name'),
        'password' => bcrypt($request->get('password')),
        'new_phone' => $request->get('phone'),
        'aadhar_number' => $request->get('aadhar_number'),
        'email' => $request->get('email'),
        'occupation' => $request->get('occupation'),
        'driving_license_number' => $request->get('driving_license_number'),
        'emergency_contact' => $request->get('emergency_contact'),
        'is_edited' => 1,
        'is_approved' => 0,
    ]);

    $user->save();

    if ($user->is_edited && !$user->is_approved) {
        return redirect()->back()->with('success', 'Profile changes saved. Waiting for admin approval.');
    }

    return redirect()->back()->with('success', 'Profile updated successfully.');
}


   public function editBook($id)

   {       
        $setting = Generalsetting::first();
      $bookingtype = Selfdriving_Booking::find($id);
      //echo $bookingtype; die();
      return view('user.editbooking',compact('setting','bookingtype'));
     }

   public function updateBook(Request $request,$id){
        //echo "<pre>"; print_r($request->all()); die();
        $bookingtype = Selfdriving_Booking::find($id);
        //echo "<pre>"; print_r($bookingtype); die();
        //$bookingtype->user_id =$request->get('user_id');
        $bookingtype->carname =$request->get('vehicle_id');
        $bookingtype->start_address =$request->get('pick_up_location');
        $bookingtype->end_address =$request->get('drop_off_location');
        $bookingtype->start_date =$request->get('start_date');
        $bookingtype->end_date =$request->get('end_date');
        $bookingtype->start_time =$request->get('start_time');
        $bookingtype->end_time =$request->get('end_time');
        $bookingtype->price =$request->get('remark');
        $bookingtype->extra_km =$request->get('extra_km');
        $bookingtype->save();
        Vehicle::where('name',$request->vehicle_id)->update(array('extra_km'=>$request->get('extra_km')));
             Settlement::updateOrCreate(
        ['order_id' => $request->id],
        ['mobile' => Auth::user()->phone],
        ['extra_km' => $request->input('extra_km')],
        
    );
        
         
        return redirect('book');

   }

   public function viewBook($id){
    $setting = Generalsetting::first();

    // $bookingtype = DB::table('bookingdetails')->join('vehicles','bookingdetails.vehicle_id','=','vehicles.id')->where('bookingdetails.id',$id)->get();

    $mobile=Auth::user()->phone ; 
        //echo $mobile; die();
        $selfdriving = Selfdriving_Booking::with('vehicles')->find($id);
        //echo $selfdriving->vehicles->name; die();
    // $vehicle = Vehicle::join('vechicle','bookingdetail.vechicle_id','=','vechicle.id')->where('id',$id);
        return view('user.viewbook',compact('setting','selfdriving'));
   }

   public function refundstatus(Request $request)
   {
        $mobile = Auth::user()->phone;
        //echo $mobile; die();
        $rs = Settlement::where('mobile',$mobile)->get();
        //echo $rs; die();
        return view('user.urefund',compact('rs'));
       
   }

   public function resets(Request $request)
   {
    //$mobile = Auth::user()->phone;
    return view('user.reset');
   }

   public function confirmOtp(Request $request)
{
    // Validate the request data
    $this->validate($request, [
        'email' => 'required',
        'mobile' => 'required',
        'password' => 'required|min:6', // Add any additional validation rules here
    ]);

    // Hash the password
    $hashedPassword = Hash::make($request->password);
    //dd($hashedPassword);
    // Update the user's password in the database
    User::where('phone', $request->mobile)
        ->update(['password' => $hashedPassword]);

    // Redirect the user to the login page with a success message
    return redirect()->route('login')->with('success', 'Password Changed Successfully.');
}

  
}