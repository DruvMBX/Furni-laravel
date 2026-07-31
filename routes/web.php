<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use App\Http\Controllers\FrontendController;
use App\Http\Controllers\Admin\OrderController;
use App\Http\Controllers\Admin\ProductController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Admin\ContactMessageController as AdminContactMessageController;
use App\Http\Controllers\AccountController;
use App\Http\Controllers\WishlistController;
use App\Http\Controllers\SubscriberController;
use App\Http\Controllers\Admin\SubscriberController as AdminSubscriberController;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use App\Models\User;
use App\Models\Blog;
use App\Models\Subscriber;
use App\Http\Controllers\GoogleController;
use App\Mail\OrderConfirmation;
use App\Mail\NewsletterWelcome;




/*
|--------------------------------------------------------------------------
| Product Data
|--------------------------------------------------------------------------
*/

$products = [


    1 => [

        'id' => 1,

        'name' => 'Cozy Sofa',

        'category' => 'Living Room',

        'color' => 'black',

        'image' => 'cozy sofa.jpg',

        'images' => [

            'cozy sofa.jpg',
            'loveseat sofa.jpg',
            'luxury sofa.jpg',
            'luxury sofa1.jpg'

        ],

        'price' => '$499',

        'old_price' => '$599',

        'rating' => '4.8',

        'reviews' => '124',

        'description' => 'A comfortable modern sofa designed to bring style and relaxation to your living room.'

    ],


    2 => [

        'id' => 2,

        'name' => 'Table Lamp',

        'category' => 'Lighting',

        'color' => 'white',

        'image' => 'table lamp.jpg',

        'images' => [

            'table lamp.jpg',
            'table lamp (2).jpg',
            'table lamp (3).jpg'

        ],

        'price' => '$89',

        'old_price' => '$120',

        'rating' => '4.7',

        'reviews' => '56',

        'description' => 'Elegant table lamp with a modern design suitable for bedroom and office spaces.'

    ],


    3 => [

        'id' => 3,

        'name' => 'White Drawer Unit',

        'category' => 'Bedroom',

        'color' => 'white',

        'image' => 'white drawer unit.jpg',

        'images' => [

            'white drawer unit.jpg'

        ],

        'price' => '$299',

        'old_price' => '$399',

        'rating' => '4.6',

        'reviews' => '78',

        'description' => 'Minimal white drawer unit that provides storage while matching modern interiors.'

    ],


    4 => [

        'id' => 4,

        'name' => 'Loveseat Sofa',

        'category' => 'Living Room',

        'color' => 'grey',

        'image' => 'loveseat sofa.jpg',

        'images' => [

            'loveseat sofa.jpg',
            'loveseat sofa1.jpg',
            'loveseat sofa2.jpg'

        ],

        'price' => '$599',

        'old_price' => '$699',

        'rating' => '4.8',

        'reviews' => '98',

        'description' => 'Compact and stylish loveseat sofa perfect for modern living rooms.'

    ],


    5 => [

        'id' => 5,

        'name' => 'Luxury Sofa',

        'category' => 'Living Room',

        'color' => 'black',

        'image' => 'luxury sofa.jpg',

        'images' => [

            'luxury sofa.jpg',
            'luxury sofa1.jpg',
            'luxury sofa2.jpg'

        ],

        'price' => '$799',

        'old_price' => '$899',

        'rating' => '5.0',

        'reviews' => '45',

        'description' => 'Premium luxury sofa designed with comfort and elegance.'

    ],


    6 => [

        'id' => 6,

        'name' => 'Modern Table',

        'category' => 'Furniture',

        'color' => 'beige',

        'image' => 'TABLE.jpg',

        'images' => [

            'TABLE.jpg',
            'TABLE1.jpg',
            'TABLE2.jpg'

        ],

        'price' => '$249',

        'old_price' => '$299',

        'rating' => '4.7',

        'reviews' => '65',

        'description' => 'Modern table with a clean design suitable for contemporary interiors.'

    ],


    7 => [

        'id' => 7,

        'name' => 'Decorative Lamp',

        'category' => 'Lighting',

        'color' => 'black',

        'image' => 'LAMP.jpg',

        'images' => [

            'LAMP.jpg',
            'table lamp.jpg'

        ],

        'price' => '$120',

        'old_price' => '$160',

        'rating' => '4.6',

        'reviews' => '42',

        'description' => 'Stylish lighting solution for your home decoration.'

    ],


    8 => [

        'id' => 8,

        'name' => 'Bamboo Basket',

        'category' => 'Furniture',

        'color' => 'beige',

        'image' => 'bamboo basket.jpg',

        'images' => [

            'bamboo basket.jpg'

        ],

        'price' => '$49',

        'old_price' => '$70',

        'rating' => '4.5',

        'reviews' => '30',

        'description' => 'Natural bamboo basket for storage and decoration.'

    ],

];





