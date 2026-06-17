@extends('layout.master')

@section('content')
<h2>My Wishlist</h2>

@if($wishlists->count() == 0)

    <div style="text-align:center;padding:40px;">
        <h3>Wishlist is empty 💔</h3>
        <a href="/home">Go Shopping 🛍️</a>
    </div>

@else

    @foreach($wishlists as $item)

        <div class="wishlist-card">

            <img src="{{ asset('storage/'.$item->product->image) }}" width="120">

            <h3>{{ $item->product->name }}</h3>

            <p>{{ $item->product->price }} EGP</p>

            <form action="{{ url('/wishlist/remove/'.$item->product->id) }}" method="POST">
                @csrf
                @method('DELETE')

                <button>Remove</button>
            </form>

        </div>

    @endforeach

@endif

@endsection
