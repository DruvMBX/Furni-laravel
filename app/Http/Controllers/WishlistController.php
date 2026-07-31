<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Wishlist;
use App\Models\Product;
use Illuminate\Support\Facades\Auth;


class WishlistController extends Controller
{


    /*
    |--------------------------------------------------------------------------
    | Add Product To Wishlist
    |--------------------------------------------------------------------------
    */


    public function add($id)
    {


        $product = Product::findOrFail($id);



        $exists = Wishlist::where('user_id',Auth::id())
            ->where('product_id',$id)
            ->exists();



        if(!$exists)
        {

            Wishlist::create([

                'user_id'=>Auth::id(),

                'product_id'=>$product->id,

            ]);

        }



        return back()->with(
            'success',
            'Product added to wishlist'
        );


    }






    /*
    |--------------------------------------------------------------------------
    | Remove Product From Wishlist
    |--------------------------------------------------------------------------
    */


    public function remove($id)
    {


        Wishlist::where('user_id',Auth::id())
            ->where('product_id',$id)
            ->delete();



        return back()->with(
            'success',
            'Product removed from wishlist'
        );


    }






}