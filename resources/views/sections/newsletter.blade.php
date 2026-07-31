<!-- ================= NEWSLETTER SECTION ================= -->

<section class="bg-[#1B6392] py-12">


    <div class="max-w-[1320px] mx-auto px-6">


        <div class="text-center text-white">


            @if(session('success'))

                <div class="mb-6 bg-white text-green-600 px-6 py-3 rounded-lg inline-block font-semibold">

                    {{ session('success') }}

                </div>

            @endif



            <h2 class="text-3xl font-bold">

                Subscribe to our newsletter

            </h2>



            <p class="mt-3 text-gray-200">

                Get updates about new products, special offers and discounts.

            </p>





            <form 
                method="POST" 
                action="{{ route('subscribe') }}" 
                class="mt-8 flex max-w-[600px] mx-auto bg-white rounded-lg overflow-hidden shadow"
            >

                @csrf


                <input

                    type="email"

                    name="email"

                    placeholder="Enter your email address"

                    class="flex-1 px-6 py-4 text-gray-700 placeholder-[#77878F] focus:outline-none"

                    required

                >



                <button

                    type="submit"

                    class="bg-[#FA8232] text-white px-8 font-semibold hover:bg-[#e86f20]"

                >

                    Subscribe

                </button>



            </form>



        </div>


    </div>


</section>