<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Product extends Model
{

    protected $fillable = [

        'name',
        'category',
        'color',
        'image',
        'images',
        'price',
        'old_price',
        'rating',
        'reviews',
        'description',

    ];



    protected $casts = [

        'images' => 'array',

    ];





    /*
    |--------------------------------------------------------------------------
    | Product Wishlist
    |--------------------------------------------------------------------------
    */

    public function wishlist()
    {

        return $this->hasMany(Wishlist::class);

    }



}