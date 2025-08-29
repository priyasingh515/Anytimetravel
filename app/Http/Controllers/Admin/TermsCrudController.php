<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\TermsRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class TermsCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class TermsCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Terms::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/terms');
        CRUD::setEntityNameStrings('terms', 'terms');
    }

    /**
     * Define what happens when the List operation is loaded.
     * 
     * @see  https://backpackforlaravel.com/docs/crud-operation-list-entries
     * @return void
     */
     protected function setupListOperation()
    {
        // Set the columns to be displayed in the list view
        CRUD::column('id');
        CRUD::column('title');
        CRUD::column('description');

        // Define the fields for the form
        CRUD::field('id');
        CRUD::field('title');
        CRUD::addField([   
            'name'  => 'description',
            'label' => 'Description',
            'type'  => 'summernote',  // Change 'type' to 'summernote' for the editor
            'options' => [],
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
        CRUD::setValidation(TermsRequest::class);
        //CRUD::setFromDb(); // set fields from db columns.
        CRUD::field('title');
//         CRUD::addField([   // Summernote
//     'name'  => 'description',
//     'label' => 'Description',
//     'type'  => 'summernote',
//     'options' => [
//                'minheight' => 300,
//                'height' => 400,
//             ],
// ]);
        CRUD::field('description');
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
}
