<!-- ================= NEW ARRIVALS SECTION ================= -->

<section class="bg-white pt-10 lg:pt-12">


    <div class="max-w-[1440px] mx-auto px-6 sm:px-10 lg:pl-[160px] lg:pr-6">



        <!-- ================= HEADER ================= -->


        <div class="flex flex-col sm:flex-row sm:items-end items-start justify-between gap-4 w-full lg:w-[1120px] mb-8 lg:mb-12">


            <h2 class="font-medium text-[28px] sm:text-[34px] lg:text-[40px] leading-[1.15] lg:leading-[44px] tracking-[-0.4px] text-black">

                New Arrivals

            </h2>



            <a href="{{ url('/shop') }}"
               class="flex items-center gap-1 text-[16px] font-medium text-[#31393B] border-b border-[#31393B] pb-1">


                Get started


                <span>

                    →

                </span>


            </a>


        </div>







        <!-- ================= PRODUCTS DATA ================= -->


        @php

        $products = [

            [
                'id' => 4,
                'image'=>'loveseat sofa.jpg',
                'name'=>'Loveseat Sofa',
                'price'=>'$199.00',
                'old'=>'$400.00'
            ],

            [
                'id' => 7,
                'image'=>'LAMP.jpg',
                'name'=>'Table Lamp',
                'price'=>'$24.99',
                'old'=>''
            ],

            [
                'id' => 2,
                'image'=>'table lamp (2).jpg',
                'name'=>'Beige Table Lamp',
                'price'=>'$24.99',
                'old'=>''
            ],

            [
                'id' => 8,
                'image'=>'bamboo basket.jpg',
                'name'=>'Bamboo Basket',
                'price'=>'$24.99',
                'old'=>''
            ],

            [
                'id' => 6,
                'image'=>'Toaster1.png',
                'name'=>'Toaster',
                'price'=>'$224.99',
                'old'=>''
            ],

            [
                'id' => 5,
                'image'=>'luxury sofa.jpg',
                'name'=>'Luxury Sofa',
                'price'=>'$899.00',
                'old'=>''
            ],

        ];

        @endphp







        <!-- ================= CAROUSEL ================= -->


        <div

            x-data="{

                position:0,


                next(){


                    if(this.position > -286 * ({{ count($products) }} - 4)){


                        this.position -= 286;


                    }


                },



                prev(){


                    if(this.position < 0){


                        this.position += 286;


                    }


                }


            }"


            class="relative w-full lg:w-[1120px]"

        >







            <!-- LEFT ARROW -->


            <button

                @click="prev()"

                class="hidden lg:flex absolute -left-14 top-[150px] z-20 w-10 h-10 rounded-full bg-white shadow items-center justify-center text-xl"

            >

                ←

            </button>









            <!-- PRODUCT WINDOW -->


            <div class="overflow-x-auto lg:overflow-hidden w-full">


                <div

                    class="flex gap-6 transition-transform duration-500"

                    :style="`transform: translateX(${position}px)`"

                >







                @foreach($products as $product)



                <!-- ================= PRODUCT CARD ================= -->


                <div

                    class="min-w-[220px] sm:min-w-[262px] h-[380px] sm:h-[433px] group"

                >






                    <!-- IMAGE -->


                    <div

                        class="relative w-[220px] sm:w-[262px] h-[300px] sm:h-[349px] rounded-[20px] overflow-hidden bg-[#F3F5F7]"

                    >




                        <!-- PRODUCT PAGE LINK -->


                        <a href="{{ url('/product/'.$product['id']) }}">


                            <img

                                src="{{ asset('images/'.$product['image']) }}"

                                alt="{{ $product['name'] }}"

                                class="w-full h-full object-cover transition duration-300 group-hover:scale-105"

                            >


                        </a>









                        <!-- BADGE -->


                        <div class="absolute top-4 left-4">


                            <span

                                class="bg-white px-4 py-1 rounded text-[16px] font-bold text-[#31393B]"

                            >

                                New

                            </span>


                        </div>









                        <!-- HEART -->


                        <button

                            type="button"

                            class="absolute top-4 right-4 w-8 h-8 bg-white rounded-full flex items-center justify-center shadow"

                        >

                            ♡

                        </button>









                        <!-- ADD TO CART -->


                        <form

                            action="{{ url('/add-to-cart/'.$product['id']) }}"

                            method="POST"

                        >

                            @csrf


                            <button

                                type="submit"

                                class="absolute bottom-4 left-4 right-4 h-[46px] rounded-lg bg-[#141718] text-white font-medium opacity-0 group-hover:opacity-100 transition"

                            >

                                Add to cart


                            </button>


                        </form>





                    </div>









                    <!-- PRODUCT DETAILS -->


                    <a href="{{ url('/product/'.$product['id']) }}">


                        <div class="mt-3">







                            <!-- STARS -->


                            <div class="text-yellow-400 text-sm mb-1">

                                ★★★★★

                            </div>








                            <!-- NAME -->


                            <h3

                                class="text-[16px] font-semibold leading-[26px] text-[#31393B]"

                            >

                                {{ $product['name'] }}

                            </h3>








                            <!-- PRICE -->


                            <div class="flex gap-3 mt-1">


                                <span

                                    class="text-[14px] font-semibold text-[#31393B]"

                                >

                                    {{ $product['price'] }}

                                </span>





                                @if($product['old'])


                                <span

                                    class="text-[14px] text-[#6C7275] line-through"

                                >

                                    {{ $product['old'] }}

                                </span>


                                @endif



                            </div>





                        </div>


                    </a>





                </div>





                @endforeach







                </div>


            </div>









            <!-- RIGHT ARROW -->


            <button

                @click="next()"

                class="hidden lg:flex absolute -right-14 top-[150px] z-20 w-10 h-10 rounded-full bg-white shadow items-center justify-center text-xl"

            >

                →

            </button>






        </div>









        <!-- ================= PAGINATION BAR ================= -->


        <div

            class="w-full lg:w-[1120px] h-[4px] bg-[#E8ECEF] rounded-full mt-8 lg:mt-12 overflow-hidden"

        >


            <div

                class="w-[74.5%] h-full bg-[#343839] rounded-full"

            ></div>


        </div>







    </div>



</section>