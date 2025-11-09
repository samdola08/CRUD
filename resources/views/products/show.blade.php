<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">

<div class="container">
    <h1>Product Deteails</h1>
    <a href="{{route('products.index')}}" class="btn btn-secondary">Back</a>
    <div class="mb-3">
        <strong>Name:</strong>
        <p>{{$product->name}}</p>
    </div>
    <div class="mb-3">
        <strong>Image</strong>
        @if($product->image)
            <img src="{{asset('uploads/products/'.$product->image)}}" alt="" width="100px">
        @else 
            <p>No Photo</p>
        @endif
    </div>

    <div class="mb-3">
        <strong>Price</strong>
        <p>{{$product->price}}</p>
    </div>
    <div class="mb-3">
        <strong>Stock:</strong>
        <p>{{$product->stock}}</p>
    </div>
    <div class="mb-3">
        <strong>Category</strong>
        <p>{{$product->category}}</p>
    </div>
    <div class="mb-3">
        <strong>Description</strong>
        <p>{{$product->description}}</p>
    </div>
</div>