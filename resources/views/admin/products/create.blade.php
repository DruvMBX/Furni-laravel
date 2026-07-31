@extends('layouts.admin')


@section('content')


<div class="bg-[#F9FAFB] min-h-screen">


<div class="max-w-[900px] mx-auto py-10">



<div class="mb-8">

<h1 class="text-[26px] font-semibold text-[#141718]">
Create Product
</h1>

<p class="text-sm text-[#6C7275] mt-1">
Add a new product to your store
</p>

</div>






<div class="bg-white rounded-xl border border-[#E8ECEF] p-8 shadow-sm">



<form action="/admin/products" method="POST" enctype="multipart/form-data">


@csrf





<!-- PRODUCT NAME -->


<div class="mb-6">


<label class="block text-sm font-medium text-[#141718] mb-2">

Product Name

</label>


<input

type="text"

name="name"

placeholder="Enter product name"

class="w-full h-[48px] border border-[#D9D9D9] rounded-lg px-4 text-sm"

required

>


@error('name')

<p class="text-red-500 text-xs mt-1">

{{ $message }}

</p>

@enderror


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

required

>


<option value="">

Select category

</option>


<option value="Furniture">
Furniture
</option>


<option value="Living Room">
Living Room
</option>


<option value="Bedroom">
Bedroom
</option>


<option value="Lighting">
Lighting
</option>


<option value="Electronics">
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

required

>


<option value="">
Select color
</option>


<option value="black">
Black
</option>


<option value="white">
White
</option>


<option value="grey">
Grey
</option>


<option value="beige">
Beige
</option>


</select>


</div>



</div>









<!-- PRICE -->


<div class="grid grid-cols-1 md:grid-cols-2 gap-6 mb-6">


<div>


<label class="block text-sm font-medium text-[#141718] mb-2">

Price

</label>


<input

type="number"

name="price"

step="0.01"

placeholder="0.00"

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

name="old_price"

step="0.01"

placeholder="0.00"

class="w-full h-[48px] border border-[#D9D9D9] rounded-lg px-4 text-sm"

>


<p class="text-xs text-[#6C7275] mt-2">

Leave empty if no discount.

</p>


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

placeholder="Enter product description"

class="w-full border border-[#D9D9D9] rounded-lg px-4 py-3 text-sm"

required

></textarea>


</div>









<!-- MAIN IMAGE -->


<div class="mb-6">


<label class="block text-sm font-medium text-[#141718] mb-2">

Main Product Image

</label>


<input

type="file"

name="image"

class="w-full border border-[#D9D9D9] rounded-lg p-3 text-sm"

required

>


@error('image')

<p class="text-red-500 text-xs mt-1">

{{ $message }}

</p>

@enderror


</div>









<!-- GALLERY -->


<div class="mb-8">


<label class="block text-sm font-medium text-[#141718] mb-2">

Gallery Images

</label>


<input

type="file"

name="images[]"

multiple

class="w-full border border-[#D9D9D9] rounded-lg p-3 text-sm"

>


<p class="text-xs text-[#6C7275] mt-2">

Select multiple images for product gallery.

</p>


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

Create Product

</button>



</div>





</form>


</div>




</div>


</div>


@endsection