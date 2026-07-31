@extends('layouts.app')


@section('content')


    <!-- ================= LOGIN SECTION ================= -->

    <section class="max-w-[1120px] mx-auto px-4 sm:px-6 md:px-10 py-[48px] sm:py-[64px] lg:py-[80px]">


        <div class="w-full max-w-[400px] mx-auto">



            <!-- TITLE -->


            <div class="text-center mb-8 sm:mb-10">


                <h1 class="font-[Poppins] text-[30px] sm:text-[36px] lg:text-[40px] font-medium text-[#141718]">

                    Sign In

                </h1>


                <p class="mt-3 sm:mt-4 text-[15px] sm:text-[16px] text-[#6C7275]">

                    Welcome back! Please enter your details.

                </p>


            </div>


           @if ($errors->any())

            <div class="mb-5 text-red-500">

                @foreach ($errors->all() as $error)

                    <p>{{ $error }}</p>

                @endforeach

            </div>

            @endif



            @if(session('success'))

            <div class="mb-5 text-green-500">

                {{ session('success') }}

            </div>

            @endif







            <!-- FORM -->

            <form method="POST" action="{{ url('/login') }}">

            @csrf


            <div class="space-y-5 sm:space-y-6">





                <!-- EMAIL -->


                <div>


                    <label class="block text-xs font-bold uppercase text-[#6C7275] mb-3">

                        Email Address

                    </label>


                    <input

                    name="email"

                    type="email"

                    placeholder="Your email"

                    class="w-full h-[48px] border border-[#6C7275] rounded-md px-4 outline-none"

                    >

                </div>








                <!-- PASSWORD -->


                <div>


                    <label class="block text-xs font-bold uppercase text-[#6C7275] mb-3">

                        Password

                    </label>


                   <input

                    name="password"

                    type="password"

                    placeholder="Your password"

                    class="w-full h-[48px] border border-[#6C7275] rounded-md px-4 outline-none"

                    >


                </div>









                <!-- REMEMBER + FORGOT -->


                <div class="flex flex-col sm:flex-row gap-3 sm:gap-0 justify-between sm:items-center">


                    <label class="flex items-center gap-2 text-sm text-[#6C7275]">


                        <input type="checkbox">


                        Remember me


                    </label>





                    <a 
                    href="{{ url('/forgot-password') }}"
                    class="text-sm text-[#141718] underline"
                    >
                        Forgot password?
                    </a>


                </div>









                <!-- BUTTON -->


               <button
                type="submit"
                onclick="alert('button clicked')"
                class="w-full bg-[#141718] text-white py-4 rounded-full font-medium"
                >
                Sign In
                </button>




                <!-- REGISTER -->


                <p class="text-center text-sm text-[#6C7275] mt-8">


                    Don't have an account?


                    <a href="#"

                    class="text-[#141718] underline font-medium">


                        Sign Up


                    </a>


                                        </p>

                                        <a href="{{ route('google.login') }}"
                        class="flex items-center justify-center gap-3 w-full border rounded-lg py-3">

                        <img 
                        src="https://www.google.com/favicon.ico"
                        class="w-5"
                        >

                        Continue with Google

                    </a>





            </div>



        </form>

        </div>



    </section>


@endsection