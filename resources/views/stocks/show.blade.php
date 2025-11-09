<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<div class="cocntainer">
    <h1>Stock Details</h1>
    <a href="{{route('stocks.index')}}">Back</a>

    <div class="mb-3">
        <strong>Name :</strong>
        <p>{{$stock->name}}</p>
    </div>
    <div class="mb-3">
        <strong>Image</strong>
        @if($stock->image)
            <img src="{{asset('uploads/products/'.$stock->image)}}" alt="" width="100px">
        @else
        No PHoto
        @endif
    </div>
    <div class="mb-3">
        <strong>Price</strong>
        <p>{{$stock->price}}</p>
    </div>
    <div class="mb-3">
        <strong>Description</strong>
        <p>{{$stock->description}}</p>
    </div>
</div>