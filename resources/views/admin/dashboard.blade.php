@extends('layouts.admin')

@section('content')



<div class="bg-[#F8F9FB] min-h-screen">

    <div class="max-w-[1200px] mx-auto px-8 py-10">

        <div class="mb-10">
            <h1 class="text-3xl font-semibold text-[#141718]">
                Dashboard
            </h1>

            <p class="text-[#6C7275] mt-2">
                Welcome to your admin dashboard.
            </p>
        </div>





        {{-- Statistics --}}

        <div class="grid grid-cols-5 gap-6 mb-10">

            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <p class="text-sm text-gray-500">Products</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $totalProducts }}
                </h2>
            </div>

            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <p class="text-sm text-gray-500">Orders</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $totalOrders }}
                </h2>
            </div>

            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <p class="text-sm text-gray-500">Users</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $totalUsers }}
                </h2>
            </div>

            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <p class="text-sm text-gray-500">Revenue</p>

                <h2 class="text-3xl font-bold mt-2">
                    ${{ number_format($totalRevenue,2) }}
                </h2>
            </div>

            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <p class="text-sm text-gray-500">Pending</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $pendingOrders }}
                </h2>
            </div>

            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <p class="text-sm text-gray-500">Contact Messages</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $totalMessages }}
                </h2>
            </div>

           <div class="bg-white rounded-xl border p-6 shadow-sm">
                <p class="text-sm text-gray-500">Newsletter Subscribers</p>

                <h2 class="text-3xl font-bold mt-2">
                    {{ $totalSubscribers }}
                </h2>
            </div>

            <div class="bg-white rounded-xl border p-6 shadow-sm">
                <p class="text-sm text-gray-500">Total Blogs</p>

                <h2 class="text-3xl font-bold mt-2">
                   {{ $totalBlogs }}
                </h2>
            </div>

        </div>

        </div>








        <div class="grid grid-cols-2 gap-8">




            {{-- Recent Orders --}}

            <div class="bg-white rounded-xl border shadow-sm">

                <div class="px-6 py-4 border-b">

                    <h2 class="font-semibold text-lg">
                        Recent Orders
                    </h2>

                </div>

                <table class="w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-3">
                                #
                            </th>

                            <th class="text-left px-6 py-3">
                                Customer
                            </th>

                            <th class="text-left px-6 py-3">
                                Total
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($recentOrders as $order)

                        <tr class="border-t">

                            <td class="px-6 py-4">
                                {{ $order->id }}
                            </td>

                            <td class="px-6 py-4">
                                {{ $order->first_name }} {{ $order->last_name }}
                            </td>

                            <td class="px-6 py-4">
                                ${{ number_format($order->total,2) }}
                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3" class="text-center py-8 text-gray-500">

                                No Orders

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>








            {{-- Latest Products --}}

            <div class="bg-white rounded-xl border shadow-sm">

                <div class="px-6 py-4 border-b">

                    <h2 class="font-semibold text-lg">
                        Latest Products
                    </h2>

                </div>

                <table class="w-full">

                    <thead class="bg-gray-50">

                        <tr>

                            <th class="text-left px-6 py-3">
                                Image
                            </th>

                            <th class="text-left px-6 py-3">
                                Product
                            </th>

                            <th class="text-left px-6 py-3">
                                Price
                            </th>

                        </tr>

                    </thead>

                    <tbody>

                    @forelse($latestProducts as $product)

                        <tr class="border-t">

                            <td class="px-6 py-3">

                                <img

                                    src="{{ asset('images/'.$product->image) }}"

                                    class="w-14 h-14 rounded object-cover"

                                >

                            </td>

                            <td class="px-6 py-3">

                                {{ $product->name }}

                            </td>

                            <td class="px-6 py-3">

                                ${{ number_format($product->price,2) }}

                            </td>

                        </tr>

                    @empty

                        <tr>

                            <td colspan="3" class="text-center py-8 text-gray-500">

                                No Products

                            </td>

                        </tr>

                    @endforelse

                    </tbody>

                </table>

            </div>

        </div>

    </div>

</div>

@endsection