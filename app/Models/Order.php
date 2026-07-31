<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;


class Order extends Model
{


    protected $fillable = [

    'user_id',

    'first_name',
    'last_name',

    'email',
    'phone',

    'address',
    'city',
    'postal_code',
    'country',

    'total',
    'status',

    ];




    /*
    |--------------------------------------------------------------------------
    | Order belongs to User
    |--------------------------------------------------------------------------
    */


    public function user()
    {

        return $this->belongsTo(User::class);

    }





    /*
    |--------------------------------------------------------------------------
    | Order has many items
    |--------------------------------------------------------------------------
    */


    public function items()
    {

        return $this->hasMany(OrderItem::class);

    }



}