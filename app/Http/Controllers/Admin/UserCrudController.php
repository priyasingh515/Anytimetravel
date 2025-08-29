<?php

namespace App\Http\Controllers\Admin;

use App\Http\Requests\UserRequest;
use Backpack\CRUD\app\Http\Controllers\CrudController;
use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;

/**
 * Class UserCrudController
 * @package App\Http\Controllers\Admin
 * @property-read \Backpack\CRUD\app\Library\CrudPanel\CrudPanel $crud
 */
class UserCrudController extends CrudController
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
        CRUD::setModel(\App\Models\User::class);
        CRUD::setRoute(config('backpack.base.route_prefix') . '/user');
        CRUD::setEntityNameStrings('user', 'users');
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
        //CRUD::setFromDb(); // set columns from db columns.
        CRUD::column('name');
        CRUD::column('email');
        CRUD::column('phone');
        // CRUD::column('aadhar_number');
        // CRUD::column('driving_license_number');
        CRUD::addClause('where', 'is_user', '=', 0);
        $this->crud->addColumn([
            'name' => 'is_approved',
            'label' => 'Change user profile edit status',
            'type' => 'select_from_array',
            'options' => [0 => 'Pending', 1 => 'Approved', 2 => 'Reject'],
            'wrapper' => [
                'element' => 'button', // Use button as the wrapper element
                'class' => 'btn btn-sm btn-primary',
            ],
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
        CRUD::setValidation(UserRequest::class);
        //CRUD::setFromDb(); // set fields from db columns.
        $this->crud->addField([
            'name' => 'is_approved',
            'label' => "Approve or Reject",
            'type' => 'radio',
            'options' => [0 => 'Pending', 1 => 'Approve', 2 => 'Reject'],
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
            'inline' => true,
        ]);
        CRUD::field('name');
        CRUD::addField([
            'name' => 'email',
            'type' => 'email',
            'label' => 'Email',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'new_email',
            'type' => 'email',
            'label' => 'New Email',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        CRUD::addField([
            'name' => 'phone',
            'type' => 'text',
            'label' => 'Phone Number',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'new_phone',
            'type' => 'text',
            'label' => 'New Phone Number',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        CRUD::addField([
            'name' => 'password',
            'type' => 'password',
            'label' => 'Password',
        ]);
        CRUD::addField([
            'name' => 'aadhar_number',
            'type' => 'number',
            'label' => 'Aadhar Number',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'new_aadhar_number',
            'type' => 'number',
            'label' => 'New Aadhar Number',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        $this->crud->addField([
            'label' => 'Aadhar Image Front',
            'type' => 'upload',
            'name' => 'aadhar_image_front',
            'upload' => true,
            'disk'      => 'public',
           
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],

        ]);
        $this->crud->addField([
            'label' => 'New Aadhar Image Front',
            'type' => 'upload',
            'name' => 'new_aadhar_image_front',
            'upload' => true,
            'disk'      => 'public',
           
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        $this->crud->addField([
            'label' => 'Aadhar Image Back',
            'type' => 'upload',
            'name' => 'aadhar_image_back',
            'upload' => true,
            'disk'      => 'public',
            
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        $this->crud->addField([
            'label' => 'New Aadhar Image Back',
            'type' => 'upload',
            'name' => 'new_aadhar_image_back',
            'upload' => true,
            'disk'      => 'public',
           
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        CRUD::addField([
            'name' => 'driving_license_image',
            'type' => 'upload',
            'label' => 'Driving License',
            'upload' => true,
            'disk'      => 'public',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'new_driving_license_image',
            'type' => 'upload',
            'label' => 'New Driving License',
            'upload' => true,
            'disk'      => 'public',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        CRUD::addField([
            'name' => 'profile_image',
            'type' => 'upload',
            'label' => 'Profile Image',
            'upload' => true,
            'disk'      => 'public',
            
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'new_profile_image',
            'type' => 'upload',
            'label' => 'New Profile Image',
            'upload' => true,
            'disk'      => 'public',
            
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        CRUD::addField([
            'name' => 'occ_image',
            'type' => 'upload',
            'label' => 'Occupation Document',
            'upload' => true,
            'disk'      => 'public',
            
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'new_occ_image',
            'type' => 'upload',
            'label' => 'New Occupation Document',
            'upload' => true,
            'disk'      => 'public',
            
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        CRUD::addField([
            'name' => 'driving_license_number',
            'label' => 'Driving License Number',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'new_driving_license_number',
            'label' => 'New Driving License Number',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
        ]);
        CRUD::addField([
            'name' => 'occupation',
            'label' => 'Occupation',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]

        ]);
        CRUD::addField([
            'name' => 'new_occupation',
            'label' => 'New Occupation',
            'type' => 'text',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]

        ]);
        CRUD::addField([
            'name' => 'emergency_contact',
            'type' => 'number',
            'label' => 'Emergency Contact Number',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ],
        ]);
        CRUD::addField([
            'name' => 'new_emergency_contact',
            'type' => 'number',
            'label' => 'New Emergency Contact Number',
            'wrapper' => [
                'class' => 'form-group col-md-6 mt-2'
            ]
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
        CRUD::column('occupation');
        CRUD::column('occupation_id');

        $this->crud->addColumn([
            'name' => 'profile_image',
            'label' => 'Profile Image',
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);
        $this->crud->addColumn([
            'name' => 'aadhar_image_front',
            'label' => 'Aadhar Image Front',
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);
        $this->crud->addColumn([
            'name' => 'aadhar_image_back',
            'label' => 'Aadhar Image Back',
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);
        $this->crud->addColumn([
            'name' => 'driving_license_image',
            'label' => 'Driving License Image',
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);
        $this->crud->addColumn([
            'name' => 'occ_image',
            'label' => 'Occupation Document',
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);
        $this->crud->addColumn([
            'name' => 'new_occ_image',
            'label' => 'New Occupation Document',
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);

        CRUD::column('new_email');
        CRUD::column('new_phone');
        CRUD::column('new_aadhar_number');
        CRUD::column('new_driving_license_number');
        CRUD::column('new_occupation');
        CRUD::column('new_occupation_id');
        $this->crud->addColumn([
            'name' => 'new_aadhar_image_front', // The db column name
            'label' => "New Aadhar Image Front", // Table column heading
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
          ]);
        $this->crud->addColumn([
            'name' => 'new_aadhar_image_back', // The db column name
            'label' => "New Aadhar Image Back", // Table column heading
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
          ]);
          $this->crud->addColumn([
            'name' => 'new_profile_image',
            'label' => 'New Profile Image',
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);
        $this->crud->addColumn([
            'name' => 'new_driving_license_image',
            'label' => 'New Driving License Image',
            'type' => 'image',
            'prefix' => '/storage/',
            //'disk' => 'public', 
            'height' => '50px',
            'width' => '50px',
        ]);


        $this->crud->column('emergency_contact');
        CRUD::column('created_at');
        CRUD::column('updated_at');
        CRUD::column('deleted_at');
    }

}

