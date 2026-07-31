@extends('layouts.admin')


@section('content')


<div class="p-8">


<h1 class="text-3xl font-semibold mb-8">
    Contact Messages
</h1>



@if(session('success'))

<div class="bg-green-100 text-green-700 px-5 py-3 rounded mb-6">

    {{ session('success') }}

</div>

@endif





<div class="bg-white rounded-lg shadow overflow-hidden">


<table class="w-full">


<thead class="bg-gray-100">


<tr>


<th class="px-6 py-4 text-left">
Name
</th>


<th class="px-6 py-4 text-left">
Email
</th>


<th class="px-6 py-4 text-left">
Message
</th>


<th class="px-6 py-4 text-left">
Date
</th>


<th class="px-6 py-4 text-left">
Action
</th>


</tr>


</thead>





<tbody>


@forelse($messages as $message)


<tr class="border-t">


<td class="px-6 py-4">
{{ $message->name }}
</td>


<td class="px-6 py-4">
{{ $message->email }}
</td>



<td class="px-6 py-4">

{{ Str::limit($message->message,40) }}

</td>




<td class="px-6 py-4">

{{ $message->created_at->format('M d, Y') }}

</td>




<td class="px-6 py-4 flex gap-3">


<a

href="{{ route('admin.messages.show',$message->id) }}"

class="bg-black text-white px-4 py-2 rounded"

>

View

</a>





<form

method="POST"

action="{{ route('admin.messages.delete',$message->id) }}"

>


@csrf

@method('DELETE')


<button

class="bg-red-600 text-white px-4 py-2 rounded"

onclick="return confirm('Delete this message?')"

>

Delete

</button>


</form>



</td>


</tr>



@empty


<tr>

<td colspan="5" class="text-center py-8 text-gray-500">

No messages found.

</td>

</tr>


@endforelse



</tbody>


</table>


</div>


</div>


@endsection