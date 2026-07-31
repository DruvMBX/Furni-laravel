@extends('layouts.admin')


@section('content')


<div class="max-w-[1120px] mx-auto py-10">


<h1 class="text-3xl font-medium mb-8">

Order #{{ $order->id }}

</h1>







<div class="grid grid-cols-2 gap-8">






<!-- CUSTOMER -->

<div class="border rounded-lg p-6">


<h2 class="text-xl font-medium mb-5">

Customer Information

</h2>


<p>

<strong>Name:</strong>

{{ $order->first_name }}
{{ $order->last_name }}

</p>


<p>

<strong>Email:</strong>

{{ $order->email }}

</p>


<p>

<strong>Phone:</strong>

{{ $order->phone }}

</p>


</div>








<!-- SHIPPING -->


<div class="border rounded-lg p-6">


<h2 class="text-xl font-medium mb-5">

Shipping Address

</h2>


<p>

{{ $order->address }}

</p>


<p>

{{ $order->city }}

</p>


<p>

{{ $order->postal_code }}

</p>


<p>

{{ $order->country }}

</p>


</div>



</div>










<!-- PRODUCTS -->


<div class="border rounded-lg p-6 mt-8">


<h2 class="text-xl font-medium mb-6">

Products

</h2>



@foreach($order->items as $item)



<div class="flex items-center justify-between border-b py-4">



<div class="flex items-center gap-5">


<div class="w-20 h-20 bg-[#F3F5F7] rounded flex items-center justify-center">


<img

src="{{ asset('images/'.$item->image) }}"

class="max-h-16 object-contain"

>


</div>



<div>


<h3 class="font-medium">

{{ $item->name }}

</h3>


<p>

Quantity: {{ $item->quantity }}

</p>


</div>



</div>





<div>

${{ number_format($item->price * $item->quantity,2) }}

</div>



</div>



@endforeach



</div>










<!-- STATUS -->

<div class="border rounded-lg p-6 mt-8">


<h2 class="text-xl font-medium mb-5">
    Order Status
</h2>



<div class="flex items-center gap-4">


    <!-- UPDATE STATUS FORM -->

    <form action="{{ route('admin.orders.status',$order->id) }}" method="POST">

        @csrf


        <select

        name="status"

        class="border rounded px-4 py-3"

        >

            <option value="Pending"
            {{ $order->status == 'Pending' ? 'selected':'' }}
            >
                Pending
            </option>


            <option value="Processing"
            {{ $order->status == 'Processing' ? 'selected':'' }}
            >
                Processing
            </option>


            <option value="Completed"
            {{ $order->status == 'Completed' ? 'selected':'' }}
            >
                Completed
            </option>


            <option value="Cancelled"
            {{ $order->status == 'Cancelled' ? 'selected':'' }}
            >
                Cancelled
            </option>


        </select>



        <button

        class="ml-4 bg-[#141718] text-white px-6 py-3 rounded-full"

        >

            Update

        </button>


    </form>





    <!-- DELETE FORM -->

    <form 

        action="{{ route('admin.orders.destroy',$order->id) }}" 

        method="POST"

        onsubmit="return confirm('Delete this order?')"

    >

        @csrf

        @method('DELETE')


        <button 

            type="submit"

            class="bg-red-600 text-white px-6 py-3 rounded-full"

        >

            Delete Order

        </button>


    </form>


</div>


</div>






</div>






</div>


@endsection