<html lang="en">

<head>
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.css" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.7.2/css/all.min.css">
    <script src="https://cdn.jsdelivr.net/npm/swiper@11/swiper-bundle.min.js"></script>
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Document</title>
</head>

<body>
    <header>
        <div class="head" style="background-color: red;width:100%;height:15%;display: flex;">


            <div class="head_part1" style="width: 30%;background: black;">

            </div>

            <div class="head_part2" style="width: 70%;background: rgb(126, 24, 24);">
                <a href="/admin/category">create_category<i class="fa-solid fa-heart"></i></a>

                <a href="/admin/subcategory">create_subcategory<i class="fa-solid fa-heart"></i></a>

                <a href="/admin/brands">create_brand<i class="fa-solid fa-heart"></i></a>

                <a href="/admin/product">create_product<i class="fa-solid fa-heart"></i></a>

                <a href="/order/index">order<i class="fa-solid fa-heart"></i></a>
            </div>

        </div>
    </header>

    <main>
        @yield('content')
    </main>




    <footer>
        <div class="footer"></div>
    </footer>
</body>

</html>
