@extends('layouts.app')


@section('content')


<div class="bg-white">


@php

$subtotal = 0;

foreach($cart as $product){

    $price = (float) str_replace('$','',$product['price']);

    $subtotal += $price * $product['quantity'];

}

@endphp





<!-- BREADCRUMB -->

<div class="max-w-[1120px] mx-auto py-6 text-sm text-[#6C7275]">

Home / Checkout

</div>





<!-- TITLE -->

<div class="max-w-[1120px] mx-auto pb-10">

<h1 class="text-[40px] font-medium text-[#141718]">

Checkout

</h1>

</div>







<form action="/place-order" method="POST">

@csrf



<div class="max-w-[1120px] mx-auto flex flex-col lg:flex-row items-start gap-[32px] pb-[100px]">





<!-- ================= LEFT COLUMN ================= -->


<div class="w-full lg:w-[643px] flex flex-col gap-[24px]">





<!-- CONTACT INFORMATION -->


<div class="border border-[#E8ECEF] rounded-[6px] p-8">


<h2 class="text-[20px] font-medium mb-6">

Contact Information

</h2>




<div class="grid grid-cols-1 md:grid-cols-2 gap-6">





<div>

<label class="text-xs uppercase text-[#6C7275]">

First Name

</label>


<input

name="first_name"

value="{{ old('first_name', auth()->check() ? (auth()->user()->first_name ?: explode(' ', auth()->user()->name)[0]) : '') }}"

placeholder="First name"

required

class="mt-2 w-full h-[40px] border border-[#6C7275] rounded-md px-4"

>


</div>






<div>

<label class="text-xs uppercase text-[#6C7275]">

Last Name

</label>


<input

name="last_name"

value="{{ old('last_name', auth()->check() ? (auth()->user()->last_name ?? (isset(explode(' ', auth()->user()->name)[1]) ? explode(' ', auth()->user()->name)[1] : '')) : '') }}"

placeholder="Last name"

required

class="mt-2 w-full h-[40px] border border-[#6C7275] rounded-md px-4"

>

</div>







<div>

<label class="text-xs uppercase text-[#6C7275]">

Email Address

</label>


<input

name="email"

type="email"

value="{{ old('email', auth()->user()->email ?? '') }}"

placeholder="Your email"

required

class="mt-2 w-full h-[40px] border border-[#6C7275] rounded-md px-4"

>


</div>







<div>

<label class="text-xs uppercase text-[#6C7275]">

Phone Number

</label>


<input

name="phone"

value="{{ old('phone') }}"

placeholder="Phone number"

required

class="mt-2 w-full h-[40px] border border-[#6C7275] rounded-md px-4"

>


</div>





</div>


</div>









<!-- SHIPPING ADDRESS -->


<div class="border border-[#E8ECEF] rounded-[6px] p-8">


<h2 class="text-[20px] font-medium mb-6">

Shipping Address

</h2>





<input

name="address"

value="{{ old('address') }}"

placeholder="Street address"

class="w-full h-[48px] border border-[#6C7275] rounded-md px-4 mb-6"

>






<div class="grid grid-cols-1 md:grid-cols-2 gap-6">



<input

name="city"

value="{{ old('city') }}"

placeholder="City"

class="h-[48px] border border-[#6C7275] rounded-md px-4"

>




<input

name="postal_code"

value="{{ old('postal_code') }}"

placeholder="Postal Code"

class="h-[48px] border border-[#6C7275] rounded-md px-4"

>



</div>






<input

name="country"

value="{{ old('country') }}"

placeholder="Country"

class="mt-6 w-full h-[48px] border border-[#6C7275] rounded-md px-4"

>



</div>









<!-- PAYMENT METHOD -->


<div class="border border-[#6C7275] rounded-[4px] p-[40px_24px] flex flex-col gap-[24px]">


<h2 class="font-[Poppins] font-medium text-[20px] leading-[28px]">

Payment method

</h2>






<div class="flex flex-col gap-[24px] pb-[32px] border-b border-[#6C7275]">



<label

class="h-[52px] bg-[#F3F5F7] border border-[#141718] rounded-[4px] px-4 flex items-center justify-between"

>


<div class="flex items-center gap-3">


<input

type="radio"

checked

class="w-[18px] h-[18px]"

>


<span>

Pay by Card Credit

</span>


</div>



<span>

💳

</span>


</label>





</div>







<div>


<label class="text-[12px] font-bold uppercase text-[#6C7275]">

Card Number

</label>


<input

placeholder="1234 1234 1234 1234"

class="mt-3 w-full h-[40px] border border-[#6C7275] rounded-[6px] px-4"

>


</div>







<div class="grid grid-cols-2 gap-6">


<div>


<label class="text-[12px] font-bold uppercase text-[#6C7275]">

Expiration date

</label>


<input

placeholder="MM/YY"

class="mt-3 w-full h-[40px] border border-[#6C7275] rounded-[6px] px-4"

>


</div>





<div>


<label class="text-[12px] font-bold uppercase text-[#6C7275]">

CVC

</label>


<input

placeholder="CVC"

class="mt-3 w-full h-[40px] border border-[#6C7275] rounded-[6px] px-4"

>


</div>


</div>





</div>






</div>









<!-- ================= RIGHT COLUMN ================= -->


<aside class="w-full lg:w-[413px]">


<div class="bg-[#F3F5F7] rounded-[16px] p-8 sticky top-10">



<h2 class="text-[24px] font-medium mb-8">

Order Summary

</h2>







@foreach($cart as $product)



<div class="flex justify-between mb-4 text-sm">


<span>

{{ $product['name'] }} × {{ $product['quantity'] }}

</span>


<span>

${{ number_format((float)str_replace('$','',$product['price']) * $product['quantity'],2) }}

</span>


</div>


@endforeach







<div class="border-t pt-6 mt-6">





<div class="flex justify-between mb-4">


<span class="text-[#6C7275]">

Subtotal

</span>


<span>

${{ number_format($subtotal,2) }}

</span>


</div>







<div class="flex justify-between mb-4">


<span class="text-[#6C7275]">

Shipping

</span>


<span>

FREE

</span>


</div>







<div class="flex justify-between text-lg font-semibold">


<span>

Total

</span>


<span>

${{ number_format($subtotal,2) }}

</span>


</div>







<button

type="submit"

class="mt-8 w-full h-[52px] bg-[#141718] text-white rounded-full"

>

Place Order

</button>





</div>





</div>


</aside>








</div>


</form>



</div>


@endsection