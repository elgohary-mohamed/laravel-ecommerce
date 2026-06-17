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
<form id="categoryForm" action="{{ url('/admin/category') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <input    value="{{ old('name') }}" type="text" name="name" required placeholder="name"><br><br>

    <input    value="{{ old('description') }}" type="text" name="description" required placeholder="description"><br><br>

    <input    value="{{ old('slug') }}" type="text" name="slug" required placeholder="slug"><br><br>

   <div style="margin-bottom: 15px;">

    {{-- <label style="display:block; margin-bottom:5px;">Category Image</label> --}}

    <input    value="{{ old('image') }}" type="file" name="image" id="imageInput" accept="image/*" hidden>

    <button type="button" onclick="document.getElementById('imageInput').click();">
        اضافة صورة
    </button>

    <br><br>

    <img id="preview" src="" style="width:100px; display:none; border:1px solid #ccc; padding:5px;">

</div>
    <button type="submit" id="addBtncategory">Add Category</button>

</form>

<hr>

{{-- ================= CATEGORIES TABLE ================= --}}
<table border="1" cellpadding="10" cellspacing="0" width="100%">

    <tr>
        <th>ID</th>
        <th>Name</th>
        <th>Description</th>
        <th>Image</th>
        <th>Actions</th>
    </tr>

    @foreach ($categories as $category)
        <tr>

            <td>{{ $category->id }}</td>

            <td>{{ $category->name }}</td>

            <td>{{ $category->description }}</td>

            <td>
                @if($category->image)
                    <img src="{{ asset('storage/' . $category->image) }}" width="60">
                @endif
            </td>

            <td>

                {{-- DELETE --}}
                <form action="{{ url('/admin/category/'.$category->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button onclick="return confirm('Are you sure?')">Delete</button>
                </form>

                {{-- EDIT --}}
                <a href="{{ url('/admin/category/'.$category->id.'/edit') }}">
                    Edit
                </a>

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
