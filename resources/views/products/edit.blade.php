<form method="POST" action="{{ route('products.update', $product->id) }}">
@csrf
@method('PUT')

<input type="text" name="name" value="{{ old('name', $product->name) }}">
<br>

<input type="text" name="price" value="{{ old('price', $product->price) }}">
<br>

<button>Update</button>
</form>
