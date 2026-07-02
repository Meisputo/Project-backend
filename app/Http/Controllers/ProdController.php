<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\product;

class ProdController extends Controller
{
    public function addPic (Request $req): string 
    {                  
                        // front file name field
        $path = $req->file('image')->store('images');

        return $path;
    }

    public function addProd (Request $req){

        
    }
}
