<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Product List</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            padding: 20px;
        }

        h2 {
            text-align: center;
            margin-bottom: 20px;
        }

        .btn {
            padding: 5px 10px;
            margin: 2px;
            border: none;
            border-radius: 3px;
            color: white;
            cursor: pointer;
            text-decoration: none;
        }

        .btn-primary {
            background-color: #007bff;
        }

        .btn-warning {
            background-color: #ffc107;
            color: black;
        }

        .btn-danger {
            background-color: #dc3545;
        }

        .alert {
            background-color: #d4edda;
            color: #155724;
            padding: 8px;
            margin-bottom: 15px;
            border-radius: 3px;
            text-align: center;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 20px;
        }

        th,
        td {
            border: 1px solid #ccc;
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #333;
            color: white;
        }

        tr:nth-child(even) {
            background-color: #f2f2f2;
        }

        img {
            max-width: 50px;
            border-radius: 3px;
        }

        .pagination {
            text-align: center;
        }

        .pagination a {
            padding: 5px 10px;
            margin: 2px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 3px;
        }

        .pagination a:hover {
            background-color: #0056b3;
        }
    </style>
</head>

<body>
    <h1>Product List</h1>
    <div>
        <a href="{{route('products.create')}}" class="btn btn-primary">Add Product</a>
    </div>

    @if(session('success'))
        <div class="aleart">{{session ('success')}}</div>
    @endif


    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Price</th>
                <th>Action</th>
            </tr>     

        </thead>
        <tbody>
            @foreach ($products as $product)
                <tr>
                    <td>
                        @if($product -> image)
                            <img src="{{asset('uploads/products/'.$product->image)}}" alt="">
                        @else 
                            No Image
                        @endif    
                    </td>
                    <td>{{ $product -> name }}</td>
                    <td>{{ $product -> category }}</td>
                    <td>{{ $product -> stock }}</td>
                    <td>{{ $product -> price }}</td>
                    <td>
                       
                        <form action="{{route('products.destroy', $product->id)}}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Product');">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                       
                    </td>

                </tr>
            @endforeach
        </tbody>
    </table>

    <div class="pagination">
        {{$products->links()}}

    </div>
</body>

</html>