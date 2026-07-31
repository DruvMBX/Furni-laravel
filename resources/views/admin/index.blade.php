@extends('layouts.admin')


@section('page-title','Users')


@section('content')


<div class="bg-white rounded-xl border shadow-sm">


    <div class="px-6 py-5 border-b">

        <h1 class="text-xl font-semibold">

            Users

        </h1>

    </div>





<table class="w-full">


<thead class="bg-gray-50">


<tr>


<th class="text-left px-6 py-4">
#
</th>


<th class="text-left px-6 py-4">
Name
</th>


<th class="text-left px-6 py-4">
Email
</th>


<th class="text-left px-6 py-4">
Created
</th>


<th class="text-left px-6 py-4">
Action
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




<td class="px-6 py-4">


<form method="POST"

action="{{ route('admin.users.delete',$user->id) }}">


@csrf

@method('DELETE')


<button

onclick="return confirm('Delete this user?')"

class="text-red-500 hover:text-red-700">

Delete

</button>


</form>


</td>



</tr>


@endforeach


</tbody>



</table>



</div>


@endsection