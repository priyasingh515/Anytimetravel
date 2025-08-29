<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\SliderRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Backpack\CRUD\app\Library\Validation\Rules\ValidUpload;
/**
 * Class SliderCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class SliderCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Slider::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/slider');
        CRUD::setEntityNameStrings('slider', 'sliders');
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
        $this->crud->addColumn('id');
        $this->crud->addColumn('caption');
        $this->crud->removeColumn('logo');
        $this->crud->addColumn([
              'name' => 'logo', // The db column name
              'label' => "logo", // Table column heading
              'type' => 'image',
              'prefix' => 'storage/',
              //'disk' => 'public', 
              'height' => '50px',
              'width' => '50px',
            ]);
        $this->crud->addColumn([
            'name' => 'status',
            'type' => 'select_from_array',
            'options' => [0 => 'Blocked', 1 => 'Active'],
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
        CRUD::setValidation(SliderRequest::class);
        //CRUD::setFromDb(); // set fields from db columns.
        CRUD::field('caption');
        // CRUD::addField([
        //     'name' => 'caption_slug',
        //     'label' => 'Caption Slug',
        //     'type' => 'slug',
        //     'target' =>'caption',
        //     'attributes' => ["readonly" => "readonly"],

        // ]);
        CRUD::addField([
        'name'      => 'logo',
        'label'     => 'Slider Image',
        'type'      => 'upload',
        'upload'    => true,
        'disk'      => 'public', // storage/app/public
        // 'prefix'    => 'storage/', // URL prefix
    ]);
        CRUD::field('title');
        CRUD::field('description');
        $this->crud->addField([
            'name' => 'status',
            'label' => 'Status',
            'type' => 'select_from_array',
            'options' => [0 => 'Blocked', 1 => 'Active'],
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
        $this->crud->removeColumn('logo');
        $this->crud->addColumn([
            'name' => 'logo',
            'label' => 'Slider Image',
            'type' => 'image',
            'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);
        $this->crud->column('title');
        $this->crud->column('description');
        CRUD::column('created_at');
        CRUD::column('updated_at');
        CRUD::column('deleted_at');
    }
}
