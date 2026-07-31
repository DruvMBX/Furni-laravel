@extends('layouts.admin')


@section('content')


<div class="bg-[#F9FAFB] min-h-screen">


<div class="max-w-[900px] mx-auto py-10">



<!-- HEADER -->

<div class="mb-8">

<h1 class="text-[26px] font-semibold text-[#141718]">

Edit Product

</h1>


<p class="text-sm text-[#6C7275] mt-1">

Update product information

</p>


</div>






<!-- FORM -->

<div class="bg-white rounded-xl border border-[#E8ECEF] p-8 shadow-sm">


<form action="{{ route('admin.products.update',$product->id) }}" method="POST" enctype="multipart/form-data">


@csrf

@method('PUT')







<!-- NAME -->


<div class="mb-6">


<label class="block text-sm font-medium text-[#141718] mb-2">

Product Name

</label>


<input

type="text"

name="name"

value="{{ $product->name }}"

class="w-full h-[48px] border border-[#D9D9D9] rounded-lg px-4 text-sm"

required

>


</div>









<!-- CATEGORY + COLOR -->


<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">


<div>


<label class="block text-sm font-medium text-[#141718] mb-2">

Category

</label>


<select

name="category"

class="w-full h-[48px] border border-[#D9D9D9] rounded-lg px-4 text-sm"

>


<option value="Furniture"
{{ $product->category == 'Furniture' ? 'selected':'' }}>
Furniture
</option>


<option value="Living Room"
{{ $product->category == 'Living Room' ? 'selected':'' }}>
Living Room
</option>


<option value="Bedroom"
{{ $product->category == 'Bedroom' ? 'selected':'' }}>
Bedroom
</option>


<option value="Lighting"
{{ $product->category == 'Lighting' ? 'selected':'' }}>
Lighting
</option>


<option value="Electronics"
{{ $product->category == 'Electronics' ? 'selected':'' }}>
Electronics
</option>


</select>


</div>







<div>


<label class="block text-sm font-medium text-[#141718] mb-2">

Color

</label>


<select

name="color"

class="w-full h-[48px] border border-[#D9D9D9] rounded-lg px-4 text-sm"

>


<option value="black"
{{ $product->color == 'black' ? 'selected':'' }}>
Black
</option>


<option value="white"
{{ $product->color == 'white' ? 'selected':'' }}>
White
</option>


<option value="grey"
{{ $product->color == 'grey' ? 'selected':'' }}>
Grey
</option>


<option value="beige"
{{ $product->color == 'beige' ? 'selected':'' }}>
Beige
</option>


</select>


</div>



</div>









<!-- PRICE + OLD PRICE -->


<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">



<div>


<label class="block text-sm font-medium text-[#141718] mb-2">

Price

</label>


<input

type="number"

step="0.01"

name="price"

value="{{ $product->price }}"

class="w-full h-[48px] border border-[#D9D9D9] rounded-lg px-4 text-sm"

required

>


</div>







<div>


<label class="block text-sm font-medium text-[#141718] mb-2">

Old Price (Discount)

</label>


<input

type="number"

step="0.01"

name="old_price"

value="{{ $product->old_price }}"

placeholder="Optional"

class="w-full h-[48px] border border-[#D9D9D9] rounded-lg px-4 text-sm"

>


</div>



</div>









<!-- DESCRIPTION -->


<div class="mb-6">


<label class="block text-sm font-medium text-[#141718] mb-2">

Description

</label>


<textarea

name="description"

rows="5"

class="w-full border border-[#D9D9D9] rounded-lg px-4 py-3 text-sm"

required

>{{ $product->description }}</textarea>


</div>









<!-- CURRENT IMAGE -->


<div class="mb-6">


<label class="block text-sm font-medium text-[#141718] mb-2">

Current Image

</label>



<div class="w-[120px] h-[120px] bg-[#F3F5F7] rounded-lg flex items-center justify-center">


<img

src="{{ asset('images/'.$product->image) }}"

class="max-h-[100px] object-contain"

alt="{{ $product->name }}"

>


</div>


</div>









<!-- CHANGE IMAGE -->


<div class="mb-6">


<label class="block text-sm font-medium text-[#141718] mb-2">

Change Main Image (optional)

</label>


<input

type="file"

name="image"

class="w-full border border-[#D9D9D9] rounded-lg p-3 text-sm"

>


</div>









<!-- GALLERY -->


<div class="mb-8">


<label class="block text-sm font-medium text-[#141718] mb-2">

Add Gallery Images

</label>


<input

type="file"

name="images[]"

multiple

class="w-full border border-[#D9D9D9] rounded-lg p-3 text-sm"

>


</div>









<!-- BUTTONS -->


<div class="flex justify-end gap-4">


<a

href="/admin/products"

class="px-6 py-3 border rounded-lg text-sm"

>

Cancel

</a>





<button

type="submit"

class="px-6 py-3 bg-[#141718] text-white rounded-lg text-sm"

>

Update Product

</button>



</div>






</form>


</div>




</div>


</div>


@endsection