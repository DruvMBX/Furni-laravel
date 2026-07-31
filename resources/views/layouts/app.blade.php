<!DOCTYPE html>
<html lang="en">


<head>


    <meta charset="UTF-8">


    <meta name="viewport" content="width=device-width, initial-scale=1.0">


    <title>
        @yield('title','E-Commerce')
    </title>


    @vite(['resources/css/app.css','resources/js/app.js'])


</head>



<body class="bg-white text-gray-900">



    <!-- ================= NOTIFICATION BAR ================= -->

    @include('partials.topbar')




    <!-- ================= NAVBAR ================= -->

    @include('partials.header')







    <!-- ================= PAGE CONTENT ================= -->


    <main>

        @yield('content')

    </main>







    <!-- ================= FOOTER ================= -->


    @include('partials.footer')








    <!-- Alpine JS -->

    <script src="//unpkg.com/alpinejs" defer></script>








    <!-- ================= FLYING CART IMAGE ================= -->


    <div 

        id="fly-image"

        class="fixed hidden z-[999] w-[80px] h-[80px] bg-[#F3F5F7] rounded-lg items-center justify-center pointer-events-none"

    >


        <img

            id="fly-product-image"

            class="max-h-[60px] object-contain"

        >


    </div>








<script>


function flyToCart(image, formId){



    let fly = document.getElementById('fly-image');


    let productImage = document.getElementById('fly-product-image');



    productImage.src = image;



    fly.classList.remove('hidden');

    fly.classList.add('flex');





    let button = event.currentTarget;


    let start = button.getBoundingClientRect();




    fly.style.left = start.left + "px";

    fly.style.top = start.top + "px";







    let cart = document.querySelector('.cart-icon');




    if(cart){



        let cartPosition = cart.getBoundingClientRect();





        fly.animate(



        [


            {


                left:start.left + "px",

                top:start.top + "px",

                transform:"scale(1)"


            },



            {


                left:cartPosition.left + "px",

                top:cartPosition.top + "px",

                transform:"scale(0.2)"


            }


        ],



        {


            duration:800,

            easing:"ease-in-out"


        }



        );



    }








    setTimeout(()=>{


        fly.classList.add('hidden');


        document.getElementById(formId).submit();



    },800);



}



</script>







<script>


function addToWishlist(id){



    fetch('/wishlist/add/' + id)



    .then(response => response.json())


    .then(data => {


        alert(data.message);


    });



}



</script>





</body>


</html>