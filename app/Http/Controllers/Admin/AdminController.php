<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

use Backpack\CRUD\app\Library\CrudPanel\CrudPanelFacade as CRUD;
use Illuminate\Http\Request;
use Backpack\CRUD\app\Library\Widget;
use App\Models\User;
use App\Models\Vehicle;
use App\Models\Enquiry;

class AdminController extends Controller
{
    public function dashboard()
    {
        $user = User::where('is_user',0)->count();
        $vehicles = Vehicle::count();
        $booked = Vehicle::where('status',2)->count();
        $enquiry = Enquiry::count();
        // $order = Order::count();
        // $product = Product::count();
        // $store = Store::count();
        Widget::add()->to('before_content')
            ->type('div')
            ->class('row col-md-12 ml-1')
            ->content([
                [
                    'type'       => 'card',
                    'viewNamespace' => 'package::widgets',
                    'wrapper' => ['class' => 'col-sm-6 col-md-3'], // optional
                    'class'   => 'card bg-info text-white', // optional
                    'content'    => [
                        'header' => '<center><i class="la la-users la-3x"></i></center>   <h4 class="text-center">Total users</h4>', // optional
                        'body'   => '<a href="'.backpack_url("user").'" class="text-white" style="text-decoration:none"><div class="h1 mb-3 text-center">'.$user.'</div></a>',
                    ]
                ],
                [
                    'type'       => 'card',
                    'viewNamespace' => 'package::widgets',
                    'wrapper' => ['class' => 'col-sm-6 col-md-3'], // optional
                    'class'   => 'card bg-secondary text-white', // optional
                    'content'    => [
                        'header' => '<center><i class="la la-car la-3x"></i></center>   <h4 class="text-center">Total Vehicles</h4>', // optional
                        'body'   => '<a href="'.backpack_url("vehicle").'" class="text-white" style="text-decoration:none"><div class="h1 mb-3 text-center">'.$vehicles.'</div></a>',
                    ]
                ],
                [
                    'type'       => 'card',
                    'viewNamespace' => 'package::widgets',
                    'wrapper' => ['class' => 'col-sm-6 col-md-3'], // optional
                    'class'   => 'card bg-danger text-white', // optional
                    'content'    => [
                        'header' => '<center><i class="la la-car la-3x"></i></center>  <h4 class="text-center">Total Booked Vehicles</h4>', // optional
                        'body'   => '<a href="'.backpack_url("vehicle").'" class="text-white" style="text-decoration:none"><div class="h1 mb-3 text-center">'.$booked.'</div></a>',
                    ]
                ],
                [
                    'type'       => 'card',
                    'viewNamespace' => 'package::widgets',
                    'wrapper' => ['class' => 'col-sm-6 col-md-3'], // optional
                    'class'   => 'card bg-success text-white', // optional
                    'content'    => [
                        'header' => '<center><i class="la la-question-circle la-3x "></i></center>  <h4 class="text-center">Total Enquiries</h4>', // optional
                        'body'   => '<a href="'.backpack_url("enquiry").'" class="text-white" style="text-decoration:none"><div class="h1 mb-3  text-center">'.$enquiry.'</div></a>',
                    ]
                ],
                // [
                //     'type'       => 'card',
                //     'viewNamespace' => 'package::widgets',
                //     'wrapper' => ['class' => 'col-sm-6 col-md-3'], // optional
                //     'class'   => 'card bg-danger text-white', // optional
                //     'content'    => [
                //         'header' => '<i class="la la-box"></i>  Total Order', // optional
                //         'body'   => '<a href="'.backpack_url("order").'" class="text-white" style="text-decoration:none"><div class="h1 mb-3 ">'.$order.'</div></a>',
                //     ]
                // ],
                // [
                //     'type'       => 'card',
                //     'viewNamespace' => 'package::widgets',
                //     'wrapper' => ['class' => 'col-sm-6 col-md-3'], // optional
                //     'class'   => 'card bg-primary text-white', // optional
                //     'content'    => [
                //         'header' => '<i class="la la-product-hunt"></i>  Total Product', // optional
                //         'body'   => '<a href="'.backpack_url("product").'" class="text-white" style="text-decoration:none"><div class="h1 mb-3 ">'.$product.'</div></a>',
                //     ]
                // ],
                // [
                //     'type'       => 'card',
                //     'viewNamespace' => 'package::widgets',
                //     'wrapper' => ['class' => 'col-sm-6 col-md-3'], // optional
                //     'class'   => 'card bg-warning text-white', // optional
                //     'content'    => [
                //         'header' => '<i class="la la-store"></i>  Total Store', // optional
                //         'body'   => '<a href="'.backpack_url("store").'" class="text-white" style="text-decoration:none"><div class="h1 mb-3 ">'.$store.'</div></a>',
                //     ]
                // ],

            ]);

         return view('home');
    }
}
?>