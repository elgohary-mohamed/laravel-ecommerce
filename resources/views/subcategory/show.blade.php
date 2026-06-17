@extends('layout.master')

@section('content')

<h2 style="padding:20px;">
    {{ $subcategory->name }}
</h2>

<div class="products-grid">

    @foreach($products as $product)
<div class="product-card">
        <a href="{{ url('/product/'.$product->id) }}" >

            <img src="{{ asset('storage/'.$product->image) }}"
                 alt="{{ $product->name }}">

            <p>{{ $product->name }}</p>

            <span>{{ $product->price }} EGP</span>

        </a>
</div>
    @endforeach

</div>

@endsection
