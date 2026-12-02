<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class registerController extends Controller
{
    //
    function listpage()
    {
        return User::all();
    }

    function regpage()
    {
        return view('frontend.register');
    }

    function register(Request $request)
    {

        $data = $request->validate([
            'name' => 'required',
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $data['password'] = Hash::make($request->password);

        $register = User::create($data);

        if ($register) {
            return to_route('login')->with('success', 'Registration successful! Please login.');
        } else {
            return "Registration is not successful";
        }
    }

    function updateregister(Request $request)
    {
        // return "update register";
        $register = User::find($request->id);
        $register->name = $request->name;
        $register->email =  $request->email;
        $register->password = $request->password;
        if ($register->save()) {
            return ('updated successful! Please login.');
        } else {
            return "updated is not successful";
        }
    }

    function deleteRegister($id)
    {
        $register = User::destroy($id);
        if ($register) {
            return ['result'=>'register record is delete'];
        } else {
            return ['result'=>'register record is not delete'];
        }
    }

    function searchRegister($name){
    $register = User::where('name', 'like', "%$name%")->get();
    if ( $register) {
       return ["result"=>$register];
    }else{
        return ["result"=>"no record found"];
    }
    }
}
