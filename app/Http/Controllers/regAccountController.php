<?php

namespace App\Http\Controllers;

use App\Models\register;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class regAccountController extends Controller
{
    //
    function createreg()
    {
        return view('backend.userLogin.createpage');
    }

    function regaccount(Request $request)
    {
        $data = $request->validate([
            'name' => 'required',
            'email' => 'required',
            'password' => 'required',
        ]);
        $data['password'] = Hash::make($request->password);
        $result = register::create($data);
        if ($result) {
            return to_route('userlog')->with('success', 'register is successfull');
        } else {
            return to_route('regpage')->with('error', 'register is not successfull');
        }
    }
}
