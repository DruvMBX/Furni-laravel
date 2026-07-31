@extends('layouts.app')


@section('content')


<div class="bg-white min-h-screen px-[160px] py-[80px]">


<div class="max-w-[1100px] mx-auto">



<!-- TITLE -->

<h1 class="font-[Poppins] font-medium text-[42px] mb-[40px]">

Order #{{ $order->id }}

</h1>





<!-- ORDER STATUS -->

<div class="bg-[#F3F5F7] rounded-[12px] p-[24px] mb-[32px]">


<div class="flex justify-between items-center">


<div>

<p class="text-[#6C7275] text-sm">

Order Date

</p>


<p class="font-semibold">

{{ $order->created_at->format('F d, Y') }}

</p>


</div>





<div>


<p class="text-[#6C7275] text-sm">

Status

</p>


<p class="font-semibold">

{{ $order->status }}

</p>


</div>





<div>


<p class="text-[#6C7275] text-sm">

Total

</p>


<p class="font-semibold">

${{ number_format($order->total,2) }}

</p>


</div>


</div>


</div>









<!-- PRODUCTS -->


<div class="mb-[40px]">


<h2 class="font-semibold text-[22px] mb-[20px]">

Products

</h2>





<div class="border border-[#E8ECEF] rounded-[12px] overflow-hidden">





@foreach($order->items as $item)



<div class="flex items-center justify-between px-[24px] py-[20px] border-b">





<div class="flex items-center gap-[20px]">



<img

src="{{ asset('images/'.$item->product->image) }}"

class="w-[90px] h-[90px] object-contain bg-[#F3F5F7] rounded-lg"

>



<div>


<h3 class="font-semibold">

{{ $item->product->name }}

</h3>


<p class="text-[#6C7275] text-sm">

Quantity: {{ $item->quantity }}

</p>


</div>



</div>







<div class="font-semibold">

${{ number_format($item->price,2) }}

</div>




</div>



@endforeach





</div>



</div>









<!-- SHIPPING INFORMATION -->


<div>


<h2 class="font-semibold text-[22px] mb-[20px]">

Shipping Information

</h2>



<div class="border border-[#E8ECEF] rounded-[12px] p-[24px]">



<p>

<strong>Name:</strong>

{{ $order->name }}

</p>


<p>

<strong>Email:</strong>

{{ $order->email }}

</p>


<p>

<strong>Phone:</strong>

{{ $order->phone }}

</p>


<br>


<p>

{{ $order->address }}

</p>


<p>

{{ $order->city }}

</p>


<p>

{{ $order->postcode }}

</p>


<p>

{{ $order->country }}

</p>




</div>


</div>








</div>


</div>


@endsection