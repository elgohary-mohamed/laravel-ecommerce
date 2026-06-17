{{-- @extends('layout.master')
@section('content')







<form  id="productForm"action="{{ url('/admin') }}" method="POST" enctype="multipart/form-data">
@csrf

<input type="text" name="name" placeholder="name">
<input type="number" name="price" placeholder="price">

<select name="sub_category_id">
    @foreach($subcategories as $sub)
        <option value="{{ $sub->id }}">{{ $sub->name }}</option>
    @endforeach
</select>

<select name="brand_id">
    @foreach($brands as $brand)
        <option value="{{ $brand->id }}">{{ $brand->name }}</option>
    @endforeach
</select>
</select>

<input type="text" name="description" placeholder="description">
<input type="number" name="discount" placeholder="discount">
<input type="number" name="stock" placeholder="stock">
<input type="file" name="images[]" multiple>
<button type="submit" id="addBtn">add</button>

</form>

@foreach($products as $product)
    @foreach($product->images as $img)
        <img src="{{ asset('storage/' . $img->image) }}" width="60">
    @endforeach
@endforeach
<script>
function disableButton(formId, buttonId) {
    document.getElementById(formId).addEventListener('submit', function () {
        let btn = document.getElementById(buttonId);
        btn.disabled = true;
        btn.innerText = 'Saving...';
    });
}


disableButton('productForm', 'addBtn');
</script>
@endsection --}}
