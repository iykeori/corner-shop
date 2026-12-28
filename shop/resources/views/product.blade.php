@extends('layout')
@section('title', $product->name.' | Corner Shop')
@section('content')
<p><a href="{{ route('home') }}">Back to the shop</a></p>
<div class="product">
  <img src="{{ asset('img/'.$product->image) }}" alt="" width="320" height="320">
  <div>
    <h1>{{ $product->name }}</h1>
    <p>{{ $product->description }}</p>
    <p class="price">${{ number_format($product->price_cents / 100, 2) }} <span class="muted">{{ $product->unit }}</span></p>
    <p class="muted">{{ $product->stock > 0 ? $product->stock.' left' : 'Sold out' }}</p>
    @if ($product->stock > 0)
    <form method="post" action="{{ route('cart.update') }}" class="row">@csrf
      <input type="hidden" name="product" value="{{ $product->id }}"><input type="hidden" name="add" value="1">
      <label>How many <input type="number" name="amount" value="1" min="1" max="20"></label>
      <button>Add to basket</button>
    </form>
    @endif
  </div>
</div>
@endsection
