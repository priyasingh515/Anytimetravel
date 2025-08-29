<?php

namespace App\Http\Controllers;

use App\Models\{Slider,Generalsetting,Vehicle,Location,VehicleType,Enquiry,Feedback,Bookingdetail,Coupon,Selfdriving_Booking,Terms,Vehicle_Availities};
use Illuminate\Http\Request;
use \Illuminate\Http\Response;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rule;
use Session;
// use DB;
use Auth;
use App\Models\selfdriving_bookinghistories;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;

class HomeController extends Controller
{
    public function index()
    {
        $slider = Slider::where('status','1')->get();
        $setting = Generalsetting::first();
        // $vehicle = Vehicle::get();
        $vehicle = DB::table('vehicles')
    ->leftJoin('vehicle_availities', 'vehicle_availities.vehicle_id', '=', 'vehicles.id')
    ->select('vehicles.*', 'vehicle_availities.drop_date as dropupdate')
        ->get();
        
        $vehicletype= VehicleType::get();
        $location = Location::get();
        // $vehicle_availity = Vehicle_Availities::latest()->take(1)->get();
        // echo print_r($setting->title); die();
        // echo"hello";
        return view('user.home', compact('slider','setting','vehicle','location','vehicletype'));
    }

    public function about()
    {
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();
        return view('user.about',compact('setting','vehicletype'));
    }

    public function bookyourride()
    {
        $setting = Generalsetting::first();
        $location = Location::get();
        $vehicletype= VehicleType::get();
        return view('user.bookyourride',compact('setting','vehicletype','location'));
    }

    public function term()
    {
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();
        return view('user.termandcondition',compact('setting','vehicletype'));
    }

    public function privacy()
    {
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();
        return view('user.privacypolicy',compact('setting','vehicletype'));
    }

    public function disclaimer()
    {
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();
        return view('user.disclaimer',compact('setting','vehicletype'));
    }

    public function refundpolicy()
    {
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();
        return view('user.refundpolicy',compact('setting','vehicletype'));
    }

    public function terms()
    {
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();

        $terms = Terms::all();
        //echo "<pre>"; print_r($terms); die();
        // $cleanedDescriptions = [];
        // foreach ($terms as $term) {
        //     $cleanDescription = strip_tags($term->description);
        //     $cleanedDescriptions[] = $cleanDescription;
        // }
        // echo print_r($cleanDescription); die();
        return view('user.terms',compact('setting','vehicletype','terms'));
    }

    public function contact()
    {
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();
        return view('user.contact',compact('setting','vehicletype'));
    }

    public function twowaylist()
    {
        $vehicle = Vehicle::where('way_type',1)->where('status',1)->get();
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();
        return view('user.twowaylist',compact('vehicle','setting','vehicletype'));
    }

    public function onewaylist()
    {
        $vehicle = Vehicle::where('way_type',0)->where('status',1)->get();
        $setting = Generalsetting::first();
        $vehicletype= VehicleType::get();
        return view('user.onewaylist',compact('vehicle','setting','vehicletype'));
    }

