<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use App\Models\login;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class loginController extends Controller
{
    //
    function creatlohin(request $request)
    {
        return view('backend.login.creatlogin');
    }
    public function indexpage(request $request)
    {
        return view('backend.index');
    }

    public function loginpagepages(request $request)
    {
        $data = $request->validate([
            'email' => 'required',
            'password' => 'required',

        ]);

        $result = login::create($data);
        if ($result) {
            return redirect()->route('index');
        } else {
            return "login is not successfull";
        }

    }



    public function logout(Request $request)
    {
        return redirect()->route('creatlohin');
    }


}

