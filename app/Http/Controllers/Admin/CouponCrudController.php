<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\CouponRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class CouponCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class CouponCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Coupon::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/coupon');
        CRUD::setEntityNameStrings('coupon', 'coupons');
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
        CRUD::column('id');
        CRUD::column('coupon_code');
        CRUD::column('coupon_discount');
        CRUD::column('end_date');
        $this->crud->addColumn([
            'name'            => 'status',
            'type'            => 'select_from_array',
            'options'         => [1 => 'Active', 2 => 'Inactive'],
        ]);
        $this->crud->addColumn([
            'name'            => 'coupon_usage',
            'type'            => 'select_from_array',
            'options'         => [1 => 'Single', 2 => 'Multiple'],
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
        CRUD::setValidation(CouponRequest::class);
        //CRUD::setFromDb(); // set fields from db columns.
        CRUD::field('coupon_code')->validationRules('required|alpha_num');

        $this->crud->addField([
            'name'            => 'coupon_discount',
            'label'           => "Coupon Discount",
            'type'            => 'number',
        ]);
        $this->crud->addField([
            'name'            => 'end_date',
            'label'           => "End Date",
            'type'            => 'date',
        ]);

        $this->crud->addField([
            'name'            => 'status',
            'label'           => "Active Status",
            'type'            => 'select_from_array',
            'options'         =>  [1 => 'Active', 2 => 'Inactive'],
        ]);

        $this->crud->addField([
            'name'            => 'coupon_usage',
            'label'           => "Coupon Usage",
            'type'            => 'select_from_array',
            'options'         =>  [1 => 'Single', 2 => 'Multiple'],
        ]);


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
        CRUD::column('created_at');
        CRUD::column('updated_at');
        CRUD::column('deleted_at');
    }
}
