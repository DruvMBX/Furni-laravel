@extends('layouts.admin')


@section('content')


<div class="bg-[#F9FAFB] min-h-screen">


<div class="max-w-[1100px] mx-auto py-10">



<!-- HEADER -->

<div class="flex items-center justify-between mb-6">


<div>

<h1 class="text-[26px] font-semibold text-[#141718]">
Products
</h1>


<p class="text-sm text-[#6C7275] mt-1">
Manage your store products
</p>


</div>





<a

href="/admin/products/create"

class="bg-[#141718] text-white px-5 py-2.5 rounded-lg text-sm"

>

+ Add Product

</a>



</div>


@if(session('success'))

<div class="mb-6 rounded-lg bg-green-100 border border-green-300 text-green-700 px-4 py-3">

    {{ session('success') }}

</div>

@endif









<!-- TABLE CARD -->


<div class="bg-white rounded-xl border border-[#E8ECEF] overflow-hidden shadow-sm">





<table class="w-full table-fixed">





<thead class="bg-[#F3F5F7]">


<tr class="text-left text-xs uppercase text-[#6C7275]">


<th class="w-[90px] px-5 py-4">

Image

</th>



<th class="w-[260px] px-5 py-4">

Product

</th>




<th class="w-[150px] px-5 py-4">

Category

</th>




<th class="w-[120px] px-5 py-4">

Price

</th>




<th class="w-[120px] px-5 py-4">

Color

</th>




<th class="w-[150px] px-5 py-4">

Action

</th>



</tr>


</thead>







<tbody>



@foreach($products as $product)



<tr class="border-t hover:bg-[#FAFAFA] transition">





<!-- IMAGE -->


<td class="px-5 py-3">


<div class="w-[45px] h-[45px] bg-[#F3F5F7] rounded-md flex items-center justify-center overflow-hidden">


<img

src="{{ asset('images/'.$product->image) }}"

class="w-full h-full object-contain p-1"

>


</div>


</td>







<!-- NAME -->


<td class="px-5 py-3">


<p class="font-medium text-sm text-[#141718]">

{{ $product->name }}

</p>


<p class="text-xs text-[#6C7275]">

ID: {{ $product->id }}

</p>


</td>







<!-- CATEGORY -->


<td class="px-5 py-3 text-sm text-[#6C7275]">


{{ $product->category }}


</td>







<!-- PRICE -->


<td class="px-5 py-3">


<span class="font-medium text-sm">

${{ number_format($product->price,2) }}

</span>


</td>







<!-- COLOR -->


<td class="px-5 py-3">


<div class="flex items-center gap-2">


<div

class="w-4 h-4 rounded-full border"

style="background: {{ $product->color }}"

>


</div>



<span class="text-sm text-[#6C7275]">

{{ $product->color }}

</span>


</div>


</td>









<!-- ACTION -->


<td class="px-5 py-3">


<div class="flex gap-2">



<a

href="/admin/products/{{ $product->id }}/edit"

class="px-3 py-1.5 text-xs rounded-md bg-[#F3F5F7] hover:bg-gray-200"

>

Edit

</a>






<form
    action="{{ route('admin.products.destroy',$product->id) }}"
    method="POST"
    onsubmit="return confirm('Are you sure you want to delete this product?');"
>

    @csrf
    @method('DELETE')

    <button
        class="px-3 py-1 bg-red-600 text-white rounded hover:bg-red-700 transition"
    >
        Delete
    </button>

</form>



</div>


</td>





</tr>



@endforeach




</tbody>



</table>





</div>






</div>


</div>


@endsection