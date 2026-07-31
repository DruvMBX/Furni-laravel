@extends('layouts.admin')


@section('content')


<div class="p-8">


<h1 class="text-3xl font-semibold mb-8">
Message Details
</h1>




<div class="bg-white rounded-lg shadow p-8">


<div class="mb-6">

<h3 class="font-semibold">
Name
</h3>

<p>
{{ $message->name }}
</p>

</div>




<div class="mb-6">

<h3 class="font-semibold">
Email
</h3>

<p>
{{ $message->email }}
</p>

</div>





<div class="mb-6">


<h3 class="font-semibold">
Message
</h3>


<p class="mt-2">

{{ $message->message }}

</p>


</div>




<a

href="{{ route('admin.messages') }}"

class="bg-black text-white px-5 py-3 rounded"

>

Back

</a>


</div>


</div>


@endsection