   public function carlisting(Request $request)
{
    $setting = Generalsetting::first();
    $vehicletype = VehicleType::get();

    // Clear session data for extra hours, GST, and hours
    if (Session::has('extrahours')) { 
        Session::forget('extrahours'); 
    }
    if (Session::has('gst')) { 
        Session::forget('gst'); 
    }
    if (Session::has('hours')) { 
        Session::forget('hours'); 
    }

    // Store pickup and drop dates in session
     $date1 = $request->get('pickup_date');
    $date2 = $request->get('drop_date');

    $pickup_location = $request->get('pickup_location');
    $drop_location = $request->get('drop_location');

    $pickup_location_others = $request->get('pickup_location_other');
    $drop_location_others = $request->get('drop_location_other');

    Session::put('pickup', $date1);
    Session::put('drop', $date2);

    Session::put('pickup_location', $pickup_location);
    Session::put('drop_location', $drop_location);

    Session::put('pickup_location_other', $pickup_location_others);
    Session::put('drop_location_other', $drop_location_others);
    
    
    // Parse the dates
    $pickup = Carbon::parse($date1);
    $drop = Carbon::parse($date2);


    // Office open/close time
    $officeOpenTime = Carbon::create($pickup->year, $pickup->month, $pickup->day, 7, 0, 0);
    $officeCloseTime = Carbon::create($drop->year, $drop->month, $drop->day, 18, 0, 0); // 6 PM

    // Calculate rental hours
    $totalHours = $pickup->diffInHours($drop);
    Session::put('hours', $totalHours);

    // Check if the rental is within the same day (7 AM - 6 PM)
    if ($pickup->isSameDay($drop)) {
        // Check if the drop time is before 6 PM (use 12-hour price)
        if ($drop->lte($officeCloseTime)) {
            Session::put('rate_type', '12_hours_price');
        } 
        // If the car is returned after 6 PM on the same day (use 24-hour price)
        elseif ($drop->gt($officeCloseTime)) {
            Session::put('rate_type', '24_hours_price');
        }
    }

    // If the rental spans multiple days, apply the 24-hour rate per day
    if ($pickup->diffInDays($drop) >= 1) {
        Session::put('rate_type', '24_hours_price');
    }

    // Calculate total days, hours, and minutes for the rental period
    $date11 = date('Y-m-d H:i:s',strtotime($date1));
    $date12 = date('Y-m-d H:i:s',strtotime($date2));
    $date21 =  Carbon::parse($date11);
    $date22 =  Carbon::parse($date12);
    $totaldays = $date21->diffInDays($date22);   
    $totalhour = $date21->diffInHours($date22); 
    $totalminute = $date21->diffInMinutes($date22);
    if ($totalhour >= 24) {
        Session::put('days', $totaldays);
    } else {
        Session::put('days', 1);
    }
    //dd($totalhour);
    Session::put('hours', $totalhour);
    Session::put('minutes', $totalminute);

    // Calculate rental hours and minutes
    $time1 = explode(' ', $date11);
    $time2 = explode(' ', $date12);
    //dd($time1,$time2);
    $dateTimeObject1 = strtotime($time1[1]); 
    $dateTimeObject2 = strtotime($time2[1]);
    //dd($dateTimeObject1,$dateTimeObject2);
    if ($dateTimeObject2 < $dateTimeObject1) {
        $dateTimeObject2 = $dateTimeObject2 + 86400;
    }else{
        $dateTimeObject2 = $dateTimeObject2 + 0;
    } 
    $difft = ($dateTimeObject2 - $dateTimeObject1)/60;
    //dd($difft);
    $hours = $difft / 60;
    $rhours = floor($hours);
    $minutes = ($hours - $rhours) * 60;
    $rminutes = round($minutes);
    Session::put('rhours', $rhours);
    Session::put('rminutes', $rminutes);
    Session::put('minutes1', $difft);
   
    // Calculate extra km based on rental hours
    if ($totalhour % 24 == 0) {
        Session::put('km', ($totalhour / 24) * 200); 
    } elseif ($totalhour % 24 != 0) { 
        $n = $totalhour / 24;
        $w = floor($n);
        $s = $n - $w; 
        if ($s < 0.5) {
            Session::put('km', $w * 180);
        } elseif ($s >= 0.5 && $s < 0.9) {
            Session::put('km', ($w * 180) + 120);
        }
    }

    // Calculate extra hours if rental period exceeds 24 hours
    if ($totalhour >= 24) {
        if ($difft > 0 && $difft <= 60) {
            $h3 = $difft/60;
            //dd($h3);
            Session::put('extrahours', $h3);
        } elseif ($difft > 60) {
            $h3 = floor($difft / 60);
            $h2 = round(($difft / 60) - (floor($difft / 60))) * 60;
            //echo $h3; die;
            Session::put('extrahours', $h3);
            Session::put('extramin', $h2);
        }    
    } 
    elseif($totalhour >= 12 && $totalhour <=15) {
            $difft = $totalhour-12;
            $h3 = $difft; 
            $h2 = round($difft - $h3) * 60;
            //echo $h3; die;
            Session::put('extrahours', $h3);
            Session::put('extramin', $h2);
           
    } 

    // Save booking details
    $carrental = new Bookingdetail();
    if($request->get('pickup_location') == 'Others'){
        $carrental->pick_up_location = $request->get('pickup_location_other');
    }else{
        $carrental->pick_up_location = $request->get('pickup_location');
    }
    
    $carrental->start_date = date('Y-m-d H:i:s', strtotime($request->get('pickup_date')));
    if($request->get('pickup_location') == 'Others'){
        $carrental->drop_off_location = $request->get('drop_location_other');
    }else{
        $carrental->drop_off_location = $request->get('drop_location');
    }
    
    $carrental->end_date = date('Y-m-d H:i:s', strtotime($request->get('drop_date')));
    $carrental->days = $totaldays;
    $carrental->radio = $request->get('radio');
    $carrental->save();
    
    // Retrieve available vehicles based on drop-off date and time
    $default_time = strtotime('0000-00-00');
    $time1 = explode(' ', $date21);
    $time1d = $time1[0];
    $time1t = $time1[1];
    $vehicle = DB::table('vehicles')
    ->leftJoin('vehicle_availities', 'vehicle_availities.vehicle_id', '=', 'vehicles.id')
    ->select('vehicles.*', 'vehicle_availities.drop_date as dropupdate')
        // ->where([
        //     ['drop_date', '<=', $time1d],
        //     ['drop_time', '<', $time1t],
        // ])
        // ->orWhere([
        //     ['drop_date', '<', $time1d],
        //     ['drop_time', '>', $time1t],
        // ])
        // ->orWhere('drop_date', '=', $default_time)
        // ->orWhere('status', '=', 1)
        ->get();

    // Get the latest booking detail
    $carrental = Bookingdetail::orderBy('id', 'DESC')->first();
    return view('user.carlisting', compact('setting', 'vehicletype', 'vehicle', 'carrental'));
}

public function carlistings(Request $request)
{
   
    $setting = Generalsetting::first();
    $vehicletype = VehicleType::get();

    // Clear session data for extra hours, GST, and hours
    if (Session::has('extrahours')) { 
        Session::forget('extrahours'); 
    }
    if (Session::has('gst')) { 
        Session::forget('gst'); 
    }
    if (Session::has('hours')) { 
        Session::forget('hours'); 
    }

    // Store pickup and drop dates in session
    $date1 = $request->get('pickup_date');
    $date2 = $request->get('drop_date');
    
    Session::put('pickup', $date1);
    Session::put('drop', $date2);
    
    
    // Parse the dates
    $pickup = Carbon::parse($date1);
    $drop = Carbon::parse($date2);


    // Office open/close time
    $officeOpenTime = Carbon::create($pickup->year, $pickup->month, $pickup->day, 7, 0, 0);
    $officeCloseTime = Carbon::create($drop->year, $drop->month, $drop->day, 18, 0, 0); // 6 PM

    // Calculate rental hours
    $totalHours = $pickup->diffInHours($drop);
    Session::put('hours', $totalHours);

    // Check if the rental is within the same day (7 AM - 6 PM)
    if ($pickup->isSameDay($drop)) {
        // Check if the drop time is before 6 PM (use 12-hour price)
        if ($drop->lte($officeCloseTime)) {
            Session::put('rate_type', '12_hours_price');
        } 
        // If the car is returned after 6 PM on the same day (use 24-hour price)
        elseif ($drop->gt($officeCloseTime)) {
            Session::put('rate_type', '24_hours_price');
        }
    }

    // If the rental spans multiple days, apply the 24-hour rate per day
    if ($pickup->diffInDays($drop) >= 1) {
        Session::put('rate_type', '24_hours_price');
    }

    // Calculate total days, hours, and minutes for the rental period
    $date11 = date('Y-m-d H:i:s',strtotime($date1));
    $date12 = date('Y-m-d H:i:s',strtotime($date2));
    $date21 =  Carbon::parse($date11);
    $date22 =  Carbon::parse($date12);
    $totaldays = $date21->diffInDays($date22);   
    $totalhour = $date21->diffInHours($date22); 
    $totalminute = $date21->diffInMinutes($date22);
    if ($totalhour >= 24) {
        Session::put('days', $totaldays);
    } else {
        Session::put('days', 1);
    }
    //dd($totalhour);
    Session::put('hours', $totalhour);
    Session::put('minutes', $totalminute);

    // Calculate rental hours and minutes
    $time1 = explode(' ', $date11);
    $time2 = explode(' ', $date12);
    //dd($time1,$time2);
    $dateTimeObject1 = strtotime($time1[1]); 
    $dateTimeObject2 = strtotime($time2[1]);
    //dd($dateTimeObject1,$dateTimeObject2);
    if ($dateTimeObject2 < $dateTimeObject1) {
        $dateTimeObject2 = $dateTimeObject2 + 86400;
    }else{
        $dateTimeObject2 = $dateTimeObject2 + 0;
    } 
    $difft = ($dateTimeObject2 - $dateTimeObject1)/60;
    //dd($difft);
    $hours = $difft / 60;
    $rhours = floor($hours);
    $minutes = ($hours - $rhours) * 60;
    $rminutes = round($minutes);
    Session::put('rhours', $rhours);
    Session::put('rminutes', $rminutes);
    Session::put('minutes1', $difft);
   
    // Calculate extra km based on rental hours
    if ($totalhour % 24 == 0) {
        Session::put('km', ($totalhour / 24) * 200); 
    } elseif ($totalhour % 24 != 0) { 
        $n = $totalhour / 24;
        $w = floor($n);
        $s = $n - $w; 
        if ($s < 0.5) {
            Session::put('km', $w * 180);
        } elseif ($s >= 0.5 && $s < 0.9) {
            Session::put('km', ($w * 180) + 120);
        }
    }

    // Calculate extra hours if rental period exceeds 24 hours
    if ($totalhour >= 24) {
        if ($difft > 0 && $difft <= 60) {
            $h3 = $difft/60;
            //dd($h3);
            Session::put('extrahours', $h3);
        } elseif ($difft > 60) {
            $h3 = floor($difft / 60);
            $h2 = round(($difft / 60) - (floor($difft / 60))) * 60;
            //echo $h3; die;
            Session::put('extrahours', $h3);
            Session::put('extramin', $h2);
        }    
    } 
    elseif($totalhour >= 12 && $totalhour <=15) {
            $difft = $totalhour-12;
            $h3 = $difft; 
            $h2 = round($difft - $h3) * 60;
            //echo $h3; die;
            Session::put('extrahours', $h3);
            Session::put('extramin', $h2);
           
    } 

    // Save booking details
    $carrental = new Bookingdetail();
    if($request->get('pickup_location') == 'Others'){
        $carrental->pick_up_location = $request->get('pickup_location_other');
    }else{
        $carrental->pick_up_location = $request->get('pickup_location');
    }
    
    $carrental->start_date = date('Y-m-d H:i:s', strtotime($request->get('pickup_date')));
    if($request->get('pickup_location') == 'Others'){
        $carrental->drop_off_location = $request->get('drop_location_other');
    }else{
        $carrental->drop_off_location = $request->get('drop_location');
    }
    
    $carrental->end_date = date('Y-m-d H:i:s', strtotime($request->get('drop_date')));
    $carrental->days = $totaldays;
    $carrental->radio = $request->get('radio');
    $carrental->save();
    
    // Retrieve available vehicles based on drop-off date and time
    $default_time = strtotime('0000-00-00');
    $time1 = explode(' ', $date21);
    $time1d = $time1[0];
    $time1t = $time1[1];
    $vehicle = DB::table('vehicles')
        ->leftJoin('vehicle_availities', 'vehicle_availities.vehicle_id', '=', 'vehicles.id')
    ->select('vehicles.*', 'vehicle_availities.drop_date as dropupdate')

        // ->where([
        //     ['drop_date', '<=', $time1d],
        //     ['drop_time', '<', $time1t],
        // ])
        // ->orWhere([
        //     ['drop_date', '<', $time1d],
        //     ['drop_time', '>', $time1t],
        // ])
        // ->orWhere('drop_date', '=', $default_time)
        // ->orWhere('status', '=', 1)
        ->get();

    // Get the latest booking detail
    $carrental = Bookingdetail::orderBy('id', 'DESC')->first();

    return view('user.carlisting', compact('setting', 'vehicletype', 'vehicle', 'carrental'));
}


