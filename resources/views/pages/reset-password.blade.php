@extends('layouts.app')


@section('content')


<section class="max-w-[1120px] mx-auto py-[100px]">


<div class="max-w-[456px] mx-auto">


<h1 class="text-center text-[40px] font-medium text-[#31393B] mb-10">

Reset Password

</h1>



<form method="POST" action="{{ route('password.update') }}" class="flex flex-col gap-6">

@csrf


<input 
type="hidden"
name="token"
value="{{ $token }}">



<input

type="email"

name="email"

placeholder="Email address"

class="border-b py-3 outline-none"

required>



<input

type="password"

name="password"

placeholder="New password"

class="border-b py-3 outline-none"

required>



<input

type="password"

name="password_confirmation"

placeholder="Confirm password"

class="border-b py-3 outline-none"

required>



<button

class="h-[48px] bg-[#2F7694] text-white rounded-lg"

>

Reset Password

</button>



</form>

<form method="POST" action="{{ route('password.email') }}">

@csrf

YOUR INPUT

YOUR BUTTON

</form>


</div>


</section>


@endsection