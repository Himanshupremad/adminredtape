<?php

namespace App\Http\Controllers\frontend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class accountController extends Controller
{
    //
    function accountpage(){
        return redirect('Account');
    }
}