/*
|--------------------------------------------------------------------------
| Home
|--------------------------------------------------------------------------
*/




Route::get('/', [FrontendController::class, 'index']);



/*
|--------------------------------------------------------------------------
| Shop
|--------------------------------------------------------------------------
*/

Route::get('/shop', [FrontendController::class, 'shop']);



/*
|--------------------------------------------------------------------------
| Product Details
|--------------------------------------------------------------------------
*/

Route::get('/product/{id}', [FrontendController::class, 'show']);






/*
|--------------------------------------------------------------------------
| Add To Cart
|--------------------------------------------------------------------------
*/

Route::post('/add-to-cart/{id}', function ($id) {

    $cart = session()->get('cart', []);

    $product = Product::findOrFail($id);

    $quantity = request('quantity', 1);

    $color = request('color', 'Black');

    if (isset($cart[$id])) {

        $cart[$id]['quantity'] += $quantity;

    } else {

        $cart[$id] = [

            'id' => $product->id,

            'name' => $product->name,

            'category' => $product->category,

            'color' => $color,

            'image' => $product->image,

            'price' => $product->price,

            'quantity' => $quantity,

        ];

    }

    session()->put('cart', $cart);

    return back()->with('success','Product added to cart');

});




/*
|--------------------------------------------------------------------------
| Cart Page
|--------------------------------------------------------------------------
*/

Route::get('/cart', function () {


    $cart = session()->get('cart', []);



    return view('pages.cart', compact('cart'));


});



/*
|--------------------------------------------------------------------------
| Checkout
|--------------------------------------------------------------------------
*/



Route::get('/checkout', function () {

    $cart = session()->get('cart', []);

    return view('pages.checkout', compact('cart'));

})->middleware('auth')->name('checkout');





/*
|--------------------------------------------------------------------------
| Increase Quantity
|--------------------------------------------------------------------------
*/

Route::get('/cart/increase/{id}', function ($id) {


    $cart = session()->get('cart', []);



    if(isset($cart[$id])){


        $cart[$id]['quantity']++;


    }



    session()->put('cart',$cart);



    return redirect('/cart');


});








/*
|--------------------------------------------------------------------------
| Decrease Quantity
|--------------------------------------------------------------------------
*/

Route::get('/cart/decrease/{id}', function ($id) {


    $cart = session()->get('cart', []);



    if(isset($cart[$id]) && $cart[$id]['quantity'] > 1){


        $cart[$id]['quantity']--;


    }



    session()->put('cart',$cart);



    return redirect('/cart');


});








/*
|--------------------------------------------------------------------------
| Remove Cart Item
|--------------------------------------------------------------------------
*/

Route::get('/remove-cart/{id}', function ($id) {


    $cart = session()->get('cart', []);



    if(isset($cart[$id])){


        unset($cart[$id]);


    }



    session()->put('cart',$cart);



    return redirect('/cart');


});