    // public function enquiry(Request $request)
    // {
    //     $enquiry = new Enquiry;
    //     $enquiry->create($request->all());
    //     return redirect('/contact')->with('success', "successfully Inserted");
    // }
    
   public function enquiry(Request $request)
{
    // Validate the form data
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'nullable|email|max:255',
        'mobile' => 'required|digits:10',
        'enquiryDate' => 'required|date',
        'message' => 'nullable|string',
    ]);

    // If validation passes, create the enquiry
    Enquiry::create($request->all());

    // Redirect back with success message
    return redirect('/contact')->with('success', 'Successfully Inserted');
}

    public function cardetail($vehiclename, $id)
    { 
        // Fetch general settings
        $setting = Generalsetting::first();
        
        // Fetch vehicle types
        $vehicletype = VehicleType::get();
        
        // Retrieve a specific vehicle based on the provided name
        $vehicle = Vehicle::where('name', $vehiclename)->first();
        
        // Retrieve the booking detail for the provided id
        $carrental = Bookingdetail::orderBy('id', 'DESC')->first();
        
        // Return the view with the fetched data
        return view('user.cardetail', compact('setting', 'vehicletype', 'vehicle', 'carrental'));
    }

    public function feedback(Request $request)
    {
        $feedback = new Feedback();
        $feedback->create($request->all());
        return redirect('/cardetail/{id}')->with('success','Thank You for Your Valueable Review');
    }

    // public function checkout($vehiclename,$id)
    // {
    //     // echo $vehiclename;
    //     // echo $id; die();
    //     $setting = Generalsetting::first();
    //     $vehicletype= VehicleType::get();
    //     //$vehicles = Vehicle::where('id', $id)->where('name',$vehiclename)->first();
    //     $vehicle = Vehicle::where('name',$vehiclename)->first();
    //     //echo "<pre>"; print_r($vehicle->name);  
    //     Bookingdetail::where('id', $id)->update(array('vehiclename' =>    $vehiclename));
    //      $carrentals = Bookingdetail::where('id',$id)->first();
        
    //      //echo "<pre>"; print_r($carrentals); die();
        
    //     $mytime = \Carbon\Carbon::now();
    //     $mytime = $mytime->toDateTimeString(); 
    //     $coupon=Coupon::all();
    //     $coupon = json_decode($coupon);
    //     if (@$coupon[0] != null && $coupon[0]->end_date >= $mytime) {
    //         $coupon_code = $coupon[0]->coupon_code;
    //         $coupon= $coupon[0]->coupon_discount;
    //     }else{
    //         $coupon = null;
    //         $coupon_code = null;
    //     } 
    //     //echo "<pre>";  print_r($carrentals); die();
    //     return view('user.checkout',compact('vehicle','setting','vehicletype','coupon','coupon_code','carrentals'));

    // }
    
    public function checkout($vehiclename, $id)
{
    $setting = Generalsetting::first();
    $vehicletype = VehicleType::get();

    // Retrieve the vehicle by name and get its ID
    $vehicle = Vehicle::where('name', $vehiclename)->first();

    // Update the booking details with both vehicle name and vehicle ID
    Bookingdetail::where('id', $id)->update([
        'vehiclename' => $vehiclename,
        'vehicle_id' => $vehicle->id,  // Adding vehicle_id to the update
    ]);

    // Retrieve the booking details after updating
    $carrentals = Bookingdetail::where('id', $id)->first();

    $location = Location::get();

    // Coupon logic
    $mytime = \Carbon\Carbon::now();
    $mytime = $mytime->toDateTimeString(); 
    $coupon = Coupon::all();
    $coupon = json_decode($coupon);
    if (@$coupon[0] != null && $coupon[0]->end_date >= $mytime) {
        $coupon_code = $coupon[0]->coupon_code;
        $coupon = $coupon[0]->coupon_discount;
    } else {
        $coupon = null;
        $coupon_code = null;
    }

    // Pass variables to the view
    return view('user.checkout', compact('vehicle', 'setting', 'vehicletype', 'coupon', 'coupon_code', 'carrentals', 'location'));
}

