@extends('layout.admin')

@section('content')

<form method="POST" action="{{ url('/order/checkout') }}">
    @csrf

    <input name="name" placeholder="Name" required>
    <input name="phone" placeholder="Phone" required>
    <textarea name="address" placeholder="Address" required></textarea>

    <button type="submit">
        Confirm Order
    </button>
</form>

@endsection
