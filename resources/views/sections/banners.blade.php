<!-- ================= PROMOTIONAL BANNERS SECTION ================= -->

<section class="bg-white py-10 lg:py-12">

    <div class="max-w-[1320px] mx-auto px-6">

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

            <!-- Banner 1 -->

            <div class="relative rounded-lg overflow-hidden h-60 sm:h-72">

                <img

                    src="{{ asset('images/background.jpeg') }}"

                    alt="Furniture Collection"

                    class="w-full h-full object-cover"

                >

                <div class="absolute inset-0 bg-black/40"></div>

                <div class="absolute inset-0 flex flex-col justify-center px-6 sm:px-8 text-white">

                    <p class="text-sm uppercase mb-2">

                        New Collection

                    </p>

                    <h2 class="text-2xl sm:text-3xl font-bold">

                        Upgrade Your Home

                    </h2>

                    <p class="mt-3 text-gray-200">

                        Modern furniture for every room.

                    </p>

                    <a href="{{ url('/shop') }}"

                       class="mt-5 bg-[#FA8232] w-fit px-6 py-3 rounded-md text-white">

                        Shop Now

                    </a>

                </div>

            </div>

            <!-- Banner 2 -->

            <div class="bg-[#1B6392] rounded-lg h-60 sm:h-72 p-6 sm:p-8 flex flex-col justify-center text-white">

                <p class="uppercase text-sm">

                    Special Offer

                </p>

                <h2 class="text-3xl sm:text-4xl font-bold mt-3">

                    Save up to 50%

                </h2>

                <p class="mt-3 text-gray-200">

                    Limited time deals available now.

                </p>

                <a href="{{ url('/shop') }}"

                   class="mt-6 bg-white text-[#1B6392] w-fit px-6 py-3 rounded-md font-semibold">

                    Explore Deals

                </a>

            </div>

        </div>

    </div>

</section>