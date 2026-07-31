<!DOCTYPE html>

<html>

<head>
    <meta charset="UTF-8">
    <title>FURNI Order Confirmation</title>
</head>

<body style="margin:0;padding:40px;background:#F8F9FA;font-family:Arial,Helvetica,sans-serif;color:#333;">

<div style="max-width:700px;margin:auto;background:#ffffff;border-radius:10px;padding:40px;box-shadow:0 2px 10px rgba(0,0,0,.08);">

<div style="text-align:center;border-bottom:1px solid #E5E5E5;padding-bottom:20px;margin-bottom:30px;">

<h1 style="margin:0;color:#141718;font-size:32px;">
FURNI
</h1>

<p style="color:#666;">
Modern Furniture for Modern Living
</p>

</div>

<h2 style="color:#141718;">
Thank You for Your Order!
</h2>

<p>
Hello <strong>{{ $order->first_name }}</strong>,
</p>

<p>
We're pleased to let you know that we've successfully received your order. Our team will begin preparing your furniture, and you'll receive further updates as your order progresses.
</p>

<h3 style="margin-top:35px;">
Order Summary
</h3>

<table width="100%" cellpadding="10" cellspacing="0" style="border-collapse:collapse;">

<tr style="background:#F3F5F7;">

<th align="left">
Product
</th>

<th align="center">
Qty
</th>

<th align="right">
Price
</th>

</tr>

@foreach($order->items as $item)

<tr>

<td>{{ $item->name }}</td>

<td align="center">{{ $item->quantity }}</td>

<td align="right">
${{ number_format($item->price * $item->quantity,2) }}
</td>

</tr>

@endforeach

</table>

<hr style="margin:30px 0;">

<table width="100%">

<tr>

<td>
<strong>Order Number</strong>
</td>

<td align="right">
#{{ $order->id }}
</td>

</tr>

<tr>

<td>
<strong>Order Status</strong>
</td>

<td align="right">
Pending
</td>

</tr>

<tr>

<td>
<strong>Total</strong>
</td>

<td align="right">
<strong>${{ number_format($order->total,2) }}</strong>
</td>

</tr>

</table>

<hr style="margin:30px 0;">

<h3>
Shipping Information
</h3>

<p>

<strong>Name:</strong><br>

{{ $order->first_name }} {{ $order->last_name }}

</p>

<p>

<strong>Delivery Address:</strong><br>

{{ $order->address }}<br>

{{ $order->city }},
{{ $order->postal_code }}<br>

{{ $order->country }}

</p>

<p>

<strong>Phone:</strong>

{{ $order->phone }}

</p>

<hr style="margin:30px 0;">

<p>
Thank you for choosing <strong>FURNI</strong>. We appreciate your trust and look forward to furnishing your home with quality products.
</p>

<p>
If you have any questions regarding your order, please don't hesitate to contact our support team.
</p>

<p style="margin-top:40px;">

Kind regards,

<br><br>

<strong>FURNI Team</strong>

</p>

<div style="margin-top:40px;padding-top:20px;border-top:1px solid #E5E5E5;text-align:center;font-size:13px;color:#777;">

© {{ date('Y') }} FURNI. All rights reserved.

</div>

</div>

</body>

</html>