/*
|--------------------------------------------------------------------------
| Wishlist
|--------------------------------------------------------------------------
*/

Route::get('/wishlist/add/{id}', function($id){


    $wishlist = session()->get('wishlist', []);



    if(!in_array($id, $wishlist)){


        $wishlist[] = $id;


    }



    session()->put('wishlist',$wishlist);



    return response()->json([

        'message'=>'Product added to wishlist'

    ]);


});



/*
|--------------------------------------------------------------------------
| Contact page
|--------------------------------------------------------------------------
*/

Route::get('/contact', function () {

    return view('pages.contact');

});



Route::post('/contact',

[ContactMessageController::class,'store'])

->name('contact.store');

/*
|--------------------------------------------------------------------------
| Login
|--------------------------------------------------------------------------
*/

Route::get('/login', function () {

    return view('pages.login');

})->name('login');





Route::post('/login', function (Illuminate\Http\Request $request) {


    $credentials = $request->validate([

        'email' => [
            'required',
            'email'
        ],

        'password' => [
            'required'
        ],

    ]);




    if (Auth::attempt($credentials)) {


        $request->session()->regenerate();



        return redirect('/account');


    }





    return back()->withErrors([

        'email' => 'Invalid email or password.'

    ]);

});


/*
|--------------------------------------------------------------------------
| Register
|--------------------------------------------------------------------------
*/

Route::post('/register', function () {


    $data = request()->validate([

        'name'=>'required',

        'email'=>'required|email|unique:users',

        'password'=>'required|min:6',

    ]);



    $user = User::create([

        'name'=>$data['name'],

        'email'=>$data['email'],

        'password'=>Hash::make($data['password']),

    ]);



    Auth::login($user);


    return redirect('/account');


});






/*
|--------------------------------------------------------------------------
| Blog
|--------------------------------------------------------------------------
*/


Route::get('/blog', [FrontendController::class, 'blog'])
    ->name('blog');


Route::get('/blog/{id}', [FrontendController::class, 'blogDetails'])
    ->name('blog.details');

/*
|--------------------------------------------------------------------------
| My Account
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->group(function(){



    Route::get('/account',

    [AccountController::class,'index'])

    ->name('account');




    Route::get('/account/orders',

    [AccountController::class,'orders'])

    ->name('account.orders');




    Route::get('/account/orders/{id}',

    [AccountController::class,'orderDetails'])

    ->name('account.order.details');



});

/*
|--------------------------------------------------------------------------
| Logout
|--------------------------------------------------------------------------
*/


Route::post('/logout', function () {

    Auth::logout();

    request()->session()->invalidate();

    request()->session()->regenerateToken();

    return redirect('/');

})->name('logout');

/*
|--------------------------------------------------------------------------
| Update Account
|--------------------------------------------------------------------------
*/
Route::post('/account/update', function (Request $request) {

    $user = Auth::user();

    $request->validate([

        'first_name'   => 'required|max:255',

        'last_name'    => 'required|max:255',

        'display_name' => 'required|max:255',

        'email'        => 'required|email|unique:users,email,' . $user->id,

    ]);

    $user->update([

        'first_name'   => $request->first_name,

        'last_name'    => $request->last_name,

        'display_name' => $request->display_name,

        'name'         => $request->display_name,

        'email'        => $request->email,

    ]);
    

    /*
    |--------------------------------------------------------------------------
    | Change Password
    |--------------------------------------------------------------------------
    */

    if (

        $request->filled('old_password') ||

        $request->filled('new_password') ||

        $request->filled('new_password_confirmation')

    ) {

        $request->validate([

            'old_password' => 'required',

            'new_password' => 'required|min:6|confirmed',

        ]);

        if (!Hash::check($request->old_password, $user->password)) {

            return back()->withErrors([

                'old_password' => 'Current password is incorrect.',

            ]);

        }

        $user->password = Hash::make($request->new_password);

        $user->save();

    }

    return back()->with('success', 'Account updated successfully.');

})->middleware('auth')->name('account.update');


