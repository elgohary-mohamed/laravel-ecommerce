@extends('layout.master')

@section('content')

<h2>Shopping Cart</h2>

@php
    $total = 0;
@endphp

@if(session('cart') && count(session('cart')) > 0)

@foreach(session('cart') as $item)

        @php
            $total += $item['price'] * $item['qty'];
        @endphp

        <div style="
            display:flex;
            gap:20px;
            margin-bottom:20px;
            border:1px solid #ddd;
            padding:15px;
        ">

            <img src="{{ asset('storage/'.$item['image']) }}"
                 width="120">

            <div>

                <h3>{{ $item['name'] }}</h3>

                <p>
                    Price:
                    {{ $item['price'] }} EGP
                </p>

                <p>
                    Qty:
                    {{ $item['qty'] }}
                </p>

                <p>
                    Subtotal:
                    {{ $item['price'] * $item['qty'] }} EGP
                </p>

                <form action="{{ url('/cart/remove/'.$item['id']) }}"
                      method="POST">

                    @csrf

                    <button type="submit">
                        Remove
                    </button>

                </form>

            </div>

        </div>

    @endforeach

    <hr>

    <h3>
        Total:
        {{ $total }} EGP
    </h3>

    <br>

    <a href="{{ url('/order/checkout') }}">
        <button type="button">
            Proceed To Checkout
        </button>
    </a>

@else

    <h3>Cart is Empty</h3>

@endif

@endsection
