<!DOCTYPE html>
<html>

<head>
    <title>Create Product</title>
</head>

<body>
    <h1>Add New Product</h1>
    <div>
        @if($errors->any())
        <ul>
            @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
            @endforeach
        </ul>
        @endif
    </div>

    <form action="{{route('product.store')}}" method="POST">
        @csrf
        @method('POST')
        <!-- Product Name -->
        <div>
            <label for="product_name">Product Name:</label>
            <input type="text" id="product_name" name="product_name" required>
        </div>

        <!-- Product Description -->
        <div>
            <label for="product_description">Product Description:</label>
            <textarea id="product_description" name="product_description" required></textarea>
        </div>

        <!-- Product Price -->
        <div>
            <label for="product_price">Product Price:</label>
            <input type="number" step="0.01" id="product_price" name="product_price" required>
        </div>

        <!-- Product Quantity -->
        <div>
            <label for="product_quantity">Product Quantity:</label>
            <input type="number" id="product_quantity" name="product_quantity" required>
        </div>

        <button type="submit">Save Product</button>
    </form>
</body>

</html>