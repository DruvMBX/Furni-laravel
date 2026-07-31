@extends('layouts.app')


@section('title','My Orders')


@section('content')


<div class="bg-white min-h-screen py-16">


<div class="max-w-[1100px] mx-auto px-6">



<h1 class="text-3xl font-semibold text-[#141718] mb-8">

My Orders

</h1>





@if($orders->count() > 0)



<div class="space-y-6">



@foreach($orders as $order)



<div class="border border-[#E8ECEF] rounded-xl p-6 bg-white">



<div class="flex justify-between items-center mb-5">


<div>


<h2 class="text-lg font-semibold">

Order #{{ $order->id }}

</h2>


<p class="text-sm text-gray-500">

{{ $order->created_at->format('d M Y') }}

</p>


</div>




<div>


<span class="px-4 py-2 rounded-full text-sm bg-gray-100">

{{ $order->status }}

</span>


</div>



</div>







<div class="flex justify-between items-center">


<div>


<p class="text-sm text-gray-500">

Total

</p>


<p class="text-xl font-semibold">

${{ number_format($order->total,2) }}

</p>


</div>






<a

href="{{ route('account.order.details',$order->id) }}"

class="px-5 py-3 bg-[#141718] text-white rounded-lg text-sm"

>

View Order

</a>



</div>



</div>



@endforeach



</div>



@else



<p class="text-gray-500">

You have no orders yet.

</p>



@endif




</div>


</div>



@endsection