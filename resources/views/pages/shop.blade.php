@extends('layouts.app')


@section('content')


<div class="bg-white">



   <!-- ================= SHOP PAGE HEADER ================= -->


<section class="px-4 sm:px-6 md:px-10 lg:px-[160px]">


    <div class="relative w-full max-w-[1120px] mx-auto h-[220px] sm:h-[300px] lg:h-[392px] rounded-[16px] lg:rounded-[20px] overflow-hidden">


        <!-- BACKGROUND IMAGE -->


        <img

        src="{{ asset('images/shop-background.jpg') }}"

        class="absolute inset-0 w-full h-full object-cover"

        >





        <!-- GRADIENT OVERLAY -->


        <div class="absolute inset-0 bg-gradient-to-b from-transparent via-[#F3F5F7]/60 to-[#F3F5F7]/20">

        </div>








        <!-- HEADER CONTENT -->


        <div class="absolute inset-0 flex flex-col items-center justify-center gap-3 sm:gap-6 px-4 text-center">





            <!-- TITLE -->


            <h1 class="font-[Poppins] font-medium text-[32px] sm:text-[42px] lg:text-[54px] leading-[1.1] tracking-[-1px] text-black">


                Shop


            </h1>


            <!-- DESCRIPTION -->


            <p class="font-[Inter] text-[15px] sm:text-[18px] lg:text-[20px] leading-[24px] sm:leading-[28px] lg:leading-[32px] text-center text-[#121212]">


                Let’s design the place you always imagined.


            </p>






        </div>






    </div>



</section>







    <!-- ================= TITLE ================= -->

    <div class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 pb-8 sm:pb-12 pt-8 sm:pt-0">

        <h1 class="text-[28px] sm:text-[34px] lg:text-[40px] leading-[1.2] lg:leading-[48px] font-medium text-[#31393B]">

            Filters

        </h1>

    </div>









    <!-- ================= SHOP CONTENT ================= -->


    <section class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 flex flex-col lg:flex-row gap-8 lg:gap-[48px] pb-[60px] lg:pb-[80px]">







        <!-- ================= FILTER ================= -->


        <aside class="w-full lg:w-[240px] shrink-0" x-data="{ filtersOpen: false }">



            <!-- MOBILE FILTER TOGGLE -->


            <button

            type="button"

            @click="filtersOpen = !filtersOpen"

            class="lg:hidden w-full flex items-center justify-between border border-[#E8ECEF] rounded-[8px] px-4 py-3 mb-6"

            >

                <span class="text-[16px] font-medium text-[#31393B]">Filters</span>

                <span class="text-[18px] text-[#31393B]" x-text="filtersOpen ? '−' : '+'"></span>

            </button>



            <div :class="filtersOpen ? 'block' : 'hidden'" class="lg:block">



            <h2 class="text-[18px] font-medium text-[#31393B] mb-6">

                Categories

            </h2>





            <div class="flex flex-wrap lg:flex-col gap-x-4 gap-y-3 lg:gap-y-4 lg:space-y-0 text-[14px] text-[#6C7275]">


                <a href="/shop"

                class="block text-[#31393B] font-medium">

                    All Products

                </a>


                <a href="/shop?category=Furniture"

                class="block">

                    Furniture

                </a>


                <a href="/shop?category=Living Room"

                class="block">

                    Living Room

                </a>


                <a href="/shop?category=Bedroom"

                class="block">

                    Bedroom

                </a>


                <a href="/shop?category=Lighting"

                class="block">

                    Lighting

                </a>


                <a href="/shop?category=Electronics"

                class="block">

                    Electronics

                </a>


            </div>








            <hr class="my-8">







            <h2 class="text-[18px] font-medium text-[#31393B] mb-6">

    Price

