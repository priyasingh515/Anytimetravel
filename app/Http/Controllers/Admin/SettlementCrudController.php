<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\SettlementRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use App\Models\Selfdriving_Booking;
use App\Models\Settlement;
use App\Models\User;
use App\Models\Generalsetting;
use Illuminate\Http\Request;
use PDF;
/**
 * Class SettlementCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class SettlementCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Selfdriving_Booking::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/settlement');
        CRUD::setEntityNameStrings('settlement', 'settlements');

    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('user');
        CRUD::column('start_address');
        CRUD::column('end_address');
        // CRUD::addButtonFromView('line', 'viewsettlement', 'addsettlement', 'end');
        // CRUD::addButtonFromView('line', 'storesettlement', 'updatesettlement', 'end');
        
        $this->crud->addButton('line', 'addsettelment', 'view', 'backpack::crud.buttons.addsettelment', 'end');
        $this->crud->addButton('line', 'updatesettelment', 'view', 'backpack::crud.buttons.updatesettelment', 'end');
    }

     public function viewsettlement($id)
    {
        $user = Selfdriving_Booking::join('users', 'users.phone','=','selfdriving_booking.mobile')
        ->where('selfdriving_booking.id', $id)
        ->get(['selfdriving_booking.*', 'users.name','users.email','users.phone']);
        
        $settlement = Settlement::join('selfdriving_booking','selfdriving_booking.id','=','settlements.order_id')
        ->where('settlements.order_id',$id)
        ->get(['settlements.penalty','settlements.damage','settlements.fasttag','settlements.extra_km',
        'settlements.extra_hours','settlements.extra_days','settlements.order_id']);
        //echo "<pre>"; print_r($settlement); die();
        return view('settlement',compact('user','settlement'));
    }

     public function storesettlement(Request $request, $id)
    {
         
        
        
        
        $id = $request->id;
        $settlement = Settlement::where('order_id',$id)->first();
        //echo "<pre>"; print_r($settlement); die();
        return view('updatesettlement',compact('id','settlement'));
        
    }

    public function store(Request $request,$id)
    {
       // echo "<pre>"; print_r($request->id); die();
        
        $penalty = @$request->get('penalty');
        $extra_km = @$request->get('extra_km');
        $extra_hours = @$request->get('extra_hours');
        $fasttag = @$request->get('fasttag');
        $extra_days = @$request->get('extra_days');
        $damage = @$request->get('damage');
        $settlement_msg = @$request->get('settlement_msg');
        $refund_msg = @$request->get('refund_msg');
        $settlement_file = @$request['settlement_file']->store('settlement_file', 'public');
        $refund_file = @$request['refund_file']->store('refund_file', 'public');
        $order_id = $id;
        $settlement = Settlement::where('id', $id)->updateOrCreate(array('fasttag' => $fasttag, 'extra_days' => $extra_days, 
        'damage' => $damage,'penalty'=> $penalty, 'extra_km'=>$extra_km, 'extra_hours'=>$extra_hours,'order_id'=>$order_id,'settlement_msg'=>$settlement_msg, 'settlement_file'=>$settlement_file, 'refund_msg'=>$refund_msg,'refund_file'=>$refund_file));
        $user = Selfdriving_Booking::join('users', 'users.phone','=','selfdriving_booking.mobile')
        ->where('selfdriving_booking.id', $order_id)
        ->get('selfdriving_booking.*', 'users.name','users.email','users.phone');
        //echo "<pre>"; print_r($user); die();
         return view('settlement',compact('settlement','user'));
    }

    public function generatePDF(Request $request, $id)
    {  
      // share data to view   
    //   $user = Selfdriving_Booking::where('selfdriving_booking.id', $id)
    //   ->join('users', 'users.mobile','=','selfdriving_booking.mobile')
    //   ->get('selfdriving_booking.*','users.*');
        $setting = Generalsetting::first();
        //echo $setting->logo; die();
         $user = User::find($id);
         $user = Selfdriving_Booking::join('users', 'users.phone','=','selfdriving_booking.mobile')
        ->where('selfdriving_booking.id', $id)
        ->get(['selfdriving_booking.*', 'users.name','users.email','users.phone']);
        //return $user;
       
       $settlement = Settlement::join('selfdriving_booking','selfdriving_booking.id','=','settlements.order_id')
       ->where('settlements.order_id',$id)
       ->get(['settlements.penalty','settlements.damage','settlements.fasttag','settlements.extra_km',
       'settlements.extra_hours','settlements.extra_days','settlements.order_id']); 
       //return $settlement;
        $unique_no = Selfdriving_Booking::orderBy('order_id', 'DESC')->pluck('order_id')->first();
        
    $name=$user[0]->name;
    $email=$user[0]->email;
    $mobile=$user[0]->phone; 
    $startaddress=$user[0]->start_address;
    $endaddress=$user[0]->end_address;
    $start_date=$user[0]->start_date; 
    $end_date=$user[0]->end_date;
    $price=$user[0]->price;
    $fasttag=$settlement[0]->fasttag;
    $extra_days=$settlement[0]->extra_days;
    $damage=$settlement[0]->damage;
    $unique_no=$user[0]->order_id;
    $data = [
        'order_id' =>$unique_no,
        'name'     => $name,
        'email'    => $email,
        'mobile'   => $mobile,
        'startaddress'=> $startaddress,
        'endaddress'  => $endaddress,
        'start_date'  => $start_date,
        'end_date    '=> $end_date,
        'price'       => $price,
        'fasttag'     => $fasttag,
        'extra_days'  => $extra_days, 
        'damage'      => $damage, 
        ]; 
        $data = compact('unique_no','name','email', 'mobile', 'startaddress', 'endaddress', 'start_date', 'end_date', 'price', 'fasttag', 'extra_days', 'damage');
        
        $pdf = PDF::loadView('myPDF', $data); 
      // download PDF file with download method
      return $pdf->download('invoice.pdf',compact('user','settlement','data','setting'));
    //return $data;
    }



 
}
