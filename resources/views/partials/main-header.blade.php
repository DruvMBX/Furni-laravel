<!-- ================= NAVBAR ================= -->


<nav

class="bg-white h-[60px] sticky top-0 z-[100]"

x-data="{ 
    cartCount: {{ session()->has('cart') ? count(session('cart')) : 0 }},
    mobileMenuOpen: false
}"

@cart-updated.window="cartCount = $event.detail.count"

>



<div

class="max-w-[1440px] mx-auto px-4 sm:px-6 md:px-10 lg:px-[160px] h-full flex items-center justify-between"

>






<!-- ================= LOGO ================= -->


<div

class="font-[Poppins] font-medium text-[20px] sm:text-[24px] leading-[24px] text-black"

>

FURNI.

</div>


<!-- ================= MENU BUTTON ================= -->


<button
class="md:hidden"
@click="mobileMenuOpen = !mobileMenuOpen"
aria-label="Toggle menu"
>

<img
x-show="!mobileMenuOpen"
src="{{ asset('images/menu2.svg') }}"
class="w-[24px] h-[24px]"
>

<span
x-show="mobileMenuOpen"
class="text-[24px] leading-none text-[#31393B]"
>
×
</span>

</button>









<!-- ================= MENU (DESKTOP) ================= -->


<div

class="hidden md:flex items-center gap-[24px] lg:gap-[40px]"

>


<a

href="/"

class="font-[Space_Grotesk] font-medium text-[14px] text-[#31393B]"

>

Home

</a>





<a

href="/shop"

class="font-[Space_Grotesk] font-medium text-[14px] text-[#6C7275]"

>

Shop

</a>





<a

href="/blog"

class="font-[Space_Grotesk] font-medium text-[14px] text-[#6C7275]"

>

Blog

</a>





<a

href="/contact"

class="font-[Space_Grotesk] font-medium text-[14px] text-[#6C7275]"

>

Contact

</a>



</div>









<!-- ================= MENU (MOBILE DROPDOWN) ================= -->


<div

x-show="mobileMenuOpen"

x-transition

@click.outside="mobileMenuOpen=false"

class="md:hidden absolute top-[60px] left-0 right-0 bg-white border-t border-[#E8ECEF] shadow-lg z-[90] px-4 py-4 flex flex-col gap-[16px]"

>


<a

href="/"

class="font-[Space_Grotesk] font-medium text-[14px] text-[#31393B] py-2"

>

Home

</a>


<a

href="/shop"

class="font-[Space_Grotesk] font-medium text-[14px] text-[#6C7275] py-2"

>

Shop

</a>


<a

href="/blog"

class="font-[Space_Grotesk] font-medium text-[14px] text-[#6C7275] py-2"

>

Blog

</a>


<a

href="/contact"

class="font-[Space_Grotesk] font-medium text-[14px] text-[#6C7275] py-2"

>

Contact

</a>


</div>









<!-- ================= ICONS ================= -->


<div

class="flex items-center gap-2 sm:gap-3"

>




<!-- ================= SEARCH ================= -->

<div
x-data="{ searchOpen:false }"
>


<button
@click="searchOpen=true"
class="flex items-center justify-center"
>

<img

src="{{ asset('images/search 02.svg') }}"

class="w-[22px] h-[22px] sm:w-[24px] sm:h-[24px]"

alt="Search"

>

</button>





<!-- ================= SEARCH PAGE ================= -->


<div

x-show="searchOpen"

x-transition

x-trap.noscroll="searchOpen"

class="fixed inset-0 bg-white z-[999] overflow-y-auto"

>



<!-- HEADER -->

<div class="min-h-screen max-w-[1440px] mx-auto px-4 sm:px-6 md:px-10 lg:px-[160px] pb-[100px]">

<div class="h-auto sm:h-[80px] flex items-center justify-between border-b border-[#E8ECEF] py-4 sm:py-0">



<h1

class="font-[Poppins] font-medium text-[20px] sm:text-[24px] text-[#141718]"

>

Search

</h1>



<button

@click="searchOpen=false"

class="w-[40px] h-[40px] rounded-full hover:bg-[#F3F5F7] flex items-center justify-center shrink-0"

>

<span class="text-[24px] sm:text-[28px] text-[#31393B]">
×
</span>


</button>



</div>







<!-- SEARCH INPUT -->


<div class="mt-[32px] sm:mt-[60px]">


<div

class="w-full h-[56px] sm:h-[64px] border border-[#E8ECEF] rounded-[8px] flex items-center px-[16px] sm:px-[24px]"

>


<img

src="{{ asset('images/search 02.svg') }}"

class="w-[20px] h-[20px] sm:w-[24px] sm:h-[24px] shrink-0"

