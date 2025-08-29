<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\PopupRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class PopupCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class PopupCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Popup::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/popup');
        CRUD::setEntityNameStrings('popup', 'popups');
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
        $this->crud->removeColumn('image');
        $this->crud->addColumn([
              'name' => 'image', // The db column name
              'label' => "Image", // Table column heading
              'type' => 'image',
              'prefix' => 'storage/',
              //'disk' => 'public', 
              'height' => '50px',
              'width' => '50px',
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
        CRUD::setValidation(PopupRequest::class);
        CRUD::setFromDb(); // set fields from db columns.
        CRUD::addField([
            'name' => 'image', 
            'type' => 'upload', 
            'label' => 'Popup Image',
            'upload' => true, 
            //'disk'      => 'public',
             'withFiles' =>[
                'disk' => 'public', // the disk where file will be stored
                'path' => 'popup', 
                'fileNamer' => \Backpack\CRUD\app\Library\Uploaders\Support\FileNameGenerator::class,
                ] 
            //'temporary' => 10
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
        $this->crud->removeColumn('image');
        $this->crud->addColumn([
            'name' => 'image',
            'label' => 'Popup Image',
            'type' => 'image',
             'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);
        CRUD::column('created_at');
        CRUD::column('updated_at');
        CRUD::column('deleted_at');
    }
}
