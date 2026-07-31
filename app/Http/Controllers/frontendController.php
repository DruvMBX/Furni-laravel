<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\Blog;

class FrontendController extends Controller
{


    public function index()
    {

        $products = Product::latest()->get();


        return view('pages.home', compact('products'));

    }





    public function shop(Request $request)
    {


        $products = Product::query();



        // ================= CATEGORY FILTER =================

        if($request->category){

            $products->where('category', $request->category);

        }





        // ================= COLOR FILTER =================

        if($request->color){

            $products->where('color', $request->color);

        }





        // ================= PRICE FILTER =================

        if($request->price){

            $products->where('price', '<=', $request->price);

        }





        // ================= SORT =================

        if($request->sort == 'low'){


            $products->orderBy('price','asc');


        }



        if($request->sort == 'high'){


            $products->orderBy('price','desc');


        }





        $products = $products->get();





        return view('pages.shop', compact('products'));

    }





    public function show($id)
    {

        $product = Product::findOrFail($id);


        return view('pages.product-details', compact('product'));

    }

    public function blog(Request $request)
    {

        $blogs = Blog::latest();



        if($request->category){


            $blogs->where('category', $request->category);


        }



        $blogs = $blogs->get();



        return view('pages.blog', compact('blogs'));

    }

    public function blogDetails($id)
    {
        $blog = Blog::findOrFail($id);

        return view('pages.blog-details', compact('blog'));
    }

    


}