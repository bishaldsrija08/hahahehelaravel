<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All proeuct</title>
</head>

<body>
    <!-- Navigation Bar -->
    @include('navbar')
    <h1>Product Details</h1>
    <div>
        <p><strong>ID:</strong> {{ $product->id }}</p>
        <p><strong>Name:</strong> {{ $product->product_name }}</p>
        <p><strong>Description:</strong> {{ $product->product_description }}</p>
        <p><strong>Price:</strong> {{ $product->product_price }}</p>
        <p><strong>Quantity:</strong> {{ $product->product_quantity }}</p>
    </div>
    <a href="{{ route('product.index') }}">Back to Products</a>
</body>

</html>