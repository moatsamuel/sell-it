<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Seller_Profile extends Model
{
    //

    protected $fillable = [
        "phone",
        "address"
    ];

    // how a seller profile relates with  a user: this will help me if i have a seller profile data  to know details of the user that has that profile
    public function user(){
        return $this->belongsTo(User::class);
    }



}


