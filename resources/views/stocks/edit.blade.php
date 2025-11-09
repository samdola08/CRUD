<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
<style>
    .form {
        border: 2px solid;
        padding: 10px;
        margin: 5px;
        box-sizing: border-box;
    }
</style>
<div class="container">
    <h1>Edit Stock</h1>
    <form action="{{route('stocks.update', $stock->id)}}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" value="{{$stock->name}}">
        </div>
        <div class="mb-3">
            <label for="image">Image</label>
            @if($stock->image)
                <img src="{{asset('uploads/products/'.$stock->image)}}" alt="" width="100px">
            @endif
        </div>
        <div class="mb-3">
            <label for="price">Price</label>
            <input type="text" name="price" value="{{$stock->price}}">
        </div>
        <div class="mb-3">
            <label for="description">Description</label>
            <textarea name="description" id="">{{$stock->description}}</textarea>
        </div>
        <button>Update</button>
        <a href="{{route('stocks.index')}}">Back</a>
    </form>
</div>