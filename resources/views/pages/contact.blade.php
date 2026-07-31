@extends('layouts.app')


@section('content')


<div class="bg-white">


<div class="max-w-[1440px] mx-auto px-4 sm:px-6 md:px-10 lg:px-[160px] pt-[16px] pb-[60px] sm:pb-[80px] flex flex-col gap-[40px] sm:gap-[48px]">



<!-- ================= HEADER ================= -->


<section class="flex flex-col gap-[24px] sm:gap-[40px]">


<!-- Breadcrumb -->


<div class="flex items-center gap-[16px] text-[14px] font-medium text-[#605F5F]">


<a href="/">
Home
</a>


<span>
>
</span>


<span class="text-[#121212]">
Contact
</span>


</div>






<div class="flex flex-col gap-[16px] sm:gap-[24px]">


<h1

class="font-[Poppins] font-medium text-[32px] sm:text-[42px] lg:text-[54px] leading-[1.1] lg:leading-[58px] tracking-[-1px] text-[#141718] max-w-[834px]"

>


We believe in sustainable decor. We’re passionate about life at home.


</h1>





<p

class="font-[Inter] text-[15px] sm:text-[16px] leading-[24px] sm:leading-[26px] text-[#141718] max-w-[834px]"

>


Our features timeless furniture, with natural fabrics, curved lines, plenty of mirrors and classic design, which can be incorporated into any decor project. The pieces enchant for their sobriety, to last for generations, faithful to the shapes of each period, with a touch of the present.


</p>



</div>


</section>









<!-- ================= FEATURE ================= -->


<section class="flex flex-col lg:flex-row w-full">


<!-- IMAGE -->


<div class="w-full lg:w-[560px] h-[240px] sm:h-[320px] lg:h-[413px]">


<img

src="{{ asset('images/background.jpeg') }}"

class="w-full h-full object-cover rounded-t-[20px] lg:rounded-t-none lg:rounded-l-[20px]"

>


</div>






<!-- TEXT -->


<div

class="w-full lg:w-[559px] h-auto lg:h-[413px] bg-[#F3F5F7] flex flex-col justify-center px-6 py-10 sm:px-10 lg:pl-[72px] lg:pr-10 gap-[24px] rounded-b-[20px] lg:rounded-b-none lg:rounded-r-[20px]"

>


<div class="flex flex-col gap-[12px] sm:gap-[16px]">


<h2

class="font-[Poppins] font-medium text-[28px] sm:text-[34px] lg:text-[40px] leading-[1.15] lg:leading-[44px] tracking-[-0.4px] text-[#121212]"

>

Get inspired

</h2>





<p

class="font-[Inter] text-[15px] sm:text-[16px] leading-[24px] sm:leading-[26px] text-[#343839] w-full max-w-[452px]"

>

Phosfluorescently en premium users with a beautiful experience. Discover timeless furniture and create your perfect home environment with our modern designs.


</p>



</div>





<a

href="{{ url('/shop') }}"

class="flex items-center gap-2 border-b border-[#121212] text-[#121212] text-[16px] font-medium w-fit"

>

    Shop Now

    <svg width="20" height="20" viewBox="0 0 20 20">

        <path
        d="M4 10H16M11 5L16 10L11 15"
        stroke="#121212"
        stroke-width="1.5"
        fill="none"
        />

    </svg>

</a>


</div>



</section>









<!-- ================= CONTACT ================= -->


<section class="flex flex-col gap-[32px] sm:gap-[40px]">


<h2

class="text-center w-full font-[Poppins] font-medium text-[28px] sm:text-[34px] lg:text-[40px] leading-[1.15] lg:leading-[44px] tracking-[-0.4px] text-[#121212]"

>

Contact us


</h2>









<!-- CARDS -->


<div class="flex flex-col sm:flex-row gap-[16px] sm:gap-[24px]">


<div class="flex-1 h-auto sm:h-[156px] bg-[#F3F5F7] rounded-[20px] flex flex-col items-center justify-center gap-[16px] px-[32px] py-[24px] sm:py-0">


<img src="{{ asset('images/store 01.svg') }}" class="w-[32px] h-[32px]">


<div class="text-center">


<p class="uppercase text-[#6C7275] font-bold text-[14px] sm:text-[16px]">
Address
</p>


<p class="font-semibold text-[#141718] text-[15px] sm:text-[16px] leading-[22px] sm:leading-[26px]">
234 Hai Trieu, Ho Chi Minh City, Viet Nam
</p>


</div>


</div>






<div class="flex-1 h-auto sm:h-[156px] bg-[#F3F5F7] rounded-[20px] flex flex-col items-center justify-center gap-[16px] px-[32px] py-[24px] sm:py-0">


<img src="{{ asset('images/call.svg') }}" class="w-[32px] h-[32px]">


<div class="text-center">


<p class="uppercase text-[#6C7275] font-bold text-[14px] sm:text-[16px]">
Contact Us
</p>


<p class="font-semibold text-[#141718] text-[15px] sm:text-[16px] leading-[22px] sm:leading-[26px]">
+84 234 567 890
</p>


</div>


</div>







<div class="flex-1 h-auto sm:h-[156px] bg-[#F3F5F7] rounded-[20px] flex flex-col items-center justify-center gap-[16px] px-[32px] py-[24px] sm:py-0">


<img src="{{ asset('images/mail.svg') }}" class="w-[32px] h-[32px]">


<div class="text-center">


<p class="uppercase text-[#6C7275] font-bold text-[14px] sm:text-[16px]">
Email
</p>


<p class="font-semibold text-[#141718] text-[15px] sm:text-[16px] leading-[22px] sm:leading-[26px]">
hello@VisioCreate.com
</p>


</div>


</div>


</div>







@if(session('success'))

<div class="bg-green-100 text-green-700 p-4 rounded-lg">

{{ session('success') }}

</div>

@endif

<!-- FORM + MAP -->


<div class="flex flex-col lg:flex-row justify-between gap-[40px] lg:gap-[64px]">





<!-- FORM -->


<form 
action="{{ route('contact.store') }}"
method="POST"
class="w-full lg:w-[544px] flex flex-col gap-[24px]"
>

@csrf

<div>

<label class="uppercase text-[12px] font-bold text-[#6C7275]">
Full Name
</label>


<input

type="text"

name="name"

placeholder="Your name"

class="w-full h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] mt-[12px]"

>


</div>






<div>

<label class="uppercase text-[12px] font-bold text-[#6C7275]">
Email Address
</label>


<input

type="email"

name="email"

placeholder="Your email"

class="w-full h-[40px] border border-[#CBCBCB] rounded-[6px] px-[16px] mt-[12px]"

>


</div>







<div>


<label class="uppercase text-[12px] font-bold text-[#6C7275]">
Message
</label>


<textarea

name="message"

placeholder="Your message"

class="w-full h-[140px] border border-[#CBCBCB] rounded-[6px] p-[16px] mt-[12px]"

></textarea>


</div>





<button

class="w-full sm:w-[189px] h-[40px] bg-[#141718] text-white rounded-[8px]"

>

Send Message

</button>



</form>








<!-- ================= MAP ================= -->

<div class="relative w-full lg:w-[548px] h-[280px] sm:h-[340px] lg:h-[404px] rounded-[20px] overflow-hidden">


<iframe

src="https://www.google.com/maps?q=MetaBox%20Technology&output=embed"

width="100%"

height="100%"

style="border:0;"

allowfullscreen=""

loading="lazy"

referrerpolicy="no-referrer-when-downgrade"

>

</iframe>



</div>



</div>


</section>



</div>


</div>


@endsection