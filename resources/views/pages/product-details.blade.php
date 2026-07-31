@extends('layouts.app')


@section('content')


<div 
class="bg-white"

x-data="{

    mainImage: '{{ $product->image }}',

    quantity: 1,

    selectedColor: 'Black'

}"
>


    <!-- ================= BREADCRUMB ================= -->


    <div class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 py-6 text-sm text-[#6C7275]">

        Home / Shop / {{ $product->name }}

    </div>







    <!-- ================= PRODUCT SECTION ================= -->


    <section class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 flex flex-col lg:flex-row gap-8 lg:gap-[48px] pb-[60px] lg:pb-[80px]">





        <!-- ================= IMAGE AREA ================= -->


        <div class="w-full lg:w-[488px] shrink-0">



            <!-- MAIN IMAGE -->


            <div class="bg-[#F3F5F7] rounded-[16px] w-full h-[280px] sm:h-[380px] lg:h-[488px] flex items-center justify-center">


                <img

                :src="'{{ asset('images') }}/' + mainImage"

                class="max-h-[220px] sm:max-h-[320px] lg:max-h-[400px] object-contain"

                alt="{{ $product->name }}"

                >


            </div>







            <!-- THUMBNAILS -->


            <div class="flex gap-3 sm:gap-4 mt-4 sm:mt-6 overflow-x-auto">


                @foreach(($product->images ?? [$product->image]) as $image)

                <div

                @click="mainImage='{{ $image }}'"

                class="w-[72px] h-[72px] sm:w-[96px] sm:h-[96px] shrink-0 rounded-lg bg-[#F3F5F7] flex items-center justify-center cursor-pointer hover:border hover:border-[#31393B]"

                >


                    <img

                    src="{{ asset('images/'.$image) }}"

                    class="max-h-[56px] sm:max-h-[75px] object-contain"

                    >


                </div>


                @endforeach


            </div>



        </div>









        <!-- ================= PRODUCT INFORMATION ================= -->


        <div class="flex-1 min-w-0 pt-0 lg:pt-2">






            <!-- RATING -->


            <div class="flex items-center gap-3">


                <div class="text-[#FFAB00] text-[16px] sm:text-[18px]">

                    ★★★★★

                </div>



                <span class="text-sm text-[#6C7275]">


                    {{ $product->rating }} ({{ $product->reviews }} Reviews)


                </span>


            </div>









            <!-- TITLE -->


            <h1 class="font-[Poppins] text-[24px] sm:text-[28px] lg:text-[32px] leading-[1.2] lg:leading-[40px] font-medium text-[#31393B] mt-4 sm:mt-5">


             {{ $product->name }}


            </h1>









            <!-- PRICE -->


            <div class="flex items-center gap-3 sm:gap-4 mt-4">


                <span class="text-[22px] sm:text-[26px] lg:text-[28px] font-semibold text-[#31393B]">

                    ${{ $product->price }}

                </span>





                <span class="text-[16px] sm:text-[18px] lg:text-[20px] text-[#6C7275] line-through">


                    ${{ $product->old_price }}


                </span>



            </div>









            <!-- DESCRIPTION -->


            <p class="text-[15px] sm:text-[16px] leading-[24px] sm:leading-[28px] text-[#6C7275] mt-5 sm:mt-6 max-w-full lg:max-w-[450px]">


                {{ $product->description }}

            </p>








            <hr class="my-6 sm:my-8">



            <!-- COLOR -->


            <h3 class="font-medium text-[#31393B] mb-4">

                Color:

                <span class="text-[#6C7275]" x-text="selectedColor"></span>

            </h3>




            <div class="flex gap-3">



                <!-- BLACK -->

                <button

                @click="selectedColor='Black'"

                :class="selectedColor==='Black' ? 'ring-2 ring-[#31393B]' : ''"

                class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-black">

                </button>





                <!-- GREY -->

                <button

                @click="selectedColor='Grey'"

                :class="selectedColor==='Grey' ? 'ring-2 ring-[#31393B]' : ''"

                class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-gray-300">

                </button>







                <!-- BEIGE -->

                <button

                @click="selectedColor='Beige'"

                :class="selectedColor==='Beige' ? 'ring-2 ring-[#31393B]' : ''"

                class="w-9 h-9 sm:w-10 sm:h-10 rounded-full bg-[#D8C3A5]">

                </button>



            </div>





            <!-- QUANTITY -->


            <div class="mt-6 sm:mt-8">


                <h3 class="font-medium text-[#31393B] mb-4">


                    Quantity


                </h3>





                <div class="flex items-center border border-[#31393B] rounded-[8px] h-[48px] sm:h-[52px] w-fit">



                    <button

                    @click="if(quantity > 1) quantity--"

                    class="px-4 sm:px-5 text-xl"

                    >

                        -

                    </button>





                    <span class="px-4 sm:px-5" x-text="quantity">

                        1

                    </span>





                    <button

                    @click="quantity++"

                    class="px-4 sm:px-5 text-xl"

                    >

                        +

                    </button>


                </div>


            </div>









            <!-- BUTTONS -->


            <div class="flex flex-col sm:flex-row gap-4 mt-6 sm:mt-8">



                <form

                id="addToCartForm"

                action="/add-to-cart/{{ $product->id }}"

                method="POST"

                class="w-full sm:w-auto"

                >


                @csrf


                <input

                type="hidden"

                name="quantity"

                x-bind:value="quantity"

                >


                <input

                type="hidden"

                name="color"

                x-bind:value="selectedColor"

                >



                <button

                type="submit"

                onclick="flyToCart(event,'{{ asset('images/'.$product->image) }}')"

                class="bg-[#31393B] text-white w-full sm:w-[280px] h-[48px] sm:h-[52px] rounded-[8px]"

                >

                Add to Cart

                </button>



                </form>







                <a

                href="{{ route('wishlist.add',$product->id) }}"

                class="w-full sm:w-auto sm:flex-1 h-[48px] sm:h-[52px] px-6 border border-[#141718] rounded-[8px] flex items-center justify-center gap-2 text-[#141718] font-medium"

                >

                <svg
                xmlns="http://www.w3.org/2000/svg"
                fill="none"
                viewBox="0 0 24 24"
                stroke-width="1.5"
                stroke="currentColor"
                class="w-5 h-5 shrink-0"
                >

                <path
                stroke-linecap="round"
                stroke-linejoin="round"
                d="M21 8.25c0-2.485-2.099-4.5-4.688-4.5-1.935 0-3.597 1.126-4.312 2.733C11.285 4.876 9.623 3.75 7.688 3.75 5.099 3.75 3 5.765 3 8.25c0 7.142 9 12 9 12s9-4.858 9-12Z"
                />

                </svg>


                Add To Wishlist


                </a>



            </div>







        </div>






    </section>









   <!-- ================= DETAILS TABS ================= -->

<section class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 lg:px-0 border-t pt-[36px] sm:pt-[48px] pb-[60px] sm:pb-[80px]"

x-data="{ tab:'details' }">





    <!-- TABS -->

    <div class="flex justify-start sm:justify-center gap-6 sm:gap-[40px] lg:gap-[80px] border-b mb-8 sm:mb-10 overflow-x-auto">



        <button

        @click="tab='details'"

        :class="tab==='details' ? 'border-b-2 border-[#31393B] text-[#31393B]' : 'text-[#6C7275]'"

        class="pb-4 sm:pb-5 font-medium whitespace-nowrap text-[14px] sm:text-[16px]">


            Product Details


        </button>







        <button

        @click="tab='information'"

        :class="tab==='information' ? 'border-b-2 border-[#31393B] text-[#31393B]' : 'text-[#6C7275]'"

        class="pb-4 sm:pb-5 font-medium whitespace-nowrap text-[14px] sm:text-[16px]">


            Additional Information


        </button>







        <button

        @click="tab='reviews'"

        :class="tab==='reviews' ? 'border-b-2 border-[#31393B] text-[#31393B]' : 'text-[#6C7275]'"

        class="pb-4 sm:pb-5 font-medium whitespace-nowrap text-[14px] sm:text-[16px]">


            Reviews


        </button>



    </div>









    <!-- PRODUCT DETAILS -->

    <div x-show="tab==='details'">


        <h2 class="text-[20px] sm:text-[24px] font-medium text-[#31393B] mb-5 sm:mb-6">


            Product Details


        </h2>



        <p class="text-[#6C7275] leading-[24px] sm:leading-[28px] max-w-full lg:max-w-[800px] text-[15px] sm:text-[16px]">


            {{ $product->description }}


        </p>


    </div>









    <!-- ADDITIONAL INFORMATION -->

    <div x-show="tab==='information'">



        <h2 class="text-[20px] sm:text-[24px] font-medium text-[#31393B] mb-5 sm:mb-6">


            Additional Information


        </h2>





        <div class="max-w-full lg:max-w-[600px]">



            <div class="flex justify-between border-b py-4">


                <span class="text-[#6C7275]">

                    Material

                </span>



                <span class="text-[#31393B] font-medium">

                    Premium Quality

                </span>


            </div>






            <div class="flex justify-between border-b py-4">


                <span class="text-[#6C7275]">

                    Dimensions

                </span>



                <span class="text-[#31393B] font-medium">

                    Standard Size

                </span>


            </div>






            <div class="flex justify-between border-b py-4">


                <span class="text-[#6C7275]">

                    Category

                </span>



                <span class="text-[#31393B] font-medium">

                    Furniture

                </span>


            </div>



        </div>



    </div>









    <!-- REVIEWS -->

    <div x-show="tab==='reviews'">



        <h2 class="text-[20px] sm:text-[24px] font-medium text-[#31393B] mb-5 sm:mb-6">


            Customer Reviews


        </h2>







        <div class="flex items-center gap-4 mb-8">


            <span class="text-[26px] sm:text-[32px] font-medium text-[#31393B]">


               {{ $product->reviews }}


            </span>



            <div>


                <div class="text-[#FFAB00] text-[18px] sm:text-[20px]">

                    ★★★★★

                </div>



                <p class="text-sm text-[#6C7275]">

                    Based on {{ $product['reviews'] }} reviews

                </p>


            </div>


        </div>








        <div class="border-t pt-6">



            <h3 class="font-medium text-[#31393B] mb-2">


                Customer Review


            </h3>




            <p class="text-[#6C7275] leading-[24px] sm:leading-[28px] text-[15px] sm:text-[16px]">


                This product has received positive feedback from customers for its quality, comfort and design.


            </p>



        </div>





    </div>







</section>







</div>

<script>

function flyToCart(event,image){


    let img = document.createElement('img');


    img.src = image;


    img.style.position = 'fixed';

    img.style.width = '90px';

    img.style.height = '90px';

    img.style.objectFit = 'contain';

    img.style.zIndex = '99999';

    img.style.pointerEvents = 'none';



    img.style.left = event.clientX - 45 + 'px';

    img.style.top = event.clientY - 45 + 'px';



    document.body.appendChild(img);



    let cart = document.querySelector('img[alt="Cart"]');



    if(!cart){

        console.log("Cart icon not found");

        img.remove();

        return;

    }



    let cartPosition = cart.getBoundingClientRect();



    img.animate(

    [

        {

            transform:'scale(1)',

            left:event.clientX - 45 + 'px',

            top:event.clientY - 45 + 'px',

            opacity:1

        },


        {

            transform:'scale(0.2)',

            left:cartPosition.left + 'px',

            top:cartPosition.top + 'px',

            opacity:0

        }


    ],

    {


        duration:700,

        easing:'cubic-bezier(.4,0,.2,1)'


    });



    setTimeout(()=>{

        img.remove();

    },700);



}

</script>
@endsection