>



<input

type="text"

placeholder="Search products"

class="ml-[12px] sm:ml-[16px] flex-1 min-w-0 outline-none text-[16px] sm:text-[18px] font-[Inter] text-[#31393B] placeholder:text-[#6C7275]"

>


</div>


</div>









<!-- POPULAR SEARCH -->


<div class="mt-[40px] sm:mt-[60px]">


<h2

class="font-[Poppins] font-medium text-[20px] sm:text-[24px] text-[#31393B]"

>

Popular Searches

</h2>




<div class="flex flex-wrap gap-[10px] sm:gap-[12px] mt-[20px] sm:mt-[24px]">


<a

href="/shop"

class="px-[16px] sm:px-[20px] py-[10px] sm:py-[12px] rounded-full bg-[#F3F5F7] text-[#31393B] text-[13px] sm:text-[14px]"

>

Sofa

</a>



<a

href="/shop"

class="px-[16px] sm:px-[20px] py-[10px] sm:py-[12px] rounded-full bg-[#F3F5F7] text-[#31393B] text-[13px] sm:text-[14px]"

>

Table

</a>




<a

href="/shop"

class="px-[16px] sm:px-[20px] py-[10px] sm:py-[12px] rounded-full bg-[#F3F5F7] text-[#31393B] text-[13px] sm:text-[14px]"

>

Lamp

</a>




<a

href="/shop"

class="px-[16px] sm:px-[20px] py-[10px] sm:py-[12px] rounded-full bg-[#F3F5F7] text-[#31393B] text-[13px] sm:text-[14px]"

>

Decorations

</a>



</div>


</div>









<!-- ================= RECENT PRODUCTS ================= -->


<div class="mt-[56px] sm:mt-[80px]">


<h2
class="font-[Poppins] font-medium text-[20px] sm:text-[24px] text-[#31393B]"
>

Recent Products

</h2>




<div class="mt-[24px] sm:mt-[30px] grid grid-cols-2 lg:grid-cols-4 gap-[16px] sm:gap-[24px]">



<!-- PRODUCT 1 -->

<a href="{{ url('/product/1') }}" class="block group">

    <div class="h-[160px] sm:h-[200px] lg:h-[250px] bg-[#F3F5F7] rounded-[12px] sm:rounded-[16px] overflow-hidden">

        <img
            src="{{ asset('images/cozy sofa.jpg') }}"
            class="w-full h-full object-cover transition duration-300 group-hover:scale-105"
        >

    </div>

    <h3 class="mt-[10px] sm:mt-[16px] text-[14px] sm:text-[16px] font-medium text-[#31393B]">
        Cozy Sofa
    </h3>

    <p class="mt-[4px] sm:mt-[8px] text-[13px] sm:text-[14px] text-[#6C7275]">
        Living Room
    </p>

</a>






<!-- PRODUCT 2 -->


<a href="{{ url('/product/2') }}" class="block group">

<div class="h-[160px] sm:h-[200px] lg:h-[250px] bg-[#F3F5F7] rounded-[12px] sm:rounded-[16px] overflow-hidden">

<img
src="{{ asset('images/table lamp (2).jpg') }}"
class="w-full h-full object-cover"
>

</div>


<h3 class="mt-[10px] sm:mt-[16px] text-[14px] sm:text-[16px] font-medium text-[#31393B]">
Table Lamp
</h3>


<p class="mt-[4px] sm:mt-[8px] text-[13px] sm:text-[14px] text-[#6C7275]">
Lighting
</p>


</a>







<!-- PRODUCT 3 -->

<a href="{{ url('/product/3') }}" class="block group">

<div class="h-[160px] sm:h-[200px] lg:h-[250px] bg-[#F3F5F7] rounded-[12px] sm:rounded-[16px] overflow-hidden">

<img
src="{{ asset('images/loveseat sofa.jpg') }}"
class="w-full h-full object-cover"
>

</div>


<h3 class="mt-[10px] sm:mt-[16px] text-[14px] sm:text-[16px] font-medium text-[#31393B]">
Loveseat Sofa
</h3>


<p class="mt-[4px] sm:mt-[8px] text-[13px] sm:text-[14px] text-[#6C7275]">
Living Room
</p>


</a>







<!-- PRODUCT 4 -->

<a href="{{ url('/product/4') }}" class="block group">

<div class="h-[160px] sm:h-[200px] lg:h-[250px] bg-[#F3F5F7] rounded-[12px] sm:rounded-[16px] overflow-hidden">

<img
src="{{ asset('images/luxury sofa.jpg') }}"
class="w-full h-full object-cover"
>

</div>


