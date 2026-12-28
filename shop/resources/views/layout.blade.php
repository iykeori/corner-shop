<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>@yield('title', 'Corner Shop')</title>
<link rel="icon" href="{{ asset('img/basket.svg') }}">
<link rel="stylesheet" href="{{ asset('shop.css') }}">
</head>
<body>
<p class="notice">This is a practice shop. Nothing is sold or sent.</p>
<header>
  <a class="brand" href="{{ route('home') }}"><img src="{{ asset('img/basket.svg') }}" alt="" width="36" height="36">Corner Shop</a>
  <a class="cart" href="{{ route('cart') }}">Basket ({{ array_sum(session('cart', [])) }})</a>
</header>
<main>
@if ($errors->any())
  <p class="error" role="alert">{{ $errors->first() }}</p>
@endif
@yield('content')
</main>
<footer><a href="{{ route('status') }}">Which server am I on?</a></footer>
</body>
</html>
