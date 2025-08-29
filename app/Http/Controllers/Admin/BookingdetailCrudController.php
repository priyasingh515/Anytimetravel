<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\BookingdetailRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use App\Models\Selfdriving_Booking;

/**
 * Class BookingdetailCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class BookingdetailCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Selfdriving_Booking::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/bookingdetail');
        CRUD::setEntityNameStrings('bookingdetail', 'Awaited Request');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {

        $this->crud->query = $this->crud->query->join('users', 'users.phone', '=', 'selfdriving_booking.mobile')
                                            ->select('selfdriving_booking.*', 'users.name');

    CRUD::column('id');
    
    
    // Display the username from the users table
    $this->crud->addColumn([
        'name' => 'name',  // the column name in the joined table
        'label' => 'Username', // the label that will be displayed in the list
        'type' => 'text'
    ]);
    CRUD::column('mobile');
    CRUD::column('start_address');
    CRUD::column('start_date');
    CRUD::column('price');
    CRUD::column('carname');
    CRUD::column('order_id');

    $this->crud->addColumn([
        'name'    => 'status',
        'type'    => 'select_from_array',
        'options' => [0 => 'Pending', 1 => 'Approved', 2 => 'Reject'],
        'wrapper' => [
            'element' => 'button', // Use button as the wrapper element
            'class'   => 'btn btn-sm btn-primary',
        ],
    ]);
            $this->crud->addButton('line', 'awaited', 'view', 'backpack::crud.buttons.awaited', 'end');

    //   CRUD::addButtonFromView('line', 'accept', 'accept', 'end');


        /**
         * Columns can be defined using the fluent syntax:
         * - CRUD::column('price')->type('number');
         */
    }
    
    
        public function customAction($id)
    {
        $user = Selfdriving_Booking::join('users', 'users.phone', '=', 'selfdriving_booking.mobile')
            ->where('selfdriving_booking.id', $id)
            ->get(['selfdriving_booking.*', 'users.*']);
    
        return view('awaitedrequest', compact('user'));
        // echo"success";
    }

    // public function accept($id)
    // {
    //     $user = Selfdriving_Booking::join('users', 'users.phone', '=', 'selfdriving_booking.mobile')
    //     ->where('selfdriving_booking.id', $id)
    //     ->get(['selfdriving_booking.*', 'users.*']);
    //     //echo $user; die();
    //     return view('awaitedrequest',compact('user'));
    // }
    
    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(BookingdetailRequest::class);
        CRUD::setFromDb(); // set fields from db columns.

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
        $this->crud->addField([
            'name'            => 'status',
            'type'            => 'radio',
            'options'         => [ 1 => 'Approved',2 => 'Reject'],
        ]);
    }
}
