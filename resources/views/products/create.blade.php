

@if ($errors->any())
<ul style="color:red">
    @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
    @endforeach
</ul>
@endif

<form method="POST" action="{{ route('products.store') }}">
@csrf

<input type="text" name="name" placeholder="Name" value="{{ old('name') }}">
<br>

<input type="text" name="price" placeholder="Price" value="{{ old('price') }}">
<br>

<button>Add</button>
</form>

