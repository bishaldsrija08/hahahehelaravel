<!DOCTYPE html>
<html>

<head>
    <title>Edit Product</title>
</head>

<body>
        <!-- Navigation Bar -->
    @include('navbar')
    <h1>Edit Product</h1>
    <div>
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    </div>
    
    <form action="{{ route('product.edit', $product->id) }}" method="POST">
        @csrf
        @method('PUT')
        <!-- Product Name -->
        <div>
            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" value="{{ $product->product_name }}" required>
        </div>

        <!-- Product Description -->
        <div>
            <label for="product_description">Product Description:</label>
            <textarea id="product_description" name="product_description" required>{{ $product->product_description }}</textarea>
        </div>

        <!-- Product Price -->
        <div>
            <label for="product_price">Product Price:</label>
            <input type="number" step="0.01" id="product_price" name="product_price" value="{{ $product->product_price }}" required>
        </div>

        <!-- Product Quantity -->
        <div>
            <label for="product_quantity">Product Quantity:</label>
            <input type="number" id="product_quantity" name="product_quantity" value="{{ $product->product_quantity }}" required>
        </div>

        <button type="submit">Edit Product</button>
    </form>
</body>

</html>