@extends('layouts.app')


@section('content')


<div 
x-data="{ tab:'account' }"
class="bg-white px-4 sm:px-6 md:px-10 lg:px-[160px] pb-[60px] sm:pb-[80px]"
>


<!-- ================= TITLE ================= -->


<section class="flex justify-center pt-[48px] sm:pt-[64px] lg:pt-[80px] pb-[48px] sm:pb-[64px] lg:pb-[80px]">


<h1
class="font-[Poppins] font-medium text-[32px] sm:text-[42px] lg:text-[54px] leading-[1.1] lg:leading-[58px] tracking-[-1px] text-black text-center"
>

My Account

</h1>


</section>






<!-- ================= ACCOUNT AREA ================= -->


<div class="flex flex-col lg:flex-row gap-6 lg:gap-[7px] w-full max-w-[1120px] mx-auto">






<!-- ================= LEFT MENU ================= -->


<div

class="w-full lg:w-[262px] shrink-0 h-fit bg-[#F3F5F7] rounded-[20px] flex flex-col items-center px-[16px] py-[32px] sm:py-[40px] gap-[32px] sm:gap-[40px]"

>





<!-- PROFILE -->


<div class="flex flex-col items-center gap-[6px]">


<div class="relative">


<img

src="{{ asset('images/profile.jpg') }}"

class="w-[70px] h-[70px] sm:w-[82px] sm:h-[82px] rounded-full object-cover"

>




<div

class="absolute bottom-0 right-0 w-[26px] h-[26px] sm:w-[30px] sm:h-[30px] rounded-full bg-[#141718] border-2 border-white flex items-center justify-center"

>


<img

src="{{ asset('images/camera.svg') }}"

class="w-[14px] sm:w-[16px]"

>


</div>


</div>




<h3

class="font-[Inter] font-semibold text-[18px] sm:text-[20px] leading-[28px] sm:leading-[32px]"

>

{{ Auth::user()->name }}

</h3>



</div>









<!-- MENU ITEMS -->


<div class="w-full max-w-[230px] flex flex-row lg:flex-col flex-wrap justify-center gap-x-6 gap-y-2 lg:gap-[12px]">





<div

@click="tab='account'"

class="py-[8px] cursor-pointer border-b"

:class="tab==='account' ? 'border-[#141718]' : 'border-transparent'"

>


<p

class="font-[Inter] font-semibold text-[16px]"

:class="tab==='account' ? 'text-[#141718]' : 'text-[#6C7275]'"

>

Account

</p>


</div>








<div

@click="tab='orders'"

class="py-[8px] cursor-pointer"

>


<p

class="font-[Inter] font-semibold text-[16px]"

:class="tab==='orders' ? 'text-[#141718]' : 'text-[#6C7275]'"

>

Orders

</p>


</div>








<div

@click="tab='wishlist'"

class="py-[8px] cursor-pointer"

>


<p

class="font-[Inter] font-semibold text-[16px]"

:class="tab==='wishlist' ? 'text-[#141718]' : 'text-[#6C7275]'"

>

Wishlist

</p>


</div>








<div

@click="tab='addresses'"

class="py-[8px] cursor-pointer"

>


<p

class="font-[Inter] font-semibold text-[16px]"

:class="tab==='addresses' ? 'text-[#141718]' : 'text-[#6C7275]'"

>

Addresses

</p>


</div>








<div

x-on:click="tab='logout'"

class="py-[8px] cursor-pointer"

>


<p

class="font-[Inter] font-semibold text-[16px] text-[#6C7275]"

>

Log Out

</p>


</div>






</div>





</div>









<!-- ================= DETAILS ================= -->


<div

class="w-full lg:w-[851px] lg:px-[72px] flex flex-col gap-[32px] sm:gap-[40px]"

>









<!-- ================= ACCOUNT TAB ================= -->


<div

x-show="tab==='account'"

class="flex flex-col gap-[32px] sm:gap-[40px]"

>

@if(session('success'))

<div class="bg-green-100 border border-green-300 text-green-700 px-5 py-4 rounded-lg">

    {{ session('success') }}

</div>

@endif

@if($errors->any())

<div class="bg-red-100 border border-red-300 text-red-700 px-5 py-4 rounded-lg">

    <ul class="list-disc ml-5">

        @foreach($errors->all() as $error)

            <li>{{ $error }}</li>

        @endforeach

    </ul>