/*
|--------------------------------------------------------------------------
| Place Order
|--------------------------------------------------------------------------
*/


Route::post('/place-order', function () {


    $cart = session()->get('cart', []);



    if(count($cart) == 0){

        return redirect('/cart');

    }



    $subtotal = 0;



    foreach($cart as $product){


        $price = (float) str_replace('$','',$product['price']);


        $subtotal += $price * $product['quantity'];


    }






    $order = Order::create([


        'user_id' => Auth::id(),


        'first_name' => request('first_name'),


        'last_name' => request('last_name'),


        'email' => request('email'),


        'phone' => request('phone'),


        'address' => request('address'),


        'city' => request('city'),


        'postal_code' => request('postal_code'),


        'country' => request('country'),


        'total' => $subtotal,


        'status' => 'Pending',

    

        


    ]);






   foreach(session('cart') as $product)
    {

        $order->items()->create([

            'product_id' => $product['id'],

            'name' => $product['name'],

            'image' => $product['image'] ?? null,

            'price' => $product['price'],

            'quantity' => $product['quantity'],

        ]);

    }





   // Send order confirmation email

    Mail::to($order->email)
        ->send(new OrderConfirmation($order->load('items')));



        session()->forget('cart');


        session()->put('order_id',$order->id);


    return redirect('/order-complete');



})->middleware('auth');

/*
|--------------------------------------------------------------------------
| Order Complete
|--------------------------------------------------------------------------
*/

Route::get('/order-complete', function () {


    $order_id = session()->get('order_id');


    $order = Order::with('items')->findOrFail($order_id);


    return view('pages.order-success', compact('order'));


});
/*
|--------------------------------------------------------------------------
| Forgot Password
|--------------------------------------------------------------------------
*/

Route::get('/forgot-password', function () {

    return view('pages.forgot-password');

})->name('password.request');



Route::post('/forgot-password', function (Request $request) {


    $request->validate([

        'email' => 'required|email',

    ]);



    $status = Password::sendResetLink(

        $request->only('email')

    );



    return back()->with(

        'success',

        'Password reset link sent successfully.'

    );


})->name('password.email');

/*
|--------------------------------------------------------------------------
| Reset Password
|--------------------------------------------------------------------------
*/


Route::get('/reset-password/{token}', function ($token) {

    return view('pages.reset-password', [
        'token' => $token
    ]);

})->name('password.reset');




Route::post('/reset-password', function (Request $request) {


    $request->validate([

        'token' => 'required',

        'email' => 'required|email',

        'password' => 'required|min:6|confirmed',

    ]);



    $status = Password::reset(

        $request->only(

            'email',
            'password',
            'password_confirmation',
            'token'

        ),

        function ($user, $password) {


            $user->forceFill([

                'password' => Hash::make($password)

            ])->save();


        }

    );



    return $status === Password::PASSWORD_RESET

        ? redirect('/login')->with('success','Password reset successfully')

        : back()->withErrors(['email'=>'Invalid reset link']);



})->name('password.update');

/*
|--------------------------------------------------------------------------
| Admin Panel
|--------------------------------------------------------------------------
*/


