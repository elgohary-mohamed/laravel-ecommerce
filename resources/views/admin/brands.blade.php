@extends('layout.admin')
@section('content')

@if(session('success'))
    <div style="background: green; color: white; padding: 10px;">
        {{ session('success') }}
    </div>
@endif

@if($errors->any())
    <div style="background: red; color: white; padding: 10px;">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

{{-- ================= ADD CATEGORY FORM ================= --}}
<form id="categoryForm" action="{{ url('/admin/brands') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <input type="text" name="name" required placeholder="name"><br><br>



    <input type="text" name="slug" required placeholder="slug"><br><br>

   <div style="margin-bottom: 15px;">

    {{-- <label style="display:block; margin-bottom:5px;">Category Image</label> --}}

    <input type="file" name="logo" id="imageInput" accept="image/*" hidden>

    <button type="button" onclick="document.getElementById('imageInput').click();">
        اضافة صورة
    </button>

    <br><br>

    <img id="preview" src="" style="width:100px; display:none; border:1px solid #ccc; padding:5px;">

</div>
    <button type="submit" id="addBtncategory">Add Brand</button>

</form>

<hr>

{{-- ================= CATEGORIES TABLE ================= --}}
<table border="1">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Slug</th>
    <th>Logo</th>
    <th>Actions</th>
</tr>

@foreach($brands as $brand)
<tr>
    <td>{{ $brand->id }}</td>
    <td>{{ $brand->name }}</td>
    <td>{{ $brand->slug }}</td>

    <td>
        @if($brand->logo)
            <img src="{{ asset('storage/' . $brand->logo) }}" width="60">
        @endif
    </td>

    <td>
        <form action="{{ url('/admin/brands/'.$brand->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button>Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

{{-- ================= JS ================= --}}
<script>
function disableButton(formId, buttonId) {
    document.getElementById(formId).addEventListener('submit', function () {
        let btn = document.getElementById(buttonId);
        btn.disabled = true;
        btn.innerText = 'Saving...';
    });
}

disableButton('categoryForm', 'addBtncategory');


document.getElementById('imageInput').addEventListener('change', function (e) {
    let file = e.target.files[0];

    if (file) {
        let reader = new FileReader();

        reader.onload = function (event) {
            let img = document.getElementById('preview');
            img.src = event.target.result;
            img.style.display = 'block';
        }

        reader.readAsDataURL(file);
    }
});
</script>

@endsection
