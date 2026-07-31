<!DOCTYPE html>
<html lang="en">

<head>

    <meta charset="UTF-8">

    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>
        @yield('title','Admin Panel')
    </title>


    @vite(['resources/css/app.css','resources/js/app.js'])


</head>


<body class="bg-[#F8F9FB] text-[#141718]">



<div class="min-h-screen flex" x-data="{ sidebarOpen: false }">



    <!-- ================= MOBILE TOP BAR (sidebar toggle) ================= -->


    <div class="lg:hidden fixed top-0 left-0 right-0 h-[64px] bg-[#141718] text-white flex items-center justify-between px-4 z-[60]">


        <button
        @click="sidebarOpen = true"
        class="w-[40px] h-[40px] flex items-center justify-center"
        aria-label="Open menu"
        >

            <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5M3.75 17.25h16.5" />
            </svg>

        </button>


        <h1 class="text-lg font-semibold tracking-wide">

            FURNI Admin

        </h1>


        <div class="w-[40px]"></div>


    </div>





    <!-- ================= MOBILE OVERLAY ================= -->


    <div

    x-show="sidebarOpen"

    x-transition.opacity

    @click="sidebarOpen = false"

    class="lg:hidden fixed inset-0 bg-black/50 z-[70]"

    style="display: none;"

    ></div>





    <!-- ================= SIDEBAR ================= -->


    <aside

    :class="sidebarOpen ? 'translate-x-0' : '-translate-x-full lg:translate-x-0'"

    class="w-[250px] bg-[#141718] text-white min-h-screen fixed top-0 left-0 z-[80] transition-transform duration-300 ease-in-out lg:translate-x-0"

    >


        <div class="px-6 py-8 flex items-center justify-between">


            <h1 class="text-2xl font-semibold tracking-wide">

                FURNI Admin

            </h1>


            <button
            @click="sidebarOpen = false"
            class="lg:hidden w-[32px] h-[32px] flex items-center justify-center text-white/80"
            aria-label="Close menu"
            >

                <span class="text-2xl leading-none">×</span>

            </button>


        </div>





        <nav class="px-4 space-y-2">



            <a href="/admin"

            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">

                Dashboard

            </a>





            <a href="/admin/products"

            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">

                Products

            </a>





            <a href="/admin/orders"

            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">

                Orders

            </a>





            <a href="/admin/users"

            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">

                Users

            </a>

            <a href="{{ route('admin.messages') }}"

            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">

                Messages

            </a>

             <a href="{{ route('admin.newsletter.index') }}"

             class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">


                Newsletter

            </a>

            <a 
            href="/admin/blogs"
            class="flex items-center gap-3 px-4 py-3 rounded-lg hover:bg-white/10">
            

                    Blogs

            </a>








            <form method="POST" action="/logout" class="mt-8">

                @csrf


                <button

                class="w-full text-left px-4 py-3 rounded-lg hover:bg-white/10">

                    Logout

                </button>


            </form>



        </nav>


    </aside>







    <!-- ================= MAIN AREA ================= -->


    <main class="lg:ml-[250px] flex-1 pt-[64px] lg:pt-0 w-full min-w-0">





        <!-- TOP BAR -->


        <header class="hidden lg:flex bg-white border-b px-8 py-5 justify-between items-center">


            <h2 class="text-xl font-medium">

                @yield('page-title','Dashboard')

            </h2>


            <div class="text-sm text-gray-500">


                {{ auth()->user()->name ?? 'Admin' }}


            </div>


        </header>





        <!-- MOBILE PAGE TITLE -->


        <div class="lg:hidden bg-white border-b px-4 py-4 flex justify-between items-center">


            <h2 class="text-lg font-medium">

                @yield('page-title','Dashboard')

            </h2>


            <div class="text-sm text-gray-500">


                {{ auth()->user()->name ?? 'Admin' }}


            </div>


        </div>








        <!-- CONTENT -->


        <div class="p-4 sm:p-6 lg:p-8">


            @yield('content')


        </div>





    </main>



</div>





</body>

</html>