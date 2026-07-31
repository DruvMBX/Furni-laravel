@extends('layouts.app')


@section('content')


<div class="bg-white min-h-screen">


<div class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 py-8 sm:py-10">







<!-- ================= PROGRESS ================= -->


<div class="max-w-[832px] mx-auto pb-10 sm:pb-16">


<div class="flex items-center justify-between">



<!-- STEP 1 -->


<div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 text-center sm:text-left">


<div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#141718] text-white flex items-center justify-center text-sm sm:text-base shrink-0">

✓

</div>


<span class="text-[#141718] text-[11px] sm:text-[16px] leading-tight">

Shopping Cart

</span>


</div>







<div class="flex-1 h-px bg-[#141718] mx-2 sm:mx-5"></div>







<!-- STEP 2 -->


<div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 text-center sm:text-left">


<div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#141718] text-white flex items-center justify-center text-sm sm:text-base shrink-0">

✓

</div>


<span class="text-[#141718] text-[11px] sm:text-[16px] leading-tight">

Checkout Details

</span>


</div>








<div class="flex-1 h-px bg-[#141718] mx-2 sm:mx-5"></div>







<!-- STEP 3 -->


<div class="flex flex-col sm:flex-row items-center gap-1.5 sm:gap-3 text-center sm:text-left">


<div class="w-8 h-8 sm:w-10 sm:h-10 rounded-full bg-[#141718] text-white flex items-center justify-center text-sm sm:text-base shrink-0">

3

</div>


<span class="font-medium text-[#141718] text-[11px] sm:text-[16px] leading-tight">

Order Complete

</span>


</div>




</div>


</div>









<!-- ================= ORDER COMPLETE CARD ================= -->


<div class="w-full max-w-[738px] mx-auto bg-white shadow-[0px_32px_48px_-48px_rgba(18,18,18,0.1)] rounded-lg px-6 py-10 sm:px-[60px] sm:py-[60px] lg:px-[95px] lg:py-[80px] flex flex-col items-center gap-8 sm:gap-10">








<!-- TITLE -->


<div class="flex flex-col items-center gap-3 sm:gap-4 text-center">


<h2 class="text-[22px] sm:text-[25px] lg:text-[28px] leading-[1.3] lg:leading-[34px] font-medium text-[#6C7275]">


Thank you! 🎉


</h2>





<h1 class="text-[26px] sm:text-[32px] lg:text-[40px] leading-[1.2] lg:leading-[44px] font-medium tracking-[-0.4px] text-[#23262F]">


Your order has been received


</h1>


</div>









<!-- PRODUCTS -->


<div class="flex flex-wrap justify-center gap-6 sm:gap-10">


@foreach($order->items as $item)


<div class="relative w-[96px] h-[112px]">


<div class="absolute top-4 left-0 w-[80px] h-[96px] bg-[#F3F5F7] flex items-center justify-center rounded-md">


<img

src="{{ asset('images/' . $item->image) }}"

class="max-h-[80px] object-contain"

alt="{{ $item->name }}"

>

</div>


<div class="absolute right-0 top-0 w-8 h-8 bg-[#141718] rounded-full flex items-center justify-center text-white text-sm font-semibold">


{{ $item->quantity }}


</div>


</div>


@endforeach


</div>









<!-- ================= ORDER DETAILS ================= -->









<div class="flex gap-6 sm:gap-8 w-full max-w-[548px] justify-center">







<!-- LABELS -->


<div class="flex flex-col gap-4 sm:gap-5 text-sm font-semibold text-[#6C7275]">


<span>

Order code:

</span>


<span>

Date:

</span>


<span>

Total:

</span>


<span>

Payment method:

</span>


</div>








<!-- VALUES -->


<div class="flex flex-col gap-4 sm:gap-5 text-sm font-semibold text-[#141718]">


<span>

#{{ str_pad($order->id,5,'0',STR_PAD_LEFT) }}

</span>



<span>

{{ $order->created_at->format('F d, Y') }}

</span>




<span>

${{ number_format($order->total,2) }}

</span>




<span>

Credit Card

</span>




</div>







</div>









<!-- BUTTON -->


<a

href="/shop"

class="w-full sm:w-[203px] h-[52px] bg-[#141718] rounded-full text-white flex items-center justify-center text-[16px] font-medium"

>


Shop More


</a>






</div>








</div>



</div>


@endsection