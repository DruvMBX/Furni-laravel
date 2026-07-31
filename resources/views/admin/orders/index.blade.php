@extends('layouts.admin')


@section('content')


<div class="bg-[#F9FAFB] min-h-screen">


<div class="max-w-[1100px] mx-auto py-10">





<!-- HEADER -->

<div class="mb-6">


<h1 class="text-[26px] font-semibold text-[#141718]">

Orders

</h1>


<p class="text-sm text-[#6C7275] mt-1">

Manage customer orders

</p>


</div>









<!-- ORDERS TABLE -->


<div class="bg-white rounded-xl border border-[#E8ECEF] overflow-hidden shadow-sm">





<table class="w-full table-fixed">





<thead class="bg-[#F3F5F7]">


<tr class="text-left text-xs uppercase text-[#6C7275]">



<th class="w-[80px] px-5 py-4">

ID

</th>




<th class="w-[220px] px-5 py-4">

Customer

</th>




<th class="w-[220px] px-5 py-4">

Products

</th>




<th class="w-[120px] px-5 py-4">

Total

</th>




<th class="w-[120px] px-5 py-4">

Status

</th>




<th class="w-[120px] px-5 py-4">

Action

</th>



</tr>


</thead>







<tbody>



@foreach($orders as $order)



<tr class="border-t hover:bg-[#FAFAFA] transition">





<!-- ID -->

<td class="px-5 py-4 text-sm font-medium">


#{{ $order->id }}


</td>







<!-- CUSTOMER -->


<td class="px-5 py-4">


<p class="text-sm font-medium text-[#141718]">

{{ $order->first_name }} {{ $order->last_name }}

</p>


<p class="text-xs text-[#6C7275]">

{{ $order->email }}

</p>



</td>







<!-- PRODUCTS -->


<td class="px-5 py-4">



<div class="space-y-2">



@foreach($order->items as $item)



<div class="flex items-center gap-3">



<div class="w-[35px] h-[35px] rounded bg-[#F3F5F7] flex items-center justify-center overflow-hidden">


<img

src="{{ asset('images/'.$item->image) }}"

class="w-full h-full object-contain p-1"

>


</div>





<div>


<p class="text-xs font-medium text-[#141718]">

{{ $item->name }}

</p>


<p class="text-xs text-[#6C7275]">

Qty: {{ $item->quantity }}

</p>


</div>




</div>



@endforeach



</div>



</td>







<!-- TOTAL -->


<td class="px-5 py-4 text-sm font-medium">


${{ number_format($order->total,2) }}


</td>







<!-- STATUS -->


<td class="px-5 py-4">


<span

class="px-3 py-1 rounded-full text-xs

@if($order->status == 'Pending')
bg-yellow-100 text-yellow-700

@elseif($order->status == 'Processing')
bg-blue-100 text-blue-700

@elseif($order->status == 'Completed')
bg-green-100 text-green-700

@else
bg-gray-100 text-gray-700

@endif

">


{{ $order->status }}


</span>



</td>









<!-- ACTION -->


<td class="px-5 py-4">


<a

href="/admin/orders/{{ $order->id }}"

class="px-3 py-1.5 bg-[#141718] text-white text-xs rounded-md"

>

View

</a>



</td>







</tr>





@endforeach




</tbody>





</table>







</div>






</div>


</div>



@endsection