<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\GeneralsettingRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class GeneralsettingCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class GeneralsettingCrudController extends CrudController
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
        CRUD::setModel(\App\Models\Generalsetting::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/generalsetting');
        CRUD::setEntityNameStrings('generalsetting', 'generalsettings');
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
        
        // $this->crud->column([
        //     'name' => 'content',
        //      'type' => 'json',
        //     'label' => 'General Details',
        //     'escaped' => true,

        // ]);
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
        CRUD::setValidation(GeneralsettingRequest::class);
        //CRUD::setFromDb(); // set fields from db columns.
        $this->crud->addField([   
            
          'label' => 'Project Name',
          'type' => 'text',
          'name' => 'project_name',
          ]);
        $this->crud->addField([  
            'name' => 'title',
            'type'=> 'text',
            'label' => "Title",
        ]);

        $this->crud->addField([  
          'label' => 'Logo',
          'type' => 'upload',
          'name' => 'logo', 
          'upload' => true, 
          'disk'      => 'public',
          ]);

       // $this->crud->addField([  
        //   'label' => 'Favicon',
        //   'type' => 'upload',
        //   'name' => 'favicon', 
        //   'upload' => true, 
        //   'disk'      => 'public',
        //   ]);

        
        
        $this->crud->addField([  
            'name' => 'phone',
            'type'=> 'text',
            'label' => "Phone",
        ]);

        $this->crud->addField([  
            'name' => 'phone2',
            'type'=> 'text',
            'label' => "Mobile",
      ]);
        $this->crud->addField([  
            'name' => 'email',
            'type'=> 'email',
            'label' => "Email",
      ]);
        $this->crud->addField([  
            'name' => 'address1_title',
            'type'=> 'text',
            'label' => "Location 1 Title",
      ]);
        $this->crud->addField([  
            'name' => 'address1',
            'type'=> 'text',
            'label' => "Address 1",
      ]);
         $this->crud->addField([  
            'name' => 'address2_title',
            'type'=> 'text',
            'label' => "Location 2 Title",
      ]);
          $this->crud->addField([  
            'name' => 'address2',
            'type'=> 'text',
            'label' => "Address 2",
      ]);
           $this->crud->addField([  
            'name' => 'address3_title',
            'type'=> 'text',
            'label' => "Location 3 Title",
      ]);
            $this->crud->addField([  
            'name' => 'address3',
            'type'=> 'text',
            'label' => "Address 3",
      ]);
             $this->crud->addField([  
            'name' => 'address4_title',
            'type'=> 'text',
            'label' => "Location 4 Title",
      ]);
              $this->crud->addField([  
            'name' => 'address4',
            'type'=> 'text',
            'label' => "Address 4",
      ]);
               $this->crud->addField([  
            'name' => 'address5_title',
            'type'=> 'text',
            'label' => "Location 5 Title",
      ]);
      $this->crud->addField([  
            'name' => 'address5',
            'type'=> 'text',
            'label' => "Address 5",
      ]);

        $this->crud->addField([  
            'name' => 'open_days',
            'type'=> 'text',
            'label' => "Opening Days",
      ]);
          $this->crud->addField([  
            'name' => 'close_days',
            'type'=> 'text',
            'label' => "Close Day",
      ]);
           $this->crud->addField([  
            'name' => 'whatsapp',
            'type'=> 'url',
            'label' => "Whatsapp",
      ]);

        $this->crud->addField([  
            'name' => 'facebook',
            'type'=> 'url',
            'label' => "Facebook",
      ]);
        $this->crud->addField([  
            'name' => 'instagram',
            'type'=> 'url',
            'label' => "Instagram",
      ]);
        $this->crud->addField([  
            'name' => 'linkedin',
            'type'=> 'url',
            'label' => "Linkedin",
      ]);
        $this->crud->addField([  
            'name' => 'twitter',
            'type'=> 'url',
            'label' => "Twitter",
      ]);
        $this->crud->addField([  
            'name' => 'copyright',
            'type'=> 'text',
            'label' => "Copyright",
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
}
