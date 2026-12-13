<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class SellerProfileController extends Controller
{
    // a method that creates a user profile or update it
    public function createOrUpdateSellerProfile(Request $request)
    {
        $data = $request->validate([
            "phone" => "required|min:11|max:11",
            "address" => "required|max:50"
        ]);

        $request->user()->seller_profile()->updateOrCreate([], $data);

        return redirect()->back()->with("success", "Seller Profile Updated");
    }
}
