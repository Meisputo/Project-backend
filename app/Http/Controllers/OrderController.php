<?php

namespace App\Http\Controllers;
use App\Models\order;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Mail\CostumerConfirmationMail;

class OrderController extends Controller
{
    public function addOrder (Request $req) {

        $req->validate([
            'name' => 'required',
            'address' => 'required',
            'brand' => 'required',
            'model' => 'required',
        ]);

        $order = new Order();

            $order->user_id = $req->user()->id;
            $order->name = $req->name;
            $order->address = $req->address;
            $order->brand = $req->brand;
            $order->model = $req->model;

            $order->save();

        return response()->json(['message' => 'Done adding order'], 201);
        
    }

    public function displayOrder( Request $req) {
        
        $order = Order::where('user_id', $req->user()->id)->get();

        return response()->json($order);
    }
}
