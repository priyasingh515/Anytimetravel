<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\VehicleRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use App\Models\Vehicle;
use App\Models\Selfdriving_Booking;

/**
 * Class VehicleCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class VehicleCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Vehicle::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/vehicle');
        CRUD::setEntityNameStrings('vehicle', 'vehicles');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        //CRUD::addButtonFromView('top', 'booked_vehicles', 'bookedv', 'end');
        // CRUD::addButtonFromView('top', 'oneway', 'oneway', 'end');
        // CRUD::addButtonFromView('top', 'twoway', 'twoway', 'end');
        $this->crud->column('id');
        $this->crud->column('name');
        $this->crud->column('car_number');
        $this->crud->addColumn([
            'name'            => 'way_type',
            'type'            => 'select_from_array',
            'options'         => [0 => 'One Way', 1 => 'Two Way', 2 => 'Both'],
        ]);
        $this->crud->column('rate_24')->type('number')->prefix('₹');
        $this->crud->column('color');
        $this->crud->column('cartype');
        $this->crud->addColumn([
              'name' => 'picture', // The db column name
              'label' => "Picture", // Table column heading
              'type' => 'image',
              'prefix' => 'storage/vehicle/',
              //'disk' => 'public', 
              'height' => '50px',
              'width' => '50px',
            ]); 
        $this->crud->addColumn([
            'name' => 'status',
            'type' => 'select_from_array',
            'options' => [1 => 'Available' , 2 => 'Unavailable'],
        ]);


    }

    public function booked_vehicles()
    {
        $booked = Selfdriving_Booking::where('status',1)->get();
        return view('booked',compact('booked'));
    }

     public function oneway()
    {
        $oneway = Vehicle::where('way_type',0)->get();
        return view('oneway',compact('oneway'));
    }

    public function twoway()
    {
        $twoway = Vehicle::where('way_type',1)->get();
        return view('twoway',compact('twoway'));
    }

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(VehicleRequest::class);
        //CRUD::setFromDb(); // set fields from db columns.
        $this->crud->addField([
            'name'            => 'name',
            'label'           => "Vehicle Name",
            'type'            => 'text',
            'wrapper'   => [
            'class'      => 'form-group col-md-6'
            ], 
        ]);

        $this->crud->addField([
            'type'            => 'select',
            'name'            => 'vehicle_type_id',
            'label'           => "Vehicle Type",
            'entity'          => 'vehicletype',
            'attribute'       => 'name',
            'pivot'           => true,
            'wrapper'   => [
                'class'      => 'form-group col-md-6'
            ], 
        ]);

        $this->crud->addField([
            'name'            => 'car_number',
            'label'           => "Vehicle Number",
            'type'            => 'text',
            'wrapper'   => [
                'class'      => 'form-group col-md-6 mt-2'
            ], 
        ]);

        $this->crud->addField([
            'name'            => 'way_type',
            'label'           => "Choose Way Type",
            'type'            => 'radio',
            'options'         => [0 => 'One Way', 1 => 'Two Way', 2 => 'Both'],
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
            'inline'          => true,
        ]);

        $this->crud->addField([
            'name'            => 'description',
            'label'           => "Vehicle Details",
            'type'            => 'textarea',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
            'attribute'       =>  ['rows' => 20, 'cols' => 50],
        ]);

        

        $this->crud->addField([
            'name'            => 'picture',
            'label'           => "Vehicle Image",
            'type'            => 'upload',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
            'upload'           => true,
            'disk'            => 'public',

        ]);

        $this->crud->addField([
            'name'            => 'passenger',
            'label'           => "No of Passenger",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);
        $this->crud->addField([
            'name'            => 'extra_km',
            'label'           => "Extra KM Rate",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);
        $this->crud->addField([
            'name'            => 'extra_hours',
            'label'           => "Extra Hours Rate",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

        $this->crud->addField([
            'name'            => 'gear_shift',
            'label'           => "Gear Shift",
            'type'            => 'text',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

        $this->crud->addField([
            'name'            => 'baggage',
            'label'           => "No of baggage",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

        $this->crud->addField([
            'name'            => 'model',
            'label'           => "Car Model",
            'type'            => 'text',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

        $this->crud->addField([
            'name'            => 'year',
            'label'           => "Year",
            'type'            => 'text',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

         $this->crud->addField([
            'name'            => 'color',
            'label'           => "Car Color",
            'type'            => 'text',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

         $this->crud->addField([
            'name'            => 'fuel_type',
            'label'           => "Fuel Type",
            'type'            => 'text',
           
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

          $this->crud->addField([
            'name'            => 'fasttag_price',
            'label'           => "FastTag",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

           $this->crud->addField([
            'name'            => 'sd',
            'label'           => "Security Deposite",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

     $this->crud->addField([
            'name'            => 'rate_24',
            'label'           => "Rate 24 Hours",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

      $this->crud->addField([
            'name'            => 'offer_price',
            'label'           => "Offer Price",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

        $this->crud->addField([
            'name'            => 'free_km_without_fuel',
            'label'           => "Free Km for 24 Hours",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

        $this->crud->addField([
            'name'            => 'hours_12',
            'label'           => "Price for 12 Hours",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);
        $this->crud->addField([
            'name'            => 'km_free1',
            'label'           => "Free Km for 12 Hours",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

        $this->crud->addField([
            'name'            => 'hours_6',
            'label'           => "Price for 6 Hours",
            'type'            => 'number',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);

        $this->crud->addField([
            'name'            => 'gst',
            'label'           => "GST",
            'type'            => 'text',
            'wrapper'   => [
        'class'      => 'form-group col-md-6 mt-2'
     ], 
        ]);



        /**
         * Fields can be defined using the fluent syntax:
         * - CRUD::field('price')->type('number');
         */
    }

    /**
     * Define what happens when the Update operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-update
     * @return void
     */
    protected function setupUpdateOperation()
    {
        $this->setupCreateOperation();
    }

     protected function setupShowOperation()
    {
        $this->setupListOperation();   
        CRUD::column('description');
        CRUD::column('picture');
        CRUD::column('passenger');
        CRUD::column('gear_shift');
        CRUD::column('baggage');
        CRUD::column('vehicletype');
        CRUD::column('created_at');
        CRUD::column('deleted_at');
    }
}
