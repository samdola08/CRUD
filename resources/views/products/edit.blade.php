<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<style>
    .form {
        border: 2px solid;
        padding: 10px;
        margin: 5px;
        box-sizing: border-box;
    }
</style>

<h1>Edit Product</h1>

<form action="{{route('products.update', $product->id)}}" method="POST" enctype="multipart/form-data">

    @csrf
    @method('PATCH')

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif


    <div class="mb-3">
        <label for="name">Name</label>
        <input type="text" name="name" class="form-control" value="{{$product->name}}">
    </div>

    <div class="mb-3">
        <label for="">Current Image</label>
        @if($product->image)
        <img src="{{asset('uploads/products/'.$product->image)}}" width="100px" alt="">
        @endif
    </div>
    <div class="mb-3">
        <label for="">New Image</label>
        <input type="file" name="image" class="form-control">
    </div>

    <div class="mb-3">
        <label for="category">Category</label>
        <input type="text" name="category" class="form-control" value="{{$product->category}}">
    </div>
    <div class="mb-3">
        <label for="price">Price</label>
        <input type="text" name="price" class="form-control" value="{{$product->price}}">
    </div>
    <div class="mb-3">
        <label for="description">Description</label>
        <textarea name="description">{{$product->description}}</textarea>
    </div>

    <div class="mb-3">
        <label for="stock">Stock</label>
        <input type="number" name="stock" value="{{$product->stock}}" class="form-control">
    </div>
    <button>Update</button>
    <a href="{{route('products.index')}}" class="btn btn-secondary">Back</a>
</form>