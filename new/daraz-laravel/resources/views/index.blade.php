@extends('layouts.app') {{-- or remove if you don’t use a layout --}}

@section('content')
<h1>Your Cart</h1>

@if(session('success'))
  <div style="background:#e6ffed;border:1px solid #b7eb8f;padding:10px;margin-bottom:12px;">
    {{ session('success') }}
  </div>
@endif

@if(empty($cart))
  <p>No items in cart.</p>
@else
  <table border="1" cellpadding="8" cellspacing="0">
    <thead>
      <tr>
        <th>Product</th>
        <th>Size</th>
        <th>Qty</th>
        <th>Price</th>
        <th>Subtotal</th>
      </tr>
    </thead>
    <tbody>
      @foreach($cart as $item)
      <tr>
        <td>{{ $item['title'] }}</td>
        <td>{{ $item['size'] ?? '-' }}</td>
        <td>{{ $item['qty'] }}</td>
        <td>Rs. {{ number_format($item['price']) }}</td>
        <td>Rs. {{ number_format($item['price'] * $item['qty']) }}</td>
      </tr>
      @endforeach
    </tbody>
    <tfoot>
      <tr>
        <th colspan="4" style="text-align:right">Total:</th>
        <th>Rs. {{ number_format($total) }}</th>
      </tr>
    </tfoot>
  </table>
@endif

<p style="margin-top:16px;">
  <a href="{{ route('checkout.show') }}">Proceed to Checkout</a>
</p>
@endsection
