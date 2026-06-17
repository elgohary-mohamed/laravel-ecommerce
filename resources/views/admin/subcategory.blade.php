@extends('layout.admin')
@section('content')

<form id="categoryForm" action="{{ url('/admin/subcategory') }}" method="POST" enctype="multipart/form-data">

    @csrf

    <input type="text" name="name" required placeholder="name"><br><br>

    <input type="text" name="description" required placeholder="description"><br><br>

    <input type="text" name="slug" required placeholder="slug"><br><br>

   <div style="margin-bottom: 15px;">

    {{-- <label style="display:block; margin-bottom:5px;">Category Image</label> --}}

    <input type="file" name="image" id="imageInput" accept="image/*" hidden>

    <button type="button" onclick="document.getElementById('imageInput').click();">
        اضافة صورة
    </button>

    <br><br>

    <img id="preview" src="" style="width:100px; display:none; border:1px solid #ccc; padding:5px;">

</div>

<select name="category_id">
    <option value="">Select Category</option>
    @foreach($categories as $cat)
        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
    @endforeach
</select>
    <button type="submit" id="addBtncategory">Add SubCategory</button>

</form>


<table border="1" cellpadding="10">

<tr>
    <th>ID</th>
    <th>Name</th>
    <th>Slug</th>
    <th>Description</th>
    <th>Image</th>
    <th>Category</th>
    <th>Actions</th>
</tr>

@foreach($subcategories as $sub)
<tr>
    <td>{{ $sub->id }}</td>
    <td>{{ $sub->name }}</td>
    <td>{{ $sub->slug }}</td>
    <td>{{ $sub->description }}</td>

    <td>
        @if($sub->image)
            <img src="{{ asset('storage/' . $sub->image) }}" width="60">
        @endif
    </td>

   <td>{{ $sub->category->name ?? 'No Category' }}</td>

    <td>
        <form action="{{ url('/admin/subcategory/'.$sub->id) }}" method="POST">
            @csrf
            @method('DELETE')
            <button onclick="return confirm('Delete?')">Delete</button>
        </form>
    </td>
</tr>
@endforeach

</table>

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
