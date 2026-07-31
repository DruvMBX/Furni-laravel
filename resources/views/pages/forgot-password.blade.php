@extends('layouts.app')

@section('content')


    <!-- ================= FORGOT PASSWORD ================= -->

    <section class="max-w-[1120px] mx-auto py-[100px]">


        <div class="max-w-[456px] mx-auto">



            <!-- TITLE -->

            <div class="text-center mb-[40px]">


                <h1

                class="font-[Poppins] font-medium text-[40px] leading-[44px] tracking-[-0.4px] text-[#31393B]"

                >

                    Forgot Password

                </h1>




                <p

                class="mt-[16px] font-[Inter] text-[16px] leading-[26px] text-[#6C7275]"

                >

                    Enter your email address and we will send you a link to reset your password.

                </p>


            </div>





            <!-- FORM -->

            <form method="POST" action="{{ url('/forgot-password') }}" class="flex flex-col gap-[32px]">

            @csrf


            <!-- EMAIL -->

            <div class="border-b border-[#E8ECEF] pb-[8px]">

                <input

                type="email"

                name="email"

                placeholder="Your email address"

                class="w-full h-[32px] outline-none bg-transparent font-[Inter] text-[16px] leading-[26px] text-[#31393B] placeholder:text-[#6C7275]"

                required

                >

            </div>



            <!-- BUTTON -->

            <button

            type="submit"

            class="w-full h-[48px] bg-[#2F7694] hover:bg-[#286b87] transition rounded-[8px] text-white font-[Inter] font-medium text-[16px]"

            >

            Send Reset Link

            </button>


            </form>



        </div>


    </section>


@endsection