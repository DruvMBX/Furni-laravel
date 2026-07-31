<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\ContactMessage;
use App\Models\Subscriber;
use App\Models\Blog;

class DashboardController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | Dashboard
    |--------------------------------------------------------------------------
    */

    public function index()
{

    $totalProducts = Product::count();

    $totalOrders = Order::count();

    $totalUsers = User::count();

    $pendingOrders = Order::where('status','Pending')->count();

    $totalRevenue = Order::sum('total');


    // Blogs
    $totalBlogs = Blog::count();

    $blogs = Blog::latest()
        ->take(5)
        ->get();


    // Recent Orders
    $recentOrders = Order::latest()
        ->take(5)
        ->get();


    // Recent Products
    $latestProducts = Product::latest()
    ->take(5)
    ->get();



    $totalMessages = \App\Models\ContactMessage::count();

    $totalSubscribers = \App\Models\Subscriber::count();



    return view('admin.dashboard', compact(

        'totalProducts',

        'totalOrders',

        'totalUsers',

        'pendingOrders',

        'totalRevenue',

        'totalBlogs',

        'blogs',

        'recentOrders',

        'latestProducts',

        'totalMessages',

        'totalSubscribers'

        ));

    }

}