<?php

namespace App\Http\Controllers;

use App\Models\userLogin;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;


class UserLoginController extends Controller
{
    function userlog()
    {
        return view('backend.userLogin.userLogin');
    }

   function userlogin(Request $request){
          $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);
          $data = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::attempt($data)) {

            $request->session()->regenerate();

            return to_route('admin')->with("success", "login is successfull and right login");
        } else {

            return to_route('userlog')->with("error", "login email ya password galat hai");
        }
    }


    // public function logoutuser(Request $request)
    // {
    //     $request->session()->invalidate();
    //     Auth::logout();
    //     return to_route('logs')->with('success', 'logged out successfull');
    // }
}
