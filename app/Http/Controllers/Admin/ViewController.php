<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Http\Request;
use Backpack\CRUD\app\Library\Widget;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Selfdriving_Booking;
use App\Models\Vehicle_Availities;
use DB;

class ViewController extends Controller
{
   public function viewavaibility()
   {
    //  $vehicle = DB::table('vehicles')
    //     ->Join('selfdriving_booking','vehicles.name','=','selfdriving_booking.carname')
    //     ->select('vehicles.name','selfdriving_booking.start_date',
    //     'selfdriving_booking.start_time','selfdriving_booking.end_date','selfdriving_booking.end_time','vehicles.id'
    //     )
    //     ->get();

    $vehicle = DB::table('vehicles')
    ->join('selfdriving_booking', 'vehicles.id', '=', 'selfdriving_booking.vehicle_id')
    ->select('vehicles.name', 'selfdriving_booking.start_date', 'selfdriving_booking.start_time', 'selfdriving_booking.end_date', 'selfdriving_booking.end_time', 'vehicles.id')
    ->whereIn('selfdriving_booking.id', function ($query) {
        $query->select(DB::raw('MAX(id)'))
            ->from('selfdriving_booking')
            ->groupBy('vehicle_id'); // Group by vehicle_id instead of carname
    })
    ->get();


    //echo "<pre>"; print_r($vehicle); die();
    return view('viewavaibility',compact('vehicle'));
   }

   public function viewvehicleavaibility($id)
   {
     $vehicle = Vehicle::find($id); 
         Vehicle::join('selfdriving_booking', 'selfdriving_booking.carname','=','vehicles.name')
        ->where('vehicles.id', $id)
        ->get('vehicles.*','selfdriving_booking.start_date',
         'selfdriving_booking.start_time','selfdriving_booking.end_date','selfdriving_booking.end_time','vehicles.vehicle_id');
    //echo "<pre>"; print_r($vehicle); die();
    return view('viewvehicleavaibility',compact('vehicle'));
   }

//    public function changeavailibility(Request $request, $id)
//     {  
//         //echo "<pre>"; print_r($request->all()); die();
//         //return $request->post();
//        $status = $request->get('status');
       
//        //$d_date = $request->get('drop_date');
       
//         $this->validate($request, [
//             'status' => 'required',
             
//         ]);  
//         $d_date = date('Y-m-d', strtotime('-1 day'));
        
//         //$d_date = date('Y-m-d', strtotime('-1 day', strtotime($request->get('drop_date'))));
       
//         $affected = DB::table('vehicles')
//               ->where('id', $id)
//               ->update(['status' => $status, 'drop_date'=>$d_date]);       
               
//         $vehicle = DB::table('vehicles')
//         ->Join('selfdriving_booking','vehicles.name','=','selfdriving_booking.carname')
//         ->select('vehicles.name','selfdriving_booking.start_date',
//         'selfdriving_booking.start_time','selfdriving_booking.end_date','selfdriving_booking.end_time','vehicles.id'
//         )
//         ->get();
        
//         return view('viewavaibility')->with('vehicle', $vehicle)->with('success', 'Vehicle Status changed successfully');
//     }


public function changeavailibility(Request $request, $id)
    {  
        //echo "<pre>"; print_r($request->all()); die();
        //return $request->post();
       $status = $request->get('status');
       
       //$d_date = $request->get('drop_date');
       
        $this->validate($request, [
            'status' => 'required',
             
        ]);  
        $d_date = date('Y-m-d', strtotime('-1 day'));
        
        //$d_date = date('Y-m-d', strtotime('-1 day', strtotime($request->get('drop_date'))));
       
        $affected = DB::table('vehicles')
              ->where('id', $id)
              ->update(['status' => $status, 'drop_date'=>$d_date]);       
               
        $vehicle = DB::table('vehicles')
        ->Join('selfdriving_booking','vehicles.name','=','selfdriving_booking.carname')
        ->select('vehicles.name','selfdriving_booking.start_date',
        'selfdriving_booking.start_time','selfdriving_booking.end_date','selfdriving_booking.end_time','vehicles.id'
        )
        ->get();
        
        return redirect('admin/viewavaibility');
        // return re('viewavaibility')->with('success', 'Vehicle Status changed successfully');
        // return view('viewavaibility')->with('vehicle', $vehicle)->with('success', 'Vehicle Status changed successfully');
    } 

     public function viewdate( $id)
    {
          //$vehicle = Vehicle::find($id);
        $vehicle = Vehicle::find($id);
        return view('vehicledate',compact('vehicle'));
    }

    public function changedate(Request $request, $id)
    {  
        //echo "<pre>"; print_r($request->all()); die();
        $this->validate($request, [
            'pickup_date' => 'required',
            'drop_date' => 'required',
        ]);
        $carname = $request->get('carname');
        $time1 = explode(' ',$request->get('pickup_date'));  
        $time2 = explode(' ',$request->get('drop_date'));
        $start_date = $time1[0];
        $start_time = $time1[1];
        $end_date = $time2[0]; 
        $end_time =$time2[1];
        // return $start_date;
        // return $request->post();
        Selfdriving_Booking::where('id', $id)
        ->update(array('start_date' => $start_date,'end_date'=>$end_date,'start_time'=>$start_time,'end_time'=>$end_time));
        
        $vehicle = DB::table('vehicles')
        ->Join('selfdriving_booking','vehicles.name','=','selfdriving_booking.carname')->leftjoin('vehicle_availities', 'vehicles.id', '=', 'vehicle_availities.vehicle_id')
        ->select('vehicles.name','selfdriving_booking.start_date',
        'selfdriving_booking.start_time','selfdriving_booking.end_date','selfdriving_booking.end_time','vehicles.id','vehicle_availities.pickup_date as pickupdate,
        vehicle_availities.drop_date as dropdate',
        )
        ->get();
        
        // return $user; 
        return redirect('admin/viewavaibility');
    }
     
    public function vehicleAvailitiesDateStore(Request $request, $id)
{
    // Validate the incoming request data
    $this->validate($request, [
        'pickup_date' => 'required|date', // Validate that it's a date
        'drop_date' => 'required|date|after_or_equal:pickup_date', // Ensure drop_date is after or equal to pickup_date
    ]);

    // Find the vehicle or fail
    $vehicle = Vehicle::findOrFail($id);

    // Find the latest entry in Vehicle_Availities for the given vehicle_id
    $vehicleAvaility = Vehicle_Availities::where('vehicle_id', $id)
        ->orderBy('created_at', 'desc') // Order by the latest created entry
        ->first();

    // If an existing availability record is found, update it
    if ($vehicleAvaility) {
        $vehicleAvaility->pickup_date = $request->input('pickup_date');
        $vehicleAvaility->drop_date = $request->input('drop_date');
        $vehicleAvaility->save();
        // print_r('$vehicleAvaility');
    } else {
        // If no availability record is found, create a new one
        $vehicleAvaility = new Vehicle_Availities();
        $vehicleAvaility->vehicle_id = $id;
        $vehicleAvaility->pickup_date = $request->input('pickup_date');
        $vehicleAvaility->drop_date = $request->input('drop_date');
        $vehicleAvaility->save();
    }

    // Redirect to the availability view page with success message
    return redirect('admin/viewavaibility');
}
 

}
?>