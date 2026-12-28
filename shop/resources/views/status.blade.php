@extends('layout')
@section('title', 'Status | Corner Shop')
@section('content')
<h1>Which server am I on?</h1>
<p>Reload this page a few times. If the shop runs in more than one copy, the first line changes.</p>
<table>
@foreach ($rows as $k => $v)
  <tr><th>{{ $k }}</th><td>{{ $v }}</td></tr>
@endforeach
</table>
@endsection
