<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\EnquiryRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class EnquiryCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class EnquiryCrudController extends CrudController
{
    use \Backpack\CRUD\app\Http\Controllers\Operations\ListOperation;
    //use \Backpack\CRUD\app\Http\Controllers\Operations\CreateOperation;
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
        CRUD::setModel(\App\Models\Enquiry::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/enquiry');
        CRUD::setEntityNameStrings('enquiry', 'enquiries');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
    protected function setupListOperation()
    {
        CRUD::column('id');
        CRUD::setFromDb(); // set columns from db columns.
        $this->crud->removeColumn('status');
         $this->crud->addColumn([
            'name'            => 'status',
            'type'            => 'select_from_array',
            'options'         => [1 => 'Pending', 2 => 'Resolved'],
        ]);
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
        CRUD::setValidation(EnquiryRequest::class);
        CRUD::setFromDb(); // set fields from db columns.
         $this->crud->addField([
            'name'            => 'status',
            'label'           => "Active Status",
            'type'            => 'select_from_array',
            'options'         =>  [1 => 'Pending', 2 => 'Resolved'],
        ]);
        /**
         * Fields can be defined using the fluent syntax:
         * - CRUD::field('price')->type('number');
         */
    }
    protected function setupShowOperation()
{
    CRUD::column('id');
    CRUD::column('name');
    CRUD::column('email');
    CRUD::column('mobile');
    CRUD::column('enquiryDate');
    CRUD::column('message');
    
    // Add the status column with the select options
    CRUD::addColumn([
        'name'    => 'status',
        'label'   => 'Status',
        'type'    => 'select_from_array',
        'options' => [1 => 'Pending', 2 => 'Resolved'],
    ]);

    // By not adding created_at and updated_at here, they will not be displayed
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
}
