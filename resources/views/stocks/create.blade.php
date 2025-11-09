
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .form{
            border: 2px solid;
            padding: 10px;
            margin: 5px;
            box-sizing: border-box;
        }
    </style>

    <h2>Add Stock</h2>
    <form action="{{route('stocks.store')}}" method="POST" enctype="multipart/form-data">
        @csrf 
        <div class="form">
            <div class="mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control col-3">
            </div>
            <div class="mb-3">
                <label for="image">Image</label>
                <input type="file" name="image" class="form-control col-3">
            </div>
            <div class="mb-3">
                <label for="price">Price</label>
                <input type="text" name="price" class="form-control col-3">
            </div>
 
            <div class="mb-3">
                <label for="description">Description</label>
                <textarea name="description" id="" class="form-control"></textarea>
            </div>
            <button>Save</button>
            <a href="{{route('stocks.index')}}">Back</a>
        </div>
    </form>