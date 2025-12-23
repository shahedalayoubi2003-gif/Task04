<form method="POST" action="{{ route('products.update', $product->id) }}">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ old('name', $product->name) }}">
@error('name')
    <div style="color:red;">{{ $message }}</div>
@enderror

<br>

<input type="number" name="price" value="{{ old('price', $product->price) }}">
@error('price')
    <div style="color:red;">{{ $message }}</div>
@enderror

<br>

<button>Update</button>
</form>