public function order(Request $request,$vehiclename,$id)
    {

        if (!auth()->check()) {
            session(['vehiclename' => $vehiclename, 'vehicle_id' => $id]);
            return redirect()->route('register')->with('url.intended', url()->current());
            return redirect()->route('login')->with('url.intended', url()->current());

        }

        // if(Auth::check()) {
                //echo "<pre>"; print_r($request->all()); die();
        $carrental = Bookingdetail::join('vehicles', 'vehicles.name', '=', 'bookingdetails.vehiclename')
            ->where('bookingdetails.id',$id)
            ->get(['bookingdetails.*', 'vehicles.picture']);
        $date = json_decode($carrental);
        //echo "<pre>"; print_r($carrental);
        $price=$request->get('hprice');
        $vehicle = Vehicle::join('bookingdetails', 'bookingdetails.vehiclename','=','vehicles.name')
        ->where('bookingdetails.id',$id)
        ->get('*');
        //echo "<pre>"; print_r($vehicle); die();
        Session::put('price', $price);
        Session::put('id', $id);
        Session::put('vehicle', $vehicle);
        $vehicle = json_decode($vehicle);
        $time1 = explode(' ',$vehicle[0]->start_date);  
        $time2 = explode(' ',$vehicle[0]->end_date);
        // echo "<pre>"; print_r($vehicle);
        // echo "<pre>"; print_r($time1);
        // echo "<pre>"; print_r($time2); die();
        $unique_no = Selfdriving_Booking::orderBy('order_id', 'DESC')->pluck('order_id')->first();
        if($unique_no == null or $unique_no == ""){
        #If Table is Empty
        $unique_no = 1001;
        }
        else{
        #If Table has Already some Data
        $unique_no = $unique_no + 1;
        //order_id->order_id = ''.$unique_no;
        }
        $book = new Selfdriving_Booking();
        $book->vehicle_id = $vehicle[0]->vehicle_id;
        $book->start_address = $vehicle[0]->pick_up_location;
        $book->end_address = $vehicle[0]->drop_off_location;
        $book->price = $request->get('hprice'); 
        $book->start_date = $time1[0];
        $book->end_date = $time2[0]; 
        $book->start_time = $time1[1];
        $book->end_time =$time2[1];
        $book->carname = $vehicle[0]->vehiclename;
        $book->order_id = $unique_no; 
        $book->coupon = $request->get('coupon_code'); 
        //echo "<pre>"; print_r($book); die();
        $book->save();
        $book->id;
        Session::put('bookid', $book->id);
        //echo "<pre>"; print_r($book->id); die();
        // return $vehicle[0]->pickup_location;
        Vehicle::where('name',$vehiclename)->update(array('drop_date'=>$time2[0],'drop_time'=>$time2[1],'status'=>2));
        
       
            $email=Auth::user()->email;
            $name=Auth::user()->name;
            $phone=Auth::user()->phone;
            // $name=Auth::user()->name;
            
            Selfdriving_Booking::where('id', $book->id)->update(array('mobile' => $phone));
            // User::where('mobile', $mobile)->update(array
            // ('start_address' => $vehicle[0]->pick_up_location,
            //     'end_address'=>$vehicle[0]->drop_location, 
            //     'date1' =>$time1[0], 
            //     'date2'=>$time2[0], 
            //     'price'=>$request->get('hprice') 
            // ));
            
            // $sendmails = ['support@aapnicar.com','saurabh@aapnicar.com','bookings@aapnicar.com', 'care@aapnicar.com'];
            //echo "<pre>"; print_r($book); die();
            Mail::send('user.bookingmail_send', array(
            'order_id' =>$unique_no,
            'name' =>$name,
            'email'=>$email,
            'mobile'=>$phone,
            'price' => $request->get('hprice'),
            'vehiclename' =>$vehicle[0]->vehiclename,
            'start_date' =>$time1[0], 
            'start_time' =>$time1[1],
            'end_date' =>$time2[0],
            'end_time' =>$time2[1], 
            'startaddress'=> $vehicle[0]->pick_up_location,
            'endaddress'=>$vehicle[0]->drop_off_location,
        ), function($message) use ($request){
            $message->from(Auth::user()->email);
            $message->to('saurabh@aapnicar.com','booking@aapnicar.com')->subject('New Booking Confirmation Mail');
        }); 
        
         Mail::send('user.bookingmail_send', array(
            'order_id' =>$unique_no,
            'name' =>$name,
            'email'=>$email,
            'mobile'=>$phone,
            'price' => $request->get('hprice'),
            'vehiclename' =>$vehicle[0]->vehiclename,
            'start_date' =>$time1[0], 
            'start_time' =>$time1[1],
            'end_date' =>$time2[0],
            'end_time' =>$time2[1], 
            'startaddress'=> $vehicle[0]->pick_up_location,
            'endaddress'=>$vehicle[0]->drop_off_location,
        ), function($message) use ($request){ 
            $message->from('booking@aapnicar.com');
            $message->to(Auth::user()->email)->subject('Booking Confirmation Mail');
        }); 
        
                 return redirect()->route('paytm');           
            
        
        // else {
        //     return redirect()->route('login');
        // }
    } 
}