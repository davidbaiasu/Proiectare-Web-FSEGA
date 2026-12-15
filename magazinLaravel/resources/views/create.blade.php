<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>
    <h2>Add New Product</h2>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('products.store') }}">
        @csrf

        <div>
            <label>Name:</label><br>
            <input type="text" name="name" value="{{ old('name') }}" required>
        </div>

        <div>
            <label>Price:</label><br>
            <input type="number" step="0.01" name="price" value="{{ old('price') }}" required>
        </div>

        <div>
            <label>Quantity:</label><br>
            <input type="number" name="quantity" value="{{ old('quantity', 0) }}" required>
        </div>

        <div>
            <label>Category:</label><br>
            <select name="category_id" required>
                @foreach ($categories as $category)
                 <option value="{{ $category->id }}">{{ $category->name }}</option>
                @endforeach
            </select>
        </div>

        <br>
        <button type="submit">Save Product</button>
        <a href="{{ route('products.index') }}">Cancel</a>
    </form>
</body>
</html>