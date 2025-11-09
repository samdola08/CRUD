
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <style>
        .form{
            border: 2px solid;
            padding: 10px;
            margin: 5px;
            box-sizing: border-box;
        }
    </style>

    <h2>Add Product</h2>
    <form action="{{route('products.store')}}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="form">
            <div class="mb-3">
                <label for="name">Name</label>
                <input type="text" name="name" class="form-control col-5">
            </div>

            <div class="mb-3">
                <label for="image">Image</label>
                <input type="file" name="image" class="form-control col-5">
            </div>

            <div class="mb-3">
                <label for="category">Category</label>
                <input type="text" name="category" class="form-control col-2">
            </div>

            <div class="mb-3">
                <label for="price">Price</label>
                <input type="text" name="price" class="form-control col-2">
            </div>

            <div class="mb-3">
                <label for="description">Description</label>
                <textarea  name="description" class="form-control col-5"></textarea>
            </div>
            <div class="mb-3">
                <label for="stock">Stock</label>
                <input type="text" name="stock" class="form-control col-5">
            </div>
            <button class="btn btn-success">Save</button>
            <a href="{{route('products.index')}}" class="btn btn-secondary">Back</a>
        </div>
    </form>
