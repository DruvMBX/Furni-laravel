<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Wishlist;


class AccountController extends Controller
{


    public function index()
    {


        $orders = Auth::user()
            ->orders()
            ->latest()
            ->get();



        $wishlist = Wishlist::where('user_id',Auth::id())
            ->with('product')
            ->get();



        return view('pages.account',compact(
            'orders',
            'wishlist'
        ));


    }





    public function orders()
    {

        $orders = Auth::user()
            ->orders()
            ->latest()
            ->get();


        return view('pages.account-orders',compact('orders'));

    }



}