</h2>



            <form action="/shop" method="GET">


                <input type="hidden" name="category" value="{{ request('category') }}">

                <input type="hidden" name="color" value="{{ request('color') }}">

                <input type="hidden" name="sort" value="{{ request('sort') }}">



                <div class="flex justify-between text-sm text-[#6C7275] mb-3">

                    <span>

                        Price

                    </span>


                    <span>

                        ${{ request('price') ?? '1000' }}

                    </span>


                </div>





                <input 


                type="range"


                name="price"


                min="0"


                max="1000"


                value="{{ request('price') ?? 1000 }}"


                class="w-full accent-[#31393B]"


                onchange="this.form.submit()"


                >



            </form>








            <hr class="my-8">







            <h2 class="text-[18px] font-medium text-[#31393B] mb-6">

                Color

            </h2>






            <div class="flex gap-4">


                <a href="/shop?color=black"

                class="w-7 h-7 rounded-full bg-black">

                </a>



                <a href="/shop?color=grey"

                class="w-7 h-7 rounded-full bg-gray-300">

                </a>



                <a href="/shop?color=beige"

                class="w-7 h-7 rounded-full bg-[#D8C3A5]">

                </a>



                <a href="/shop?color=white"

                class="w-7 h-7 rounded-full bg-white border">

                </a>


            </div>



            </div>






        </aside>













        <!-- ================= PRODUCTS ================= -->



        <div class="flex-1 min-w-0">






            <!-- ================= PRODUCTS TOP BAR ================= -->


<div class="flex flex-col sm:flex-row gap-4 sm:gap-0 justify-between sm:items-center mb-[24px] sm:mb-[32px]">





    <!-- PRODUCT COUNT -->


    <p class="text-[14px] text-[#6C7275]">


        {{ count($products) }} Products


    </p>








    <!-- SORT DROPDOWN -->


        <form action="/shop" method="GET">


            <input type="hidden" name="category" value="{{ request('category') }}">

            <input type="hidden" name="color" value="{{ request('color') }}">

            <input type="hidden" name="price" value="{{ request('price') }}">



            <select


            name="sort"


            onchange="this.form.submit()"


            class="w-full sm:w-[256px] h-[48px] border border-[#E8ECEF] rounded-[8px] px-[16px] text-[14px] text-[#31393B] bg-white"

            >



                <option value="latest">


                    Sort by Latest


                </option>




                <option value="low" {{ request('sort') == 'low' ? 'selected' : '' }}>


                    Price Low to High


                </option>





                <option value="high" {{ request('sort') == 'high' ? 'selected' : '' }}>


                    Price High to Low


                </option>




            </select>



        </form>






    </div>









            <!-- PRODUCT GRID -->


           <!-- ================= PRODUCT GRID ================= -->


            <div class="grid grid-cols-2 md:grid-cols-3 gap-x-[16px] sm:gap-x-[24px] gap-y-[24px] sm:gap-y-[48px]">



            @foreach($products as $product)



            <a href="{{ url('/product/'.$product->id) }}">



                <div class="group">





                    <!-- PRODUCT IMAGE -->


                    <div class="relative w-full h-[180px] sm:h-[260px] lg:h-[349px] bg-[#F3F5F7] rounded-[8px] flex items-center justify-center overflow-hidden">





                       @if($product->id == 1)


                        <span

                        class="absolute top-[10px] left-[10px] sm:top-[16px] sm:left-[16px] bg-[#377DFF] text-white text-[11px] sm:text-[14px] font-medium px-[10px] sm:px-[14px] py-[3px] sm:py-[4px] rounded-[4px]">


                            NEW


                        </span>


                        @endif







                        <!-- IMAGE -->


                        <img

                        src="{{ asset('images/'.$product->image) }}"

                        alt="{{ $product->name }}"

                        class="max-h-[140px] sm:max-h-[210px] lg:max-h-[280px] object-contain transition duration-300 group-hover:scale-105"

                        >






                        





                    </div>








                    <!-- PRODUCT DETAILS -->


                    <div class="mt-[10px] sm:mt-[16px]">





                        <!-- RATING -->


                        <div class="flex items-center gap-[4px] text-[#FFAB00] text-[12px] sm:text-[14px]">


                            ★★★★★


                        </div>








                        <!-- NAME -->


                        <h3 class="mt-[6px] sm:mt-[8px] text-[13px] sm:text-[16px] leading-[18px] sm:leading-[24px] font-medium text-[#31393B]">


                           {{ $product->name }}


                        </h3>








                        <!-- PRICE -->


                        <div class="flex items-center gap-[6px] sm:gap-[8px] mt-[6px] sm:mt-[8px]">



                            <span class="text-[13px] sm:text-[16px] font-semibold text-[#31393B]">


                                ${{ number_format($product->price,2) }}

                            </span>





                            @if($product->old_price)


                            <span class="text-[12px] sm:text-[14px] text-[#6C7275] line-through">


                                ${{ number_format($product->old_price,2) }}


                            </span>


                            @endif




                        </div>






                    </div>







                </div>





            </a>





            @endforeach





            </div>






        </div>






    </section>






</div>



@endsection