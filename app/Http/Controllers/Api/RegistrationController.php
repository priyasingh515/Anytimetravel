<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Log;
use App\Models\User;
// use App\Models\User;
// use App\Models\WhatsappData;


class RegistrationController extends Controller
{
    public function index($id)
    {
      $user = User::where('id',$id)->first();
      return response()->json($user);

    }

   public function registration(Request $request)
   {
      $user = new User;
      $user['name'] = $request->name;
      $user['email'] = $request->email;
      $user['password'] = $request->password;
      $user->save();
      return response()->json(['data' => $user, 'status' => true, 'message' => "User successfully registered"]);
   }


   
}
