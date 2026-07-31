<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use Illuminate\Http\Request;


class ProductController extends Controller
{


    /*
    |--------------------------------------------------------------------------
    | Product List
    |--------------------------------------------------------------------------
    */


    public function index()
    {

        $products = Product::latest()->get();

        return view('admin.products.index', compact('products'));

    }





    /*
    |--------------------------------------------------------------------------
    | Create Product Page
    |--------------------------------------------------------------------------
    */


    public function create()
    {

        return view('admin.products.create');

    }





    /*
    |--------------------------------------------------------------------------
    | Store Product
    |--------------------------------------------------------------------------
    */


    public function store(Request $request)
    {


        $request->validate([


            'name' => 'required|string|max:255',

            'category' => 'required|string',

            'color' => 'required|string',

            'price' => 'required|numeric',

            'old_price' => 'nullable|numeric',

            'description' => 'required|string',

            'image' => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',

            'images.*' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',


        ]);





        /*
        |--------------------------------------------------------------------------
        | Main Image
        |--------------------------------------------------------------------------
        */


        $imageName = time().'.'.$request->image->extension();


        $request->image->move(

            public_path('images'),

            $imageName

        );






        /*
        |--------------------------------------------------------------------------
        | Gallery Images
        |--------------------------------------------------------------------------
        */


        $galleryImages = [];



        if($request->hasFile('images')){


            foreach($request->file('images') as $image){


                $name = time().'_'.$image->getClientOriginalName();


                $image->move(

                    public_path('images'),

                    $name

                );


                $galleryImages[] = $name;


            }


        }







        /*
        |--------------------------------------------------------------------------
        | Save Product
        |--------------------------------------------------------------------------
        */


        Product::create([


            'name' => $request->name,

            'category' => $request->category,

            'color' => $request->color,

            'price' => $request->price,

            'old_price' => $request->old_price,

            'description' => $request->description,

            'image' => $imageName,

            'images' => $galleryImages,


        ]);





        return redirect('/admin/products')

            ->with('success','Product created successfully');


    }






    /*
    |--------------------------------------------------------------------------
    | Edit Product
    |--------------------------------------------------------------------------
    */


    public function edit($id)
    {


        $product = Product::findOrFail($id);


        return view('admin.products.edit',compact('product'));


    }






    /*
    |--------------------------------------------------------------------------
    | Update Product
    |--------------------------------------------------------------------------
    */


    public function update(Request $request,$id)
    {


        $product = Product::findOrFail($id);




        $request->validate([


            'name' => 'required|string|max:255',

            'category' => 'required|string',

            'color' => 'required|string',

            'price' => 'required|numeric',

            'old_price' => 'nullable|numeric',

            'description' => 'required|string',

            'image' => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',


        ]);





        $data = [


            'name' => $request->name,

            'category' => $request->category,

            'color' => $request->color,

            'price' => $request->price,

            'old_price' => $request->old_price,

            'description' => $request->description,


        ];







        if($request->hasFile('image')){


            $imageName = time().'.'.$request->image->extension();


            $request->image->move(

                public_path('images'),

                $imageName

            );


            $data['image'] = $imageName;


        }






        $product->update($data);





        return redirect('/admin/products')

            ->with('success','Product updated successfully');


    }







    /*
    |--------------------------------------------------------------------------
    | Delete Product
    |--------------------------------------------------------------------------
    */


    public function destroy($id)
    {


        $product = Product::findOrFail($id);




        if($product->image){


            $image = public_path('images/'.$product->image);


            if(file_exists($image)){


                unlink($image);


            }


        }





        if($product->images){


            foreach($product->images as $image){


                $gallery = public_path('images/'.$image);


                if(file_exists($gallery)){


                    unlink($gallery);


                }


            }


        }





        $product->delete();





        return redirect('/admin/products')

            ->with('success','Product deleted successfully');


    }



}