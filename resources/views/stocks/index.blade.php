  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<style>
    table{
        border-collapse: collapse;
    }
    table, th, td{
        border: 1px solid black;
    }
    th,td{
        padding: 10px;
    }
</style>

<h1>Stock List</h1>
<a href="{{route('stocks.create')}}">Add Stock</a>
@if(session('success'))
    <div class="alert">{{session('success')}}</div>
@endif

<table>
    <thead>
        <tr>
            <th>Id</th>
            <th>Name</th>
            <th>Image</th>
            <th>Price</th>
            <th>Description</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach ($stocks as $stock)
            <tr>
                <td>{{$stock->id}}</td>
                <td>
                    @if($stock->image)
                        <img src="{{asset('uploads/products/'.$stock->image)}}" alt="" width="50px">
                    @else
                        No Image
                    @endif                
                </td>
                <td>{{$stock->name}}</td>
                <td>{{$stock->price}}</td>
                <td>{{$stock->description}}</td>
                <td>
                    <a href="{{route('stocks.edit', $stock->id)}}">Edit</a>
                    <form action="{{route('stocks.destroy', $stock->id)}}" method="POST" onsubmit="return confirm('Are you sure');">
                        @csrf 
                        @method('DELETE')
                        <button type="submit">Delete</button>
                    </form>
                    <a href="{{route('stocks.show', $stock->id)}}">View</a>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>