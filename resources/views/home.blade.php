@extends('layout.master')

@section('content')
    @foreach ($categoryGroups as $index => $group)
        <div class="content">

            @foreach ($group as $category)
                @if ($category->subcategories->count())
                    @php
                        $count = $category->subcategories->take(4)->count();
                    @endphp

                    <div
                        class="card
                                                    @if ($count == 1) card_1
                                                    @elseif($count == 2)
                                                        card_2
                                                    @elseif($count == 3)
                                                    card_3 @endif">

                        <p>{{ $category->description }}</p>


                        @foreach ($category->subcategories->take(4) as $sub)
                            <div
                                class="product-item
                      @if ($count == 1) product-item_1
                      @elseif($count == 2)
                      product-item_2
                      @elseif($count == 3)
                      product-item_3 @endif">
                                      <a href="{{ url('/subcategory/'.$sub->id) }}">

                                    <img class="product_img
                                                                        @if ($count == 1) product_img_1
                                                                        @elseif($count == 2)
                                                                            product_img_2
                                                                        @elseif($count == 3)
                                                                        product_img_3 @endif"
                                        src="{{ asset('storage/' . $sub->image) }}">

                                    <p>{{ $sub->name }}</p>

                                </a>
                            </div>
                        @endforeach

                    </div>
                @endif
            @endforeach

        </div>



        {{-- Slider بعد كل مجموعة Categories --}}

        <div class="products-section">

            @if ($index == 0)
                <h2>Top Products</h2>
            @elseif($index == 1)
                <h2>Latest Products</h2>
            @else
                <h2>Featured Products</h2>
            @endif

            <button class="slider-btn left" onclick="scrollProducts({{ $index }}, -1)">
                ❮
            </button>

            <div class="products-slider" id="productsSlider{{ $index }}">
                @foreach ($products as $product)
                <div class="product-card">
                        <a href="{{ url('/product/'.$product->id) }}" >

                        @if ($product->image)
                            <img src="{{ asset('storage/' . $product->image) }}" alt="{{ $product->name }}">
                        @endif

                        <h4>{{ $product->name }}</h4>

                        <p>{{ $product->price }} EGP</p>
                        <p>{{ $product->discount }} EGP</p>

                    </a>
                    </div>
                @endforeach

            </div>

            <button class="slider-btn right" onclick="scrollProducts({{ $index }}, 1)">
                ❯
            </button>

        </div>
    @endforeach



    <script>
        function scrollProducts(index, direction) {
            const slider =
                document.getElementById(
                    'productsSlider' + index
                );

            slider.scrollLeft += direction * 1000;
        }
    </script>
@endsection
{{-- <img src="{{ asset('storage/'.$product->image) }}" width="120"> دا لعرض صورة المنتجات الرئيسية --}}


{{-- @foreach ($product->images as $img)
<img src="{{ asset('storage/'.$img->image) }}" width="60">
@endforeach دا لعرض صور المنتج --}}
