<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\LocationRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class LocationCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class LocationCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Location::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/location');
        CRUD::setEntityNameStrings('location', 'locations');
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
        CRUD::column('city');
        CRUD::column('state');
        CRUD::column('country');
        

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
        CRUD::setValidation(LocationRequest::class);
        CRUD::addField([
            'type' => 'select',
            'name' => 'country_id',
            'label' => "Country",
            'entity' => 'country',
            'attribute' => 'name',
            'pivot' => true,
        ]);
        CRUD::addClause('where', 'deleted_at', '=', null);
        CRUD::addField([
            'type' => 'select',
            'name' => 'state_id',
            'label'=> "State",
            'entity'=> 'state', 
            'attribute'   => "name",
        ]);
        CRUD::addClause('where', 'deleted_at', '=', null);

        CRUD::field('city');
        // CRUD::addField([
        //     'name' => 'city_slug',
        //     'label' => 'City Slug',
        //     'type' => 'slug',
        //     'target' =>'city',
        //     'attributes' => ["readonly" => "readonly"],

        // ]);
        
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
    }
}
