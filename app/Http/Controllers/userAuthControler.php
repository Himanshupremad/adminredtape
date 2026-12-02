<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;


class userAuthControler extends Controller
{
    


function signup(Request $request) {
    // Validation zaroori hai takki galat data save na ho
    $request->validate([
        'name' => 'required|string',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6'
    ]);

    $user = User::create([
        'name' => $request->name,
        'email' => $request->email,
        'password' => Hash::make($request->password), // bcrypt ki jagah Hash::make standard hai
    ]);

    $data['token'] = $user->createToken('myApp')->plainTextToken;
    $data['name'] = $user->name;

    return response()->json(['success' => true, 'result' => $data, 'msg' => 'User registered successfully'], 201);
}

function login(Request $request) {
    $request->validate([
        'email' => 'required|email',
        'password' => 'required'
    ]);

    $user = User::where('email', $request->email)->first();

    if (!$user || !Hash::check($request->password, $user->password)) {
        return response()->json(['success' => false, 'msg' => 'Invalid email or password'], 401);
    }

    $data['token'] = $user->createToken('myApp')->plainTextToken;
    $data['name'] = $user->name;

    return response()->json(['success' => true, 'result' => $data, 'msg' => 'User logged in successfully'], 200);
}

}
