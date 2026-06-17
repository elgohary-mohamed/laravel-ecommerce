@extends('layout.master')

@section('content')
    @if (session('success'))
        <div id="alertBox" style="background:green;color:#fff;padding:10px;margin-bottom:10px;">
            {{ session('success') }}
        </div>
    @endif

    @php
        $cart = session('cart', []);
        $qty = $cart[$product->id]['qty'] ?? 0;
    @endphp

    <div class="product-page">
        {{-- WISHLIST --}}
<div style="width: 22%">
        <form action="{{ url('/wishlist/toggle/' . $product->id) }}" method="POST">
            @csrf
            <button type="submit" class="wishlist-btn {{ $isWishlisted ? 'active' : '' }}">
                <i class="fa-solid fa-heart"></i>
            </button>
        </form>
</div>

        {{-- DETAILS --}}
        <div class="details-section">

            <h1>{{ $product->name }}</h1>



               {{-- DESCRIPTION --}}
            <div class="description">
                <h3 style="text-align: right">وصف المنتج</h3>
                <p style="margin-bottom: 3px">{{ $product->description }}</p>
            </div>



            {{-- RATING --}}
            @for ($i = 1; $i <= 5; $i++)
                @if ($i <= round($avgRating))
                    ⭐
                @else
                    ☆
                @endif
            @endfor

            {{-- STOCK --}}
            <div class="stock">

                @if ($product->stock > 0)
                    <span class="available">
                        :عدد القطع المتاحة
                        <br>
                        <select id="qty" style="width: 100%;background-color: #00000000;border-radius: 6px;">
                            @for ($i = 1; $i <= $product->stock; $i++)
                                <option value="{{ $i }}">
                                    {{ $i }}
                                </option>
                            @endfor
                        </select>
                    </span>
                @else
                    <span class="not-available">
                        ❌ غير متوفر حالياً
                    </span>
                @endif

            </div>








            {{-- size color --}}
            <div style="margin-bottom: 12px;text-align: right;">
                <select name="size">
                    @foreach ($product->attributes->where('type', 'size') as $item)
                        <option value="{{ $item->value }}">
                            {{ $item->value }}
                        </option>
                    @endforeach
                </select>

                <select name="color">
                    @foreach ($product->attributes->where('type', 'color') as $item)
                        <option value="{{ $item->value }}">
                            {{ $item->value }}
                        </option>
                    @endforeach
                </select>



            </div>



              {{-- PRICE --}}
            <div class="price-box" style="text-align: center;">
                @if ($product->discount > 0)
                    <span class="old-price">{{ $product->price }} EGP</span>
                    <span class="discount">-{{ $product->discount }}%</span>
                @endif

                <h2 class="price">
                    {{ $product->price - ($product->price * $product->discount) / 100 }} EGP
                </h2>
            </div>


            {{-- CART AJAX --}}
            <div id="cart-box" style="text-align: center;">

                @if ($qty > 0)
                    <div class="cart-added">

                        <button onclick="decreaseCart({{ $product->id }})"><i class="fa-solid fa-minus"></i></button>

                        <span class="qty" id="qty-{{ $product->id }}">
                            {{ $qty }}
                        </span>

                        <span class="loader" id="loader-{{ $product->id }}" style="display:none;">
                            <i class="fa-solid fa-spinner fa-spin"></i>
                        </span>
                        <button onclick="addToCart({{ $product->id }})"><i class="fa-solid fa-plus"></i></button>

                        <a href="{{ url('/cart') }}" class="view-cart">View Cart</a>

                    </div>
                @else
                    <button class="cart-btn" onclick="addToCart({{ $product->id }})">
                        🛒 Add To Cart
                    </button>
                @endif

            </div>

        </div>
        {{-- IMAGES --}}
        <div class="images-section">
            <div class="main-image-box">
                <img id="mainImage" src="{{ asset('storage/' . $product->image) }}">
            </div>
            <div class="thumbs">

                <img class="thumb active-thumb" src="{{ asset('storage/' . $product->image) }}"
                    onclick="changeImage(this)">

                @foreach ($product->images as $img)
                    <img class="thumb" src="{{ asset('storage/' . $img->image) }}" onclick="changeImage(this)">
                @endforeach

            </div>



        </div>
    </div>

    {{-- RELATED --}}
    <h2 class="related-title">منتجات مشابهة</h2>

    <div class="related-grid">

        @foreach ($relatedProducts as $item)
            <a href="{{ url('/product/' . $item->id) }}" class="related-card">

                <img src="{{ asset('storage/' . $item->image) }}">
                <h4>{{ $item->name }}</h4>
                <span>{{ $item->price }} EGP</span>

            </a>
        @endforeach

    </div>




    <script>
        let cartLoading = false;
        let loaderTimer = null;

        function changeImage(img) {
            document.getElementById('mainImage').src = img.src;
        }

        /* =======================
           LOADER CONTROL SMART
        ======================= */

        function startLoader(id) {

            const qty = document.getElementById(`qty-${id}`);
            const loader = document.getElementById(`loader-${id}`);

            loaderTimer = setTimeout(() => {

                if (qty) qty.style.display = 'none';
                if (loader) loader.style.display = 'inline-block';

            }, 250); // 👈 لو الطلب طول أكتر من ربع ثانية يظهر loader
        }

        function stopLoader(id) {

            clearTimeout(loaderTimer);

            const qty = document.getElementById(`qty-${id}`);
            const loader = document.getElementById(`loader-${id}`);

            if (loader) loader.style.display = 'none';
            if (qty) qty.style.display = 'inline-block';
        }

        /* =======================
           ADD TO CART
        ======================= */

        function addToCart(id) {

            if (cartLoading) return;
            cartLoading = true;

            startLoader(id);

            fetch(`/cart/add/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {

                    if (data.status === 'error') {
                        return;
                    }

                    updateCartUI(id, data.qty);
                })
                .finally(() => {

                    stopLoader(id);
                    cartLoading = false;
                });
        }

        /* =======================
           DECREASE CART
        ======================= */

        function decreaseCart(id) {

            if (cartLoading) return;
            cartLoading = true;

            startLoader(id);

            fetch(`/cart/decrease/${id}`, {
                    method: 'POST',
                    headers: {
                        'X-CSRF-TOKEN': '{{ csrf_token() }}',
                        'Content-Type': 'application/json'
                    }
                })
                .then(res => res.json())
                .then(data => {

                    updateCartUI(id, data.qty);

                })
                .finally(() => {

                    stopLoader(id);
                    cartLoading = false;
                });
        }

        /* =======================
           UPDATE UI + STOCK LIMIT
        ======================= */

        function updateCartUI(id, qty) {

            const box = document.getElementById('cart-box');
            const maxStock = {{ $product->stock }};

            let plusButton = `
        <button onclick="addToCart(${id})">
            <i class="fa-solid fa-plus"></i>
        </button>
    `;

            if (qty >= maxStock) {
                plusButton = `
            <button disabled style="opacity:.4;cursor:not-allowed;">
                <i class="fa-solid fa-plus"></i>
            </button>
        `;
            }

            if (qty > 0) {

                box.innerHTML = `
            <div class="cart-added">

                <button onclick="decreaseCart(${id})">
                    <i class="fa-solid fa-minus"></i>
                </button>

                <span class="qty" id="qty-${id}">${qty}</span>

                <span class="loader" id="loader-${id}" style="display:none;">
                    <i class="fa-solid fa-spinner fa-spin"></i>
                </span>

                ${plusButton}

                <a href="/cart">View Cart</a>

            </div>
        `;

            } else {

                box.innerHTML = `
            <button class="cart-btn" onclick="addToCart(${id})">
                🛒 Add To Cart
            </button>
        `;
            }
        }

        /* ALERT */
        document.addEventListener("DOMContentLoaded", function() {

            const alertBox = document.getElementById("alertBox");

            if (alertBox) {
                setTimeout(() => {
                    alertBox.style.opacity = "0";
                    alertBox.style.transform = "translateY(-10px)";
                    setTimeout(() => alertBox.remove(), 300);
                }, 3000);
            }

        });
    </script>
@endsection
