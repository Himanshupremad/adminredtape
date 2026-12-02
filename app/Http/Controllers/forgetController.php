<?php

namespace App\Http\Controllers;

use App\Models\forget;
use Illuminate\Http\Request;

class forgetController extends Controller
{

    function forgetpasswords()
    {
        return view('backend.userLogin.forgetPass');
    }


    function forgetpassword(Request $request){
         $data = $request->validate([
            'email' => 'required',

        ]);

        $result = forget::create($data);
        if ( $result) {
            return to_route('userlog')->with('success', 'login is successfull');
        }else{
             return to_route('logs')->with('error', 'login is not successfull');
        }
    }
}
