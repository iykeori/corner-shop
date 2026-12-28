@extends('layout')
@section('title', 'Order | Corner Shop')
@section('content')
<h1>Thank you, {{ $order->customer_name }}!</h1>
<p>Your practice order is written down in the database as number {{ $order->id }}. Nothing will be charged or sent.</p>
<table>
@foreach ($items as $i)
  <tr><td>{{ $i->amount }} × {{ $i->product_name }}</td><td>${{ number_format($i->price_cents * $i->amount / 100, 2) }}</td></tr>
@endforeach
  <tr><th>Together</th><th>${{ number_format($order->total_cents / 100, 2) }}</th></tr>
</table>
<p><a href="{{ route('home') }}">Back to the shop</a></p>
@endsection
