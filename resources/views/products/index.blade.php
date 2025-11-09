  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        table {
            border-collapse: collapse;
        }

        table,
        th,
        td {
            border: 2px solid black;
        }

        th,
        td {
            padding: 15px;
        }
    </style>

    <h1>Product List</h1>
    <div>
        <a href="{{route('products.create')}}" class="btn btn-primary mb-3">Add Product</a>
    </div>

    @if(session('success'))
    <div class="alert">{{session ('success')}}</div>
    @endif


    <table>
        <thead>
            <tr>
                <th>Image</th>
                <th>Name</th>
                <th>Category</th>
                <th>Stock</th>
                <th>Price</th>
                <th>Description</th>
                <th>Action</th>
            </tr>

        </thead>
        <tbody>
            @foreach ($products as $product)
            <tr>
                <td>
                    @if($product -> image)
                    <img src="{{asset('uploads/products/'.$product->image)}}" alt="" width="100px">
                    @else
                    No Image
                    @endif
                </td>
                <td>{{ $product -> name }}</td>
                <td>{{ $product -> category }}</td>
                <td>{{ $product -> stock }}</td>
                <td>{{ $product -> price }}</td>
                <td>{{ $product -> description }}</td>
                <td>
                    <a href="{{route('products.edit', $product->id)}}" class="btn btn-primary gap-2" >Edit</a>
                    <form action="{{route('products.destroy', $product->id)}}" method="POST" onsubmit="return confirm('Are you sure you want to delete this Product');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                    <a href="{{route('products.show', $product->id)}}" class="btn btn-secondary"> View</a>
                </td>

            </tr>
            @endforeach
        </tbody>
    </table>


