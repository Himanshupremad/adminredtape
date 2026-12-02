<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class userlogoutController extends Controller
{
    //
    function logoutpage(){
        return view('backend.userLogin.userlogout');
    }
}
