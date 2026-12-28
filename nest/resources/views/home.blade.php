@extends('layout')
@section('content')
<h1>{{ $search ? 'Results for “'.$search.'”' : 'Fresh today' }}</h1>
<div class="tools">
  <nav aria-label="Categories">
    <a href="{{ route('home') }}" @class(['on' => ! $category])>Everything</a>
    @foreach ($categories as $c)
      <a href="{{ route('home', ['category' => $c->slug]) }}" @class(['on' => $category === $c->slug])>{{ $c->name }}</a>
    @endforeach
  </nav>
  <form action="{{ route('home') }}" role="search">
    <input type="search" name="search" value="{{ $search }}" aria-label="Search the shop" placeholder="Search">
    <button>Search</button>
  </form>
</div>
@if ($products->isEmpty())
  <p>Nothing found. <a href="{{ route('home') }}">Show everything</a></p>
@endif
<ul class="grid">
@foreach ($products as $p)
  <li>
    <a href="{{ route('product', $p->slug) }}">
      <img src="{{ asset('img/'.$p->image) }}" alt="" width="160" height="160">
      <strong>{{ $p->name }}</strong>
    </a>
    <span class="muted">{{ $p->unit }}</span>
    <div class="buy">
      <b>${{ number_format($p->price_cents / 100, 2) }}</b>
      @if ($p->stock > 0)
      <form method="post" action="{{ route('cart.update') }}">@csrf
        <input type="hidden" name="product" value="{{ $p->id }}"><input type="hidden" name="amount" value="1"><input type="hidden" name="add" value="1">
        <button aria-label="Add {{ $p->name }} to the basket">Add</button>
      </form>
      @else
      <span class="muted">Sold out</span>
      @endif
    </div>
  </li>
@endforeach
</ul>
@endsection
