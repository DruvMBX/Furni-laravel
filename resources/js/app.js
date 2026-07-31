import './bootstrap';


import Alpine from 'alpinejs';


window.Alpine = Alpine;


Alpine.start();



// ================= FLYING CART =================

window.flyToCart = function(event, image, formId){


    let fly = document.getElementById('fly-image');

    let productImage = document.getElementById('fly-product-image');


    if(!fly || !productImage){

        document.getElementById(formId).submit();

        return;

    }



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

                    left: start.left + "px",

                    top: start.top + "px",

                    transform:"scale(1)"

                },


                {

                    left: cartPosition.left + "px",

                    top: cartPosition.top + "px",

                    transform:"scale(0.2)"

                }

            ],

            {

                duration:1200,

                easing:"ease-in-out"

            }

        );


    }




    setTimeout(()=>{


        fly.classList.add('hidden');



        fetch(window.location.href, {

            method:"POST",

            headers:{

                "X-CSRF-TOKEN":

                document.querySelector('meta[name="csrf-token"]').content,

                "Accept":"application/json"

            }

        })

        .then(response=>response.json())

        .then(data=>{


            if(data.cartCount){


                window.dispatchEvent(

                    new CustomEvent('cart-updated',{

                        detail:{

                            count:data.cartCount

                        }

                    })

                );


                document.querySelector('.cart-icon').dataset.count = data.cartCount;


            }


        });



        document.getElementById(formId).submit();



    },1200);


};