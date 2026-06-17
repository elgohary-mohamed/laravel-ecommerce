@extends('layout.admin')

@section('content')

@if(session('success'))
    <div style="background:green;color:white;padding:10px;margin-bottom:10px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background:red;color:white;padding:10px;margin-bottom:10px;">
        @foreach($errors->all() as $error)
            <div>{{ $error }}</div>
        @endforeach
    </div>
@endif


<h2>اضافة منتج جديد</h2>

<form id="productForm"
      action="{{ url('/admin/product') }}"
      method="POST"
      enctype="multipart/form-data">

    @csrf

    <input type="text" name="name" placeholder="اسم المنتج"><br><br>

    <input type="number" name="price" placeholder="السعر"><br><br>

    <textarea name="description" placeholder="وصف المنتج"></textarea><br><br>

    <input type="number" name="discount" placeholder="الخصم"><br><br>

    <input type="number" name="stock" placeholder="الكمية"><br><br>

    {{-- CATEGORY --}}
    <select name="category_id" id="category">
        <option value="">اختر القسم</option>
        @foreach($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
        @endforeach
    </select>

    <br><br>

    {{-- SUB CATEGORY --}}
    <select name="sub_category_id" id="subcategory">
        <option value="">اختر القسم الفرعي</option>
    </select>

    <br><br>

    {{-- BRAND --}}
    <select name="brand_id">
        <option value="">بدون براند</option>
        @foreach($brands as $brand)
        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
        @endforeach
    </select>

    <br><br>


{{-- size  color--}}

<h4>Sizes</h4>

@php
$sizes = ['S','M','L','XL','XXL'];
@endphp

@foreach($sizes as $size)
    <label>
        <input type="checkbox" name="sizes[]" value="{{ $size }}">
        {{ $size }}
    </label>
@endforeach

<h4>Colors</h4>

@php
$colors = ['Red','Black','Blue','White'];
@endphp

@foreach($colors as $color)
    <label>
        <input type="checkbox" name="colors[]" value="{{ $color }}">
        {{ $color }}
    </label>
@endforeach



    {{-- IMAGES --}}
    <input type="file" name="image" id="main_image">



    <input type="file" name="images[]" id="images" multiple>

    <div id="preview" style="margin-top:10px;"></div>

    <br>

    <button type="submit" id="addBtn">Add Product</button>

</form>

<hr>

<h2>المنتجات</h2>

<table border="1" cellpadding="10" width="100%">

    <tr>
        <th>ID</th>
        <th>SubCategory</th>
        <th>Name</th>
        <th>Price</th>
        <th>Stock</th>
        <th>Images_home</th>
        <th>Images</th>
    </tr>

    @foreach($products as $product)

        <tr>
            <td>{{ $product->id }}</td>
            <td>{{ $product->subcategory->name }}</td>
            <td>{{ $product->name }}</td>
            <td>{{ $product->price }}</td>
            <td>{{ $product->stock }}</td>

            <td>
                @foreach($product->images as $img)
                    <img src="{{ asset('storage/'.$img->image) }}"
                         width="60">
                @endforeach
            </td>
            <td>

                    <img src="{{ asset('storage/'.$product->image) }}" width="120">

            </td>
        </tr>

    @endforeach

</table>

<script>
// disable button
function disableButton(formId, buttonId) {
    document.getElementById(formId).addEventListener('submit', function () {
        let btn = document.getElementById(buttonId);
        btn.disabled = true;
        btn.innerText = 'Saving...';
    });
}
disableButton('productForm', 'addBtn');


// dynamic subcategories
document.getElementById('category')
.addEventListener('change', function () {

    let categoryId = this.value;

    fetch('/subcategories/' + categoryId)
        .then(res => res.json())
        .then(data => {

            let sub = document.getElementById('subcategory');

            sub.innerHTML = '<option value="">اختر القسم الفرعي</option>';

            data.forEach(item => {
                sub.innerHTML += `
                    <option value="${item.id}">
                        ${item.name}
                    </option>
                `;
            });

        });

});


// image preview (FIXED)
document.getElementById('images')
.addEventListener('change', function () {

    let preview = document.getElementById('preview');

    Array.from(this.files).forEach(file => {

        let reader = new FileReader();

        reader.onload = function(e){

            let img = document.createElement('img');
            img.src = e.target.result;
            img.width = 80;
            img.style.margin = "5px";

            preview.appendChild(img);

        };

        reader.readAsDataURL(file);

    });

});

</script>

@endsection
