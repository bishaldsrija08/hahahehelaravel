<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>All Products</title>
</head>

<body>
    <!-- Navigation Bar -->
    @include('navbar')
    <h1>Products</h1>
    <div>
        <table border="1">
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Description</th>
                <th>Price</th>
                <th>Quantity</th>
                <th>Edit</th>
                <th>Delete</th>
                <th>Show more</th>
            </tr>
            @foreach($products as $product)
            <tr>
                <td>{{ $product->id }}</td>
                <td>{{ $product->product_name }}</td>
                <td>{{ $product->product_description }}</td>
                <td>{{ $product->product_price }}</td>
                <td>{{ $product->product_quantity }}</td>
                <td><a href="{{ route('product.edit', $product->id) }}">Edit</a></td>
                <td>
                    <form action="{{ route('product.destroy', $product->id) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                </td>
                <td><a href="{{ route('product.show', $product->id) }}">Show more</a></td>
            </tr>
            @endforeach
        </table>
    </div>
</body>

</html>