<h2>Edit Category</h2>

<form method="POST" action="/categories/{{ $category->id }}">
    @csrf
    @method('PUT')

    <input type="text" name="name" value="{{ $category->name }}">
    <button>Update</button>
</form>