Route::middleware(['auth','admin'])
    ->prefix('admin')
    ->group(function(){



    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */


    Route::get('/', 
    [DashboardController::class,'index'])
    ->name('admin.dashboard');





    /*
    |--------------------------------------------------------------------------
    | Orders
    |--------------------------------------------------------------------------
    */


    Route::get('/orders',
    [OrderController::class,'index'])
    ->name('admin.orders');



    Route::get('/orders/{id}',
    [OrderController::class,'show'])
    ->name('admin.orders.show');



    Route::post('/orders/{id}/status',
    [OrderController::class,'updateStatus'])
    ->name('admin.orders.status');

    Route::delete('/orders/{id}',
    [OrderController::class,'destroy'])
    ->name('admin.orders.destroy');







    /*
    |--------------------------------------------------------------------------
    | Products
    |--------------------------------------------------------------------------
    */


    Route::get('/products',
    [ProductController::class,'index'])
    ->name('admin.products');



    Route::get('/products/create',
    [ProductController::class,'create'])
    ->name('admin.products.create');



    Route::post('/products',
    [ProductController::class,'store'])
    ->name('admin.products.store');



    Route::get('/products/{id}/edit',
    [ProductController::class,'edit'])
    ->name('admin.products.edit');



    Route::put('/products/{id}',
    [ProductController::class,'update'])
    ->name('admin.products.update');



    Route::delete('/products/{id}',
    [ProductController::class,'destroy'])
    ->name('admin.products.destroy');







    /*
    |--------------------------------------------------------------------------
    | Users
    |--------------------------------------------------------------------------
    */


    Route::get('/users',
    [UserController::class,'index'])
    ->name('admin.users');



    Route::delete('/users/{id}',
    [UserController::class,'destroy'])
    ->name('admin.users.delete');


      /*
    |--------------------------------------------------------------------------
    | Newsletter Subscribers
    |--------------------------------------------------------------------------
    */

    Route::get('/newsletter',
    [AdminSubscriberController::class,'index'])
    ->name('admin.newsletter.index');


    Route::delete('/newsletter/{id}',
    [AdminSubscriberController::class,'destroy'])
    ->name('admin.newsletter.destroy');

    /*
    |--------------------------------------------------------------------------
    | Blogs
    |--------------------------------------------------------------------------
    */


    Route::get('/blogs',
    [\App\Http\Controllers\Admin\BlogController::class,'index'])
    ->name('admin.blogs');

    Route::get('/blogs/create',
    [\App\Http\Controllers\Admin\BlogController::class,'create'])
    ->name('admin.blogs.create');


    Route::post('/blogs',
    [\App\Http\Controllers\Admin\BlogController::class,'store'])
    ->name('admin.blogs.store');


    Route::get('/blogs/{id}/edit',
    [\App\Http\Controllers\Admin\BlogController::class,'edit'])
    ->name('admin.blogs.edit');


    Route::put('/blogs/{id}',
    [\App\Http\Controllers\Admin\BlogController::class,'update'])
    ->name('admin.blogs.update');


    Route::delete('/blogs/{id}',
    [\App\Http\Controllers\Admin\BlogController::class,'destroy'])
    ->name('admin.blogs.destroy');



 });

  


/*
|--------------------------------------------------------------------------
| Wishlist
|--------------------------------------------------------------------------
*/


Route::middleware('auth')->group(function(){


    Route::get('/wishlist/add/{id}',
    [WishlistController::class,'add'])
    ->name('wishlist.add');



    Route::get('/wishlist/remove/{id}',
    [WishlistController::class,'remove'])
    ->name('wishlist.remove');


});

/*
|--------------------------------------------------------------------------
| Admin Contact Messages
|--------------------------------------------------------------------------
*/


Route::get('/admin/messages',
[AdminContactMessageController::class,'index'])
->name('admin.messages');


Route::get('/admin/messages/{id}',
[AdminContactMessageController::class,'show'])
->name('admin.messages.show');


Route::delete('/admin/messages/{id}',
[AdminContactMessageController::class,'destroy'])
->name('admin.messages.delete');

/*
|--------------------------------------------------------------------------
| Newsletter Subscribe
|--------------------------------------------------------------------------
*/

Route::post('/subscribe',
    [SubscriberController::class,'store']
)->name('subscribe');

/*
|--------------------------------------------------------------------------
| Google sign
|--------------------------------------------------------------------------
*/


Route::get('/auth/google',
    [GoogleController::class,'redirect']
)->name('google.login');


Route::get('/auth/google/callback',
    [GoogleController::class,'callback']
)->name('google.callback');