</div>

@endif

<form method="POST" action="{{ route('account.update') }}">

@csrf





    <!-- ACCOUNT DETAILS -->


    <div class="flex flex-col gap-[24px]">



    <h2

    class="font-[Inter] font-semibold text-[18px] sm:text-[20px] leading-[28px] sm:leading-[32px]"

    >

    Account Details

    </h2>







    @include('partials.account-input',[
    'label' => 'FIRST NAME *',
    'name' => 'first_name',
    'placeholder' => 'Your first name',
    'value' => auth()->user()->first_name ?? ''
    ])

    @include('partials.account-input',[
    'label'=>'LAST NAME *',
    'name'=>'last_name',
    'placeholder'=>'Your last name',
    'value'=>auth()->user()->last_name
    ])



    @include('partials.account-input',[
    'label' => 'DISPLAY NAME *',
    'name' => 'display_name',
    'placeholder' => 'Your display name',
    'value' => auth()->user()->display_name ?? ''
    ])







    <div class="flex flex-col gap-[12px]">


    <label

    class="text-[12px] uppercase font-bold text-[#6C7275]"

    >

    DISPLAY NAME *

    </label>




    <input

    class="h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] text-[16px] w-full"

    placeholder="Your display name"

    >




    <p

    class="text-[12px] italic text-[#6C7275]"

    >

    This will be how your name will be displayed in the account section and in reviews

    </p>



    </div>








    @include('partials.account-input',[
    'label' => 'EMAIL *',
    'name' => 'email',
    'placeholder' => 'Your email',
    'type' => 'email',
    'value' => auth()->user()->email
    ])



    </div>









    <!-- PASSWORD -->


    <div class="flex flex-col gap-[24px]">



    <h2

    class="font-[Inter] font-semibold text-[18px] sm:text-[20px]"

    >

    Password

    </h2>






    @include('partials.account-input',
    [
    'label'=>'OLD PASSWORD',
    'name'=>'old_password',
    'type'=>'password',
    'placeholder'=>'Old password'
    ])


    @include('partials.account-input',
    [
    'label'=>'NEW PASSWORD',
    'name'=>'new_password',
    'type'=>'password',
    'placeholder'=>'New password'
    ])


    @include('partials.account-input',
    [
    'label'=>'REPEAT NEW PASSWORD',
    'name'=>'new_password_confirmation',
    'type'=>'password',
    'placeholder'=>'Repeat new password'
    ])







    <button

    type="submit"

    class="w-full sm:w-[183px] h-[52px] bg-[#141718] rounded-[8px] text-white font-medium text-[16px]"

    >

    Save Changes

    </button>





    </div>




    </div>

</form>

<!-- ================= ORDERS ================= -->


<div

x-show="tab==='orders'"

class="flex flex-col gap-[24px]"

>


<h2

class="font-[Inter] font-semibold text-[18px] sm:text-[20px]"

>

Orders

</h2>





<div class="border border-[#E8ECEF] rounded-[8px] overflow-hidden w-full overflow-x-auto">


<div class="min-w-[560px]">




<!-- HEADER -->


<div class="grid grid-cols-4 bg-[#F3F5F7] px-6 py-4 text-[12px] uppercase font-bold text-[#6C7275]">


<span>
Order
</span>


<span>
Date
</span>


<span>
Status
</span>


<span>
Total
</span>


</div>







@if($orders->count() > 0)



@foreach($orders as $order)



<a

href="{{ route('account.order.details',$order->id) }}"

class="grid grid-cols-4 px-6 py-5 border-t hover:bg-gray-50 text-[#141718] text-[14px]"



>


<span>

#{{ $order->id }}

</span>




<span>

{{ $order->created_at->format('F d, Y') }}

</span>




<span>

{{ $order->status }}

</span>




<span>

${{ number_format($order->total,2) }}

</span>



</a>



@endforeach



@else



<div class="px-6 py-5 text-gray-500">

No orders found.

</div>



@endif






</div>


</div>



</div>

<!-- ================= WISHLIST ================= -->


<div

x-show="tab==='wishlist'"

class="flex flex-col gap-[24px]"

>


<h2

class="font-[Inter] font-semibold text-[18px] sm:text-[20px]"

