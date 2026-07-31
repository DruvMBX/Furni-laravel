@extends('layouts.app')

@section('content')

<div class="bg-white">

<section class="flex flex-col items-center pt-[24px] pb-[60px] sm:pb-[100px] px-4 sm:px-6 md:px-10">

    <div class="w-full max-w-[1120px]">

        <!-- ================= TITLE + FILTER ================= -->

<div class="flex justify-between items-center h-auto sm:h-[40px] mb-[24px] sm:mb-[40px]">


    <h1 class="font-[Poppins] font-medium text-[26px] sm:text-[30px] lg:text-[34px] leading-[1.15] lg:leading-[38px] tracking-[-0.6px] text-[#31393B]">
        Blog
    </h1>



    <!-- CATEGORY DROPDOWN -->

    <div 
    x-data="{open:false}"
    class="relative">


        <button

        @click="open=!open"

        class="flex items-center gap-2 text-[14px] sm:text-[16px] font-semibold text-[#121212]"

        >

            Categories


            <svg width="20" height="20" viewBox="0 0 20 20">

                <path

                d="M5 7L10 12L15 7"

                stroke="#121212"

                stroke-width="1.5"

                fill="none"

                />

            </svg>


        </button>





        <div

        x-show="open"

        @click.outside="open=false"

        x-transition

        class="absolute right-0 top-[45px] bg-white border rounded-lg shadow-lg p-4 z-50 w-[180px]"

        >


            <a href="/blog"

            class="block py-2 text-[14px]">

                All

            </a>



            @php

                $categories = $blogs->pluck('category')->unique();

            @endphp



            @foreach($categories as $category)


                <a

                href="{{ url('/blog?category='.$category) }}"

                class="block py-2 text-[14px]"

                >

                    {{ $category }}

                </a>


            @endforeach



        </div>


    </div>


</div>

        <!-- ================= BLOG GRID ================= -->

        @if($blogs->count())

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-x-[16px] sm:gap-x-[25px] gap-y-[28px] sm:gap-y-[40px]">

                @foreach($blogs as $blog)

                    <a href="{{ url('/blog/'.$blog->id) }}"
                       class="flex flex-col gap-[16px] sm:gap-[24px]">

                        <div class="w-full aspect-[357/325] rounded-[16px] sm:rounded-[20px] overflow-hidden">

                            @if($blog->image)

                                <img
                                    src="{{ asset('storage/'.$blog->image) }}"
                                    class="w-full h-full object-cover"
                                    alt="{{ $blog->title }}">

                            @else

                                <img
                                    src="{{ asset('images/blog/blog1.jpg') }}"
                                    class="w-full h-full object-cover"
                                    alt="{{ $blog->title }}">

                            @endif

                        </div>

                        <div class="flex flex-col gap-[6px] sm:gap-[8px]">

                            <h2
                                class="font-[Poppins] font-medium text-[17px] sm:text-[20px] leading-[24px] sm:leading-[28px] text-[#23262F]">

                                {{ $blog->title }}

                            </h2>

                            <p
                                class="font-[Inter] text-[12px] leading-[20px] text-[#6C7275]">

                                {{ $blog->created_at->format('F d, Y') }}

                            </p>

                        </div>

                    </a>

                @endforeach

            </div>

        @else

            <div class="text-center py-20">

                <h2 class="text-2xl font-semibold text-gray-700">
                    No blog posts found.
                </h2>

            </div>

        @endif

    </div>

</section>

</div>

@endsection