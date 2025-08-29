<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\TwowayRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class TwowayCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class TwowayCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Twoway::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/twoway');
        CRUD::setEntityNameStrings('twoway', 'twoways');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        //CRUD::setFromDb(); // set columns from db columns.
        $this->crud->column('id');
        $this->crud->column('name');
        $this->crud->column('car_number');
        $this->crud->column('price_per_km');
        $this->crud->addColumn([
            'name' => 'status',
            'type' => 'select_from_array',
            'options' => [1 => 'Available' , 2 => 'Booked' , 3 => 'Not Available'],
        ]);
        $this->crud->column('user');
         CRUD::addClause('where', 'way_type', '=', 1);
        /**
         * Columns can be defined using the fluent syntax:
         * - CRUD::column('price')->type('number');
         */
    }

    /**
     * Define what happens when the Create operation is loaded.
     * 
     * @see https://backpackforlaravel.com/docs/crud-operation-create
     * @return void
     */
    protected function setupCreateOperation()
    {
        CRUD::setValidation(TwowayRequest::class);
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
        $this->crud->addColumn([
            'name' => 'status',
            'type' => 'select_from_array',
            'options' => [1 => 'Available' , 2 => 'Booked' , 3 => 'Not Available'],
        ]);   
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
