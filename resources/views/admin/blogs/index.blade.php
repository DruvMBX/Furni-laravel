@extends('layouts.admin')


@section('content')


<div class="p-8">


    <div class="flex justify-between items-center mb-8">


        <div>

            <h1 class="text-3xl font-bold text-gray-800">

                Blogs

            </h1>


            <p class="text-gray-500 mt-2">

                Manage your blog posts

            </p>

        </div>



        <a href="/admin/blogs/create"

        class="bg-[#FA8232] text-white px-6 py-3 rounded-lg">

            Add Blog

        </a>


    </div>





@if(session('success'))

<div class="bg-green-100 text-green-700 p-4 rounded mb-5">

{{ session('success') }}

</div>

@endif





<div class="bg-white rounded-xl border overflow-hidden">


<table class="w-full">


<thead class="bg-gray-50">


<tr>


<th class="text-left p-5">

Image

</th>


<th class="text-left p-5">

Title

</th>


<th class="text-left p-5">

Category

</th>


<th class="text-left p-5">

Actions

</th>


</tr>


</thead>




<tbody>



@foreach($blogs as $blog)


<tr class="border-t">


<td class="p-5">


<img
    src="{{ asset('storage/'.$blog->image) }}"
    class="w-20 h-20 object-cover rounded"
>


</td>




<td class="p-5 font-medium">

{{ $blog->title }}

</td>




<td class="p-5">

{{ $blog->category }}

</td>




<td class="p-5 flex gap-3">


<a

href="/admin/blogs/{{ $blog->id }}/edit"

class="px-4 py-2 bg-blue-500 text-white rounded"

>

Edit

</a>




<form method="POST"

action="/admin/blogs/{{ $blog->id }}">

@csrf

@method('DELETE')


<button

class="px-4 py-2 bg-red-500 text-white rounded"

>

Delete

</button>


</form>


</td>



</tr>


@endforeach



</tbody>


</table>


</div>



</div>


@endsection