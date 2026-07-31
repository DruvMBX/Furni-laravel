@extends('layouts.app')

@section('content')

<div class="bg-white">

<section class="flex justify-center pt-[40px] pb-[100px]">


<div class="w-[1120px]">


<!-- IMAGE -->

<div class="w-full h-[500px] rounded-[20px] overflow-hidden">

    <img

    src="{{ asset('storage/'.$blog->image) }}"

    class="w-full h-full object-cover"

    >

</div>





<!-- CONTENT -->


<div class="mt-[40px]">


<h1

class="font-[Poppins] font-medium text-[48px] leading-[56px] text-[#141718]"

>

{{ $blog->title }}

</h1>




<p

class="mt-[20px] text-[14px] text-[#6C7275]"

>

October 16, 2023

</p>





<div

class="mt-[40px] font-[Inter] text-[16px] leading-[28px] text-[#343839]"

>


{{ $blog->content }}


</div>



</div>

<br>

<!-- ================= YOU MIGHT ALSO LIKE ================= -->

<section class="mt-16 lg:mt-[100px]">

    <h2
        class="font-[Poppins] font-medium text-[26px] sm:text-[30px] lg:text-[34px] leading-[1.2] lg:leading-[38px] tracking-[-0.6px] text-[#31393B] mb-8 lg:mb-[40px]"
    >
        You might also like
    </h2>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6 lg:gap-[25px]">

        <a href="/blog/2" class="flex flex-col gap-4 lg:gap-[24px]">
            <div class="w-full h-[220px] sm:h-[280px] lg:h-[325px] rounded-[20px] overflow-hidden">
                <img
                    src="{{ asset('images/blog/blog2.jpg') }}"
                    class="w-full h-full object-cover"
                    alt="Inside a beautiful kitchen organization"
                >
            </div>
            <div class="flex flex-col gap-2 lg:gap-[8px]">
                <h3
                    class="font-[Poppins] font-medium text-[18px] lg:text-[20px] leading-[1.4] lg:leading-[28px] text-[#23262F]"
                >
                    Inside a beautiful kitchen organization
                </h3>
                <p
                    class="font-[Inter] text-[12px] leading-[20px] text-[#6C7275]"
                >
                    October 16, 2023
                </p>
            </div>
        </a>

        <a href="/blog/3" class="flex flex-col gap-4 lg:gap-[24px]">
            <div class="w-full h-[220px] sm:h-[280px] lg:h-[325px] rounded-[20px] overflow-hidden">
                <img
                    src="{{ asset('images/blog/blog3.jpg') }}"
                    class="w-full h-full object-cover"
                    alt="Decor your bedroom for your children"
                >
            </div>
            <div class="flex flex-col gap-2 lg:gap-[8px]">
                <h3
                    class="font-[Poppins] font-medium text-[18px] lg:text-[20px] leading-[1.4] lg:leading-[28px] text-[#23262F]"
                >
                    Decor your bedroom for your children
                </h3>
                <p
                    class="font-[Inter] text-[12px] leading-[20px] text-[#6C7275]"
                >
                    October 16, 2023
                </p>
            </div>
        </a>

        <a href="/blog/4" class="flex flex-col gap-4 lg:gap-[24px]">
            <div class="w-full h-[220px] sm:h-[280px] lg:h-[325px] rounded-[20px] overflow-hidden">
                <img
                    src="{{ asset('images/blog/blog4.jpg') }}"
                    class="w-full h-full object-cover"
                    alt="Modern texas home is beautiful and completely kid-friendly"
                >
            </div>
            <div class="flex flex-col gap-2 lg:gap-[8px]">
                <h3
                    class="font-[Poppins] font-medium text-[18px] lg:text-[20px] leading-[1.4] lg:leading-[28px] text-[#23262F]"
                >
                    Modern texas home is beautiful and completely kid-friendly
                </h3>
                <p
                    class="font-[Inter] text-[12px] leading-[20px] text-[#6C7275]"
                >
                    October 16, 2023
                </p>
            </div>
        </a>

    </div>

</section>


</div>




</section>




</div>






@endsection