>

Wishlist

</h2>





@if($wishlist->count())


<div class="grid grid-cols-1 sm:grid-cols-2 gap-[16px] sm:gap-[24px]">



@foreach($wishlist as $item)



<div class="border border-[#E8ECEF] rounded-[12px] p-4 flex gap-4">



<img

src="{{ asset('images/'.$item->product->image) }}"

class="w-[80px] h-[80px] sm:w-[90px] sm:h-[90px] shrink-0 object-contain bg-[#F3F5F7] rounded-md"

>




<div class="min-w-0">



<h3

class="font-semibold text-[16px] truncate"

>

{{ $item->product->name }}

</h3>



<p class="text-[#6C7275]">

${{ number_format($item->product->price,2) }}

</p>





<a

href="{{ route('wishlist.remove',$item->product->id) }}"

class="mt-3 text-sm font-semibold text-red-500 inline-block"

>

Remove

</a>



</div>



</div>



@endforeach



</div>



@else



<p class="text-[#6C7275]">

Your wishlist is empty.

</p>



@endif





</div>



<!-- ================= ADDRESSES ================= -->


<div

x-show="tab==='addresses'"

class="flex flex-col gap-[24px]"

>



<h2

class="font-[Inter] font-semibold text-[18px] sm:text-[20px]"

>

Addresses

</h2>






<div class="flex flex-col gap-[20px]">






<!-- FIRST NAME -->


<div class="flex flex-col gap-[12px]">


<label

class="text-[12px] uppercase font-bold text-[#6C7275]"

>

FIRST NAME *

</label>


<input

type="text"

placeholder="Your first name"

class="h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] w-full"

>


</div>








<!-- LAST NAME -->


<div class="flex flex-col gap-[12px]">


<label

class="text-[12px] uppercase font-bold text-[#6C7275]"

>

LAST NAME *

</label>


<input

type="text"

placeholder="Your last name"

class="h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] w-full"

>


</div>




<!-- COUNTRY -->


<div class="flex flex-col gap-[12px]">


<label

class="text-[12px] uppercase font-bold text-[#6C7275]"

>

COUNTRY *

</label>


<input

type="text"

placeholder="Your country"

class="h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] w-full"

>


</div>








<!-- ADDRESS -->


<div class="flex flex-col gap-[12px]">


<label

class="text-[12px] uppercase font-bold text-[#6C7275]"

>

STREET ADDRESS *

</label>


<input

type="text"

placeholder="Street address"

class="h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] w-full"

>


</div>








<!-- CITY + POSTAL -->


<div class="grid grid-cols-1 sm:grid-cols-2 gap-6">



<div class="flex flex-col gap-[12px]">


<label

class="text-[12px] uppercase font-bold text-[#6C7275]"

>

CITY *

</label>


<input

type="text"

placeholder="City"

class="h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] w-full"

>


</div>





<div class="flex flex-col gap-[12px]">


<label

class="text-[12px] uppercase font-bold text-[#6C7275]"

>

POSTAL CODE *

</label>


<input

type="text"

placeholder="Postal code"

class="h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] w-full"

>


</div>




</div>








<button

class="w-full sm:w-[183px] h-[52px] bg-[#141718] rounded-[8px] text-white font-medium text-[16px] mt-4"

>

Save Address

</button>






</div>





</div>




<!-- ================= LOGOUT ================= -->


        <div

        x-show="tab==='logout'"

        class="flex flex-col gap-[24px]"

        >


        <h2

        class="font-[Inter] font-semibold text-[18px] sm:text-[20px]"

        >

        Log Out

        </h2>



        <p

        class="text-[#6C7275]"

        >

        Are you sure you want to log out?

        </p>





        <div class="flex flex-col sm:flex-row gap-4">



        <button

        @click="tab='account'"

        class="w-full sm:w-[140px] h-[48px] border border-[#141718] rounded-[8px] font-medium"

        >

        Cancel

        </button>






        <form method="POST" action="{{ route('logout') }}" class="w-full sm:w-auto">

        @csrf


        <button

        type="submit"

        class="w-full sm:w-[140px] h-[48px] bg-[#141718] text-white rounded-[8px] font-medium"

        >

        Log Out

        </button>


        </form>





        </div>




        </div>

@endsection