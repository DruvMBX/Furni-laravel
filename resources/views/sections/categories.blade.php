<!-- ================= CATEGORY SECTION ================= -->

<section class="bg-white">

    <div class="w-full px-6 sm:px-10 lg:px-[160px] py-10 lg:py-16">

        <div class="flex flex-col lg:flex-row gap-6 justify-center">

            <!-- ================= LIVING ROOM ================= -->

            <div class="relative w-full lg:w-[548px] h-[420px] sm:h-[520px] lg:h-[664px] rounded-[20px] overflow-hidden bg-[#F3F5F7]">

                <img
                    src="{{ asset('images/Livingroom.png') }}"
                    alt="Living Room"
                    class="w-full h-full object-contain"
                >

                <div class="absolute inset-0 flex flex-col items-start justify-start p-6 sm:p-8 lg:p-12 pointer-events-none">

                    <h2 class="font-medium text-[24px] sm:text-[28px] lg:text-[34px] leading-[1.15] tracking-[-0.6px] text-[#31393B]">
                        Living Room
                    </h2>

                    
                    <a href="{{ url('/shop') }}"
                        class="pointer-events-auto mt-3 inline-flex items-center gap-1 text-[16px] leading-7 font-medium text-[#31393B] border-b border-[#31393B]"
                    >
                        Shop Now →
                    </a>

                </div>

            </div>

            <!-- ================= RIGHT SIDE ================= -->

            <div class="w-full lg:w-[548px] flex flex-col gap-6">

                <!-- ================= BEDROOM ================= -->

                <div class="relative w-full h-[240px] sm:h-[280px] lg:h-[319px] rounded-[20px] overflow-hidden bg-[#F3F5F7]">

                    <img
                        src="{{ asset('images/bedroom.png') }}"
                        alt="Bedroom"
                        class="absolute right-[-40px] top-0 w-[130%] sm:w-[600px] lg:w-[620px] h-full object-contain"
                    >

                    <div class="absolute left-6 sm:left-8 bottom-6 sm:bottom-10">

                        <h2 class="font-medium text-[24px] sm:text-[28px] lg:text-[34px] leading-[1.15] tracking-[-0.6px] text-[#31393B]">
                            Bedroom
                        </h2>

                        
                    <a href="{{ url('/shop') }}"
                        class="pointer-events-auto mt-3 inline-flex items-center gap-1 text-[16px] leading-7 font-medium text-[#31393B] border-b border-[#31393B]"
                    >
                        Shop Now →
                    </a>

                    </div>

                </div>

                <!-- ================= KITCHEN ================= -->

                <div class="relative w-full h-[260px] sm:h-[320px] lg:h-[360px] rounded-[20px] overflow-hidden bg-[#F3F5F7]">

                    <img
                        src="{{ asset('images/Toaster1.png') }}"
                        alt="Kitchen"
                        class="absolute right-[-30px] sm:right-[-60px] top-0 h-full w-[130%] sm:w-[600px] lg:w-[620px] object-cover object-center"
                    >

                    <!-- LIGHT OVERLAY -->
                    <div class="absolute inset-0 bg-white/10"></div>

                    <!-- TEXT -->
                    <div class="absolute left-6 sm:left-8 bottom-6 sm:bottom-[45px] z-10">

                        <h2 class="font-medium text-[24px] sm:text-[28px] lg:text-[34px] leading-[1.15] tracking-[-0.6px] text-[#31393B]">
                            Kitchen
                        </h2>

                        
                    <a href="{{ url('/shop') }}"
                        class="pointer-events-auto mt-3 inline-flex items-center gap-1 text-[16px] leading-7 font-medium text-[#31393B] border-b border-[#31393B]"
                    >
                        Shop Now →
                    </a>
                    </div>

                </div>

            </div>

        </div>

    </div>

</section>