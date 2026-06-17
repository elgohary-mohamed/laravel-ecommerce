@extends('layout.admin')

@section('content')

<h2>Orders</h2>

@foreach($orders as $order)

<div style="border:1px solid #ddd;padding:20px;margin-bottom:20px">

    <h3>
        Order #{{ $order->id }}
    </h3>

    <p>
        Customer: {{ $order->name }}
    </p>

    <p>
        Phone: {{ $order->phone }}
    </p>

    <p>
        Address: {{ $order->address }}
    </p>

    <p>
        Status: {{ $order->status }}
    </p>

    <p>
        Total: {{ $order->total_price }} EGP
    </p>



    <h4>Products</h4>

    @foreach($order->items as $item)

        <div style="margin-bottom:10px">

            {{ $item->product->name }}

            |
              <img style="width: 100px;" src="{{ asset('storage/' . $item->product->image) }}" alt="  {{ $item->product->image }}">


            |

            Qty: {{ $item->qty }}

            |

            Price: {{ $item->price - ($item->price * $item->discount) / 100 }} EGP


        </div>

    @endforeach

</div>
<hr>
@endforeach

@endsection
