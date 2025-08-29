<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\OnewayRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use App\Models\Selfdriving_Booking;

/**
 * Class OnewayCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class OnewayCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    // use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
    // use \Backpack\CRUD\app\Http\Controllers\Operations\UpdateOperation;
    // use \Backpack\CRUD\app\Http\Controllers\Operations\DeleteOperation;
    use \Backpack\CRUD\app\Http\Controllers\Operations\ShowOperation;

    /**
     * Configure the CrudPanel object. Apply settings to all operations.
     * 
     * @return void
     */
    public function setup()
    {
        CRUD::setModel(\App\Models\Selfdriving_Booking::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/orders');
        CRUD::setEntityNameStrings('oneway', 'Orders');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
{
    // Assuming 'user' is the relationship method in your model.
    $this->crud->addColumn([
        'name' => 'id', // This is the foreign key in your table
        'label' => 'User Name', // Label of the column in the list view
        'type' => 'select',
        'entity' => 'user', // The method that defines the relationship in your model
        'attribute' => 'name', // The column name in the related table you want to show
        'model' => "App\Models\User" // related model
    ]);

    $this->crud->column('mobile');

    // Add where clause for status
    CRUD::addClause('where', 'status', '!=', 0);

    $this->crud->column('start_address');
    $this->crud->column('end_address');

    // Status column with options
    $this->crud->addColumn([
        'name' => 'status',
        'type' => 'select_from_array',
        'options' => [1 => 'Approved', 2 => 'Reject'],
    ]);
}

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(OnewayRequest::class);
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
    }

    protected function setupShowOperation()
{
    $this->setupListOperation();
    
    // Assuming 'user' is the relationship method in your model and you want to display the 'name'
    $this->crud->addColumn([
        'name' => 'id', // This is the foreign key in your table
        'label' => 'User Name', // Label of the column in the show view
        'type' => 'select',
        'entity' => 'user', // The method that defines the relationship in your model
        'attribute' => 'name', // The column name in the related table you want to show
        'model' => "App\Models\User" // related model
    ]);

    // Status column with custom options
    $this->crud->addColumn([
        'name' => 'status',
        'type' => 'select_from_array',
        'options' => [1 => 'Available', 2 => 'Booked', 3 => 'Not Available'],
    ]);   

    CRUD::column('price');
    CRUD::column('start_date');
    CRUD::column('end_date');

    // Formatting start_time to include AM/PM
    $this->crud->addColumn([
        'name' => 'start_time',
        'label' => 'Start Time',
        'type' => 'text',
        'value' => function($entry) {
            return \Carbon\Carbon::parse($entry->start_time)->format('h:i A');
        },
    ]);

    // Formatting end_time to include AM/PM
    $this->crud->addColumn([
        'name' => 'end_time',
        'label' => 'End Time',
        'type' => 'text',
        'value' => function($entry) {
            return \Carbon\Carbon::parse($entry->end_time)->format('h:i A');
        },
    ]);

    CRUD::column('carname');
    CRUD::column('order_id');
    CRUD::column('coupon');
    CRUD::column('created_at');
    CRUD::column('updated_at');
    CRUD::column('deleted_at');
}
}
