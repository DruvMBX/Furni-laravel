@extends('layouts.app')


@section('content')


<div class="bg-white"

x-data="{

    cart: {{ json_encode($cart) }},


    cleanPrice(price){

        return Number(String(price).replace('$',''));

    },


    subtotal(){


        let total = 0;


        Object.values(this.cart).forEach(product => {


            total += this.cleanPrice(product.price) * Number(product.quantity);


        });


        return total;


    },


    money(value){


        return '$' + Number(value).toFixed(2);


    }


}">





<!-- ================= BREADCRUMB ================= -->

<div class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 py-6 text-sm text-[#6C7275]">

    Home / Cart

</div>





<!-- ================= TITLE ================= -->

<div class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 pb-8 sm:pb-10 text-center">


    <h1 class="text-[28px] sm:text-[34px] lg:text-[40px] font-medium text-[#31393B]">

        Shopping Cart

    </h1>


</div>





<!-- ================= PROGRESS ================= -->

<div class="max-w-[832px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 pb-10 sm:pb-16">


    <div class="flex items-center justify-between">



        <div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 text-center sm:text-left">

            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#31393B] text-white flex items-center justify-center text-sm sm:text-base shrink-0">

                1

            </div>

            <span class="font-medium text-[#31393B] text-[11px] sm:text-[16px] leading-tight">

                Shopping Cart

            </span>

        </div>





        <div class="flex-1 h-px bg-[#E8ECEF] mx-2 sm:mx-5"></div>





        <div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 text-center sm:text-left">

            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-[#E8ECEF] text-[#6C7275] flex items-center justify-center text-sm sm:text-base shrink-0">

                2

            </div>

            <span class="text-[#6C7275] text-[11px] sm:text-[16px] leading-tight">

                Checkout Details

            </span>

        </div>





        <div class="flex-1 h-px bg-[#E8ECEF] mx-2 sm:mx-5"></div>





        <div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 text-center sm:text-left">

            <div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full border border-[#E8ECEF] text-[#6C7275] flex items-center justify-center text-sm sm:text-base shrink-0">

                3

            </div>

            <span class="text-[#6C7275] text-[11px] sm:text-[16px] leading-tight">

                Order Complete

            </span>

        </div>



    </div>


</div>








<section class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 flex flex-col lg:flex-row gap-8 lg:gap-12 pb-16 sm:pb-20">
    @if(count($cart) == 0)

    <div class="w-full text-center py-16 sm:py-20">


    <h2 class="text-[24px] sm:text-[32px] font-medium text-[#31393B]">

    Your cart is empty

    </h2>


    <a

    href="/shop"

    class="inline-block mt-8 bg-[#31393B] text-white px-10 py-4 rounded-full"

    >

    Continue Shopping

    </a>


    </div>


    @else





<!-- ================= CART ITEMS ================= -->


<div class="flex-1 min-w-0">



<div class="hidden md:grid grid-cols-4 border-b border-[#E8ECEF] pb-5 text-sm uppercase text-[#6C7275]">


<span>

Product

</span>


<span>

Price

</span>


<span>

Quantity

</span>


<span>

Subtotal

</span>


</div>







@foreach($cart as $id => $product)



<div class="flex flex-col md:grid md:grid-cols-4 md:items-center gap-4 md:gap-0 border-b border-[#E8ECEF] py-6 sm:py-8">





<!-- PRODUCT -->


<div class="flex items-center gap-4 sm:gap-5">


<div class="w-[64px] h-[76px] sm:w-[80px] sm:h-[96px] shrink-0 bg-[#F3F5F7] rounded-lg flex items-center justify-center">


<img

src="{{ asset('images/'.$product['image']) }}"

class="max-w-[56px] max-h-[60px] sm:max-w-[70px] sm:max-h-[75px] object-contain"

>


</div>






<div class="min-w-0">


<h3 class="font-medium text-[#31393B] truncate">

{{ $product['name'] }}

</h3>




<p class="text-sm text-[#6C7275] mt-2">

Color: {{ $product['color'] ?? 'Black' }}

</p>





<a

href="/remove-cart/{{ $id }}"

class="text-sm text-[#6C7275] mt-3 flex gap-2 items-center"

>

✕

Remove

</a>




</div>


</div>








<!-- PRICE + QUANTITY + SUBTOTAL (mobile row) -->


<div class="flex md:contents items-center justify-between md:justify-start pl-[80px] sm:pl-[100px] md:pl-0">



<!-- PRICE -->


<div class="font-medium text-[#31393B] md:order-none">

<span class="md:hidden text-[#6C7275] font-normal text-sm mr-2">Price:</span>

${{ number_format((float)str_replace('$','',$product['price']),2) }}


</div>


</div>



<div class="flex md:contents items-center justify-between md:justify-start pl-[80px] sm:pl-[100px] md:pl-0">



<!-- QUANTITY -->


<div>

<span class="md:hidden text-[#6C7275] text-sm mr-3">Qty:</span>


<div class="inline-flex items-center justify-between w-[100px] sm:w-[110px] h-[36px] sm:h-[40px] border border-[#31393B] rounded-md">


<a

href="/cart/decrease/{{ $id }}"

class="w-10 text-center text-xl"

>

−

</a>





<span>

{{ $product['quantity'] }}

</span>





<a

href="/cart/increase/{{ $id }}"

class="w-10 text-center text-xl"

>

+

</a>



</div>


</div>


</div>



<div class="flex md:contents items-center justify-between md:justify-start pl-[80px] sm:pl-[100px] md:pl-0">


<!-- SUBTOTAL -->


<div class="font-medium text-[#31393B]">

<span class="md:hidden text-[#6C7275] font-normal text-sm mr-2">Subtotal:</span>

${{ number_format((float)str_replace('$','',$product['price']) * $product['quantity'],2) }}


</div>


</div>





</div>



@endforeach







<!-- ================= COUPON ================= -->


<div class="mt-10">


<h3 class="text-xl font-medium text-[#31393B] mb-4">

Have a coupon?

</h3>


<p class="text-sm text-[#6C7275] mb-5">

Add your code for an instant discount

</p>




<div class="flex flex-col sm:flex-row border border-[#31393B] rounded-lg overflow-hidden w-full">


<input

type="text"

placeholder="Coupon Code"

class="flex-1 px-5 py-4 outline-none min-w-0"

>



<button

class="px-8 py-3 sm:py-0 font-medium text-[#31393B] border-t sm:border-t-0 border-[#31393B]"

>

Apply

</button>


</div>


</div>





</div>







<!-- ================= CALCULATE TOTAL ================= -->


@php

$total = 0;

foreach($cart as $product){

    $price = (float) str_replace('$','',$product['price']);

    $total += $price * $product['quantity'];

}

@endphp







<!-- ================= CART SUMMARY ================= -->


<aside class="w-full lg:w-[360px] shrink-0 bg-[#F3F5F7] rounded-xl p-6 sm:p-8 h-fit">


<h2 class="text-[20px] sm:text-[24px] font-medium text-[#31393B] mb-6 sm:mb-8">

Cart Summary

</h2>






<!-- SHIPPING -->


<div class="space-y-4">



<label class="flex justify-between items-center border border-[#31393B] rounded-lg p-4">


<div class="flex gap-3 items-center">


<input type="radio" checked>


<span>

Free Shipping

</span>


</div>


<span>

FREE

</span>


</label>







<label class="flex justify-between items-center border border-[#E8ECEF] rounded-lg p-4">


<div class="flex gap-3 items-center">


<input type="radio">


<span>

Express Shipping

</span>


</div>


<span>

$15

</span>


</label>







<label class="flex items-center gap-3 border border-[#E8ECEF] rounded-lg p-4">


<input type="radio">


<span>

Pick Up

</span>


</label>



</div>








<!-- SUBTOTAL -->


<div class="flex justify-between mt-8">


<span class="text-[#6C7275]">

Subtotal

</span>



<span class="font-medium">


${{ number_format($total,2) }}


</span>


</div>








<!-- TOTAL -->


<div class="flex justify-between mt-6 text-lg font-semibold">


<span>

Total

</span>



<span>

${{ number_format($total,2) }}

</span>



</div>








<a

href="{{ route('checkout') }}"

class="block text-center bg-[#31393B] text-white rounded-full py-4 mt-8"

>

Checkout

</a>



</aside>





@endif

</section>






</div>


@endsection