  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<style>
    table{
        border-collapse: collapse;
    }
    table, th, td{
        border: 1px solid blue;
    }
    th,td{
        padding: 10px;
    }
</style>

<h1>Stock List</h1>
<div>
    <a href="{{route('stocks.create')}}" class="btn btn-primary mb-3">Add Stock</a>
</div>

@if (session('success'))
<div class="alert">{{session('seccess')}}</div>
@endif

<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Image</th>
            <th>Name</th>
            <th>Description</th>
            <th>Price</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($stocks as $stock)
            <tr>
                <td>{{$stock->id}}</td>
                <td>
                    @if($stock->image)
                        <img src="{{asset('uploades/products/'.$stock->image)}}" alt="" width="100px">
                    @else 
                        <p>No image</p>
                    @endif
                </td>
                <td>{{$stock->name}}</td>
                <td>{{$stock->price}}</td>
                <td>{{$stock->description}}</td>
                <td>
                    <a href="{{route('stocks.edit', $stock->id)}}" class="btn btn-primary">Edit</a>
                    <form action="{{'stocks.destroy', $stock->id}}" method="POST" onsubmit="return confirm('Are you sure you want delete this Stock');">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Delete</button>
                    </form>
                    <a href="{{route('stocks.show', $stock->id)}}" class="btn btn-secondary">Show</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>