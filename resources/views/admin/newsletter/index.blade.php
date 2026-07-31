@extends('layouts.admin')


@section('content')


<div class="p-8">


<h1 class="text-3xl font-bold mb-6">

Newsletter Subscribers

</h1>



@if(session('success'))

<div class="bg-green-100 text-green-700 p-4 rounded mb-5">

{{ session('success') }}

</div>

@endif





<div class="bg-white rounded-xl border overflow-hidden">


<table class="w-full">


<thead class="bg-gray-100">


<tr>

<th class="px-6 py-4 text-left">
ID
</th>


<th class="px-6 py-4 text-left">
Email
</th>


<th class="px-6 py-4 text-left">
Date
</th>


<th class="px-6 py-4">
Action
</th>


</tr>


</thead>



<tbody>


@foreach($subscribers as $subscriber)


<tr class="border-t">


<td class="px-6 py-4">

{{ $subscriber->id }}

</td>



<td class="px-6 py-4">

{{ $subscriber->email }}

</td>



<td class="px-6 py-4">

{{ $subscriber->created_at->format('F d, Y') }}

</td>



<td class="px-6 py-4 text-center">


<form method="POST"
action="{{ route('admin.newsletter.destroy',$subscriber->id) }}">


@csrf

@method('DELETE')


<button

class="bg-red-500 text-white px-4 py-2 rounded"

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