<h3 class="mt-[10px] sm:mt-[16px] text-[14px] sm:text-[16px] font-medium text-[#31393B]">
Luxury Sofa
</h3>


<p class="mt-[4px] sm:mt-[8px] text-[13px] sm:text-[14px] text-[#6C7275]">
Living Room
</p>


</a>



</div>


</div>






</div>


</div>


</div>









<!-- ================= USER POPUP ================= -->


<div
x-data="{
    loginOpen:false,
    registerOpen:false,
    showPassword:false
}"
>



@if(auth()->check())

<a href="{{ url('/account') }}">

    <img

    src="{{ asset('images/user1.svg') }}"

    class="w-[22px] h-[22px] sm:w-[24px] sm:h-[24px]"

    alt="Account"

    >

</a>


@else

<button

@click="loginOpen=true"

>

<img

src="{{ asset('images/user1.svg') }}"

class="w-[22px] h-[22px] sm:w-[24px] sm:h-[24px]"

alt="User"

>

</button>


@endif








<!-- ================= SIGN IN ================= -->

<div
x-show="loginOpen"
x-transition
class="fixed inset-0 bg-white z-[100] flex overflow-y-auto"
>


<!-- LEFT IMAGE -->

<div class="hidden lg:block lg:w-1/2 relative p-[40px]">


<img

src="{{ asset('images/signin.jpg') }}"

class="w-full h-full object-cover rounded-[30px]"

>



<div

class="absolute top-[60px] left-0 right-0 flex justify-center"

>


<h1

class="font-[Poppins] font-medium text-[40px] leading-[44px] text-white"

>

VisioCreate

</h1>


</div>



</div>





<!-- RIGHT FORM -->


<div

class="relative w-full lg:w-1/2 flex items-center justify-center px-6 py-16 sm:py-20"


>


<div

class="w-full max-w-[456px]"

>


<button

@click="loginOpen=false"

class="absolute top-4 right-4 sm:top-6 sm:right-6 lg:top-[60px] lg:right-[60px] w-[40px] h-[40px] rounded-full hover:bg-[#F3F5F7] flex items-center justify-center text-[28px] sm:text-[30px] text-[#6C7275]"

>

×


</button>





<!-- TITLE -->


<div class="flex flex-col gap-[20px] sm:gap-[24px] mb-[28px] sm:mb-[32px]">


<h2

class="font-[Poppins] font-medium text-[28px] sm:text-[32px] lg:text-[40px] leading-[1.1] tracking-[-0.4px] text-[#31393B]"

>

Sign In

</h2>



<p

class="font-[Inter] text-[15px] sm:text-[16px] leading-[24px] sm:leading-[26px] text-[#6C7275]"

>

Don't have an account yet?

<a

href="#"

@click.prevent="loginOpen=false; registerOpen=true"

class="font-semibold text-[#31393B]"

>

Sign Up

</a>

</p>


</div>








<!-- FORM -->

<form method="POST" action="{{ url('/login') }}">

@csrf


<div class="flex flex-col gap-[24px] sm:gap-[32px]">



<!-- EMAIL -->

<div class="border-b border-[#E8ECEF] pb-[8px]">

<input

name="email"

type="email"

placeholder="Your email address"

class="w-full h-[32px] outline-none bg-transparent font-[Inter] text-[15px] sm:text-[16px]"

>

</div>





<!-- PASSWORD -->

<div
class="border-b border-[#E8ECEF] pb-[8px] flex items-center"
>


<input

name="password"

:x-bind:type="showPassword ? 'text' : 'password'"

placeholder="Password"

class="flex-1 min-w-0 h-[32px] outline-none bg-transparent font-[Inter] text-[15px] sm:text-[16px] leading-[26px] text-[#31393B] placeholder:text-[#6C7275]"

>



<button

type="button"

@click="showPassword = !showPassword"

class="w-[20px] h-[20px] flex items-center justify-center shrink-0"

>

<img

x-show="!showPassword"

src="{{ asset('images/eye.svg') }}"

class="w-[20px] h-[20px]"

>


<img

x-show="showPassword"

src="{{ asset('images/eye-off.svg') }}"

class="w-[20px] h-[20px]"

>


</button>


</div>





<!-- OPTIONS -->

<div class="flex flex-col sm:flex-row gap-3 sm:gap-0 justify-between sm:items-center">


<label class="flex items-center gap-[10px] sm:gap-[12px] text-[#6C7275] font-[Inter] text-[15px] sm:text-[16px]">


<input

type="checkbox"

class="w-[20px] h-[20px] sm:w-[24px] sm:h-[24px]"

>


Remember me


</label>



<a

href="/forgot-password"

class="font-[Inter] font-semibold text-[15px] sm:text-[16px] text-[#31393B]"

>

Forgot password?

</a>


</div>





<!-- BUTTON -->

<button

type="submit"

class="w-full h-[48px] bg-[#2F7694] hover:bg-[#286b87] transition rounded-[8px] text-white font-[Inter] font-medium text-[16px] leading-[28px]"

>

Sign In

</button>



</div>


</form>



</div>


</div>


</div>









<!-- ================= SIGN UP ================= -->


<div

x-show="registerOpen"

x-transition

class="fixed inset-0 bg-black/40 flex items-center justify-center z-[100] px-4"

>



<div

@click.outside="registerOpen=false"

class="bg-white w-full max-w-[420px] rounded-[20px] p-6 sm:p-10 max-h-[90vh] overflow-y-auto"

>





<button

@click="registerOpen=false"

class="float-right text-2xl text-[#6C7275]"

>

×

</button>






<h2

class="text-center font-[Poppins] text-[26px] sm:text-[32px] font-medium text-[#141718] mt-5"

>

Sign Up

</h2>






<p

class="text-center text-[#6C7275] mt-3 mb-8"

>

Create your account

</p>







<input

type="text"

placeholder="Full Name"

class="w-full h-[48px] border border-[#E8ECEF] rounded-md px-4 mb-5"

>







<input

type="email"

placeholder="Email Address"

class="w-full h-[48px] border border-[#E8ECEF] rounded-md px-4 mb-5"

>







<input

type="password"

placeholder="Password"

class="w-full h-[48px] border border-[#E8ECEF] rounded-md px-4 mb-8"

>







<button

class="w-full bg-[#141718] text-white py-4 rounded-full"

>

Create Account

</button>







<p

class="text-center text-sm text-[#6C7275] mt-6"

>


Already have an account?


<button

@click="registerOpen=false; loginOpen=true"

class="underline text-[#141718]"

>

Sign In

</button>


</p>





</div>


</div>






</div>






<!-- ================= CART ================= -->

<div
class="relative"
x-data="{
    open:false,
    miniCart: {{ json_encode(array_values(session('cart', []))) }}
}"
>

<button

@click.prevent="open=!open"

class="relative cart-icon"

data-count="{{ count(session('cart', [])) }}"

>


<img

src="{{ asset('images/shopping bag.svg') }}"

alt="Cart"

class="w-[22px] h-[22px] sm:w-[24px] sm:h-[24px]"

>


<span

class="absolute -right-2 -top-2 w-[20px] h-[20px] rounded-full bg-[#31393B] text-white text-[12px] font-bold flex items-center justify-center"

x-text="cartCount"

>

</span>


</button>











<!-- MINI CART -->

<div

x-show="open"

@click.outside="open=false"

x-transition

class="fixed sm:absolute inset-x-4 sm:inset-x-auto top-[70px] sm:top-[45px] right-0 sm:right-0 w-auto sm:w-[360px] max-w-[400px] mx-auto sm:mx-0 bg-white rounded-[16px] shadow-2xl border border-[#E8ECEF] z-50 p-5 sm:p-6"

>


<h3 class="text-[20px] sm:text-[24px] font-medium text-[#31393B] mb-5 sm:mb-6">

Shopping Cart

</h3>



<template x-if="miniCart.length > 0">


<div>


<template x-for="product in miniCart" :key="product.id">


<div class="flex items-center gap-4 mb-4 border-b border-[#E8ECEF] pb-4">


<div class="w-[64px] h-[64px] sm:w-[72px] sm:h-[72px] bg-[#F3F5F7] rounded-[12px] flex items-center justify-center shrink-0">


<img

:src="'/images/' + product.image"

class="max-h-[48px] sm:max-h-[55px] object-contain"

>


</div>



<div class="flex-1 min-w-0">


<h4

class="text-sm font-medium text-[#31393B] truncate"

x-text="product.name">

</h4>



<p

class="text-sm text-[#6C7275]"

x-text="product.price + ' × ' + product.quantity">

</p>



<p

class="text-xs text-[#6C7275]"

x-text="'Color: ' + product.color">

</p>


</div>


</div>


</template>


</div>


</template>



<template x-if="miniCart.length === 0">

<p class="text-sm text-[#6C7275]">

Your cart is empty.

</p>

</template>



<a

href="{{ url('/cart') }}"

class="block text-center bg-[#31393B] text-white py-4 rounded-full mt-6 text-sm font-medium"

>

View Cart

</a>


<a

href="{{ url('/checkout') }}"

class="block text-center border border-[#31393B] text-[#31393B] py-4 rounded-full mt-3 text-sm font-medium"

>

Checkout

</a>


</div>






</div>







</nav>