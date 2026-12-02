<?php

namespace App\Http\Controllers;

use App\Models\trending;
use Illuminate\Http\Request;
use App\Facades\cart;

class wishlistController extends Controller
{
    //
    function add_to_wishlist(Request $request)
    {
        $request->validate([
            'image' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'image1' => 'required|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'description' => 'required',
            'color' => 'required',
            'vendor' => 'required',
            'sku' => 'required',
            'discount' => 'required',
            'price' => 'required',
        ]);
        // cart::instance('wishlist')->add($request->image, $request->image1,    $request->description,  $request->color,  $request->vendor,  $request->sku,  $request->discount,  $request->price)->associate('App\Models\trending');
        // return back()->with("success", "product added wishlist to successfull");
    }
}
