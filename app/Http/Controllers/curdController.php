<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class curdController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
        $register = User::all();
        return ['result'=>$register ];
    }

    public function create()
    {
        //
        return ['result'=>"new curd create"];
    }

    
    public function store(Request $request)
    {
        //
        return ['result'=>"new curd added"];
    }

    
    public function show(string $id)
    {
        //
    }

    
    public function edit(string $id)
    {
        //
    }

   
    public function update(Request $request, string $id)
    {
        //
         return ['result'=>" curd updated"];
    }

    public function destroy(string $id)
    {
        //
    }
}
