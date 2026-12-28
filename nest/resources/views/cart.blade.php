@extends('layout')
@section('title', 'Basket | Corner Shop')
@section('content')
<h1>Your basket</h1>
@if ($lines->isEmpty())
  <p>Your basket is empty. <a href="{{ route('home') }}">Go to the shop</a></p>
@else
<ul class="lines">
@foreach ($lines as $p)
  <li>
    <img src="{{ asset('img/'.$p->image) }}" alt="" width="64" height="64">
    <a href="{{ route('product', $p->slug) }}">{{ $p->name }}</a>
    <form method="post" action="{{ route('cart.update') }}" class="row">@csrf
      <input type="hidden" name="product" value="{{ $p->id }}">
      <input type="number" name="amount" value="{{ $p->amount }}" min="0" max="20" aria-label="How many: {{ $p->name }}">
      <button class="plain">Change</button>
    </form>
    <b>${{ number_format($p->price_cents * $p->amount / 100, 2) }}</b>
  </li>
@endforeach
</ul>
<p class="price">Together ${{ number_format($total / 100, 2) }}</p>
<form method="post" action="{{ route('checkout') }}" class="row">@csrf
  <label>Your first name <input name="name" value="{{ old('name') }}" maxlength="60" required></label>
  <button>Place practice order</button>
</form>
@endif
@endsection
