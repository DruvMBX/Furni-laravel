@extends('layouts.admin')


@section('page-title','Users')


@section('content')


<div class="bg-white rounded-xl border border-[#E8ECEF] overflow-hidden">


    <div class="px-6 py-5 border-b">

        <h1 class="text-xl font-semibold">
            Users
        </h1>

    </div>




<table class="w-full text-sm">


<thead class="bg-gray-50">

<tr>

<th class="px-6 py-4 text-left">
ID
</th>


<th class="px-6 py-4 text-left">
Name
</th>


<th class="px-6 py-4 text-left">
Email
</th>


<th class="px-6 py-4 text-left">
Created
</th>


</tr>

</thead>



<tbody>


@foreach($users as $user)


<tr class="border-t">


<td class="px-6 py-4">
{{ $user->id }}
</td>


<td class="px-6 py-4">
{{ $user->name }}
</td>


<td class="px-6 py-4">
{{ $user->email }}
</td>


<td class="px-6 py-4">
{{ $user->created_at->format('d M Y') }}
</td>


</tr>


@endforeach


</tbody>


</table>


</div>


@endsection
