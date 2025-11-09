<?php

namespace App\Http\Controllers;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $products = Product::all();
        return view ('products.index', compact('products'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('products.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());

        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'description' => 'required'
        ]);

        $data = $request -> only(['name', 'category', 'stock','price','description']);

        if ($request -> hasFile('image')){
            $fileName = time (). '.' . $request -> image -> extension();
            $request -> image -> move (public_path('uploads/products'), $fileName);
            $data['image'] = $fileName;
        }
        Product::create($data);

        return redirect()->route('products.index')->with('success', 'Product Added Successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $product = Product::findOrFail($id);
        return view('products.show', compact('product'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $product = Product::findorFail($id);
        return view ('products.edit', compact('product'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $request->validate([
            'name' => 'required',
            'price' => 'required|numeric',
            'stock' => 'required|integer',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
            'description' => 'required'
        ]);

        $product = Product::findOrFail($id);
        $data = $request -> all();

        if($request->hasFile('image')){

            if ($product->image && file_exists(public_path('uploads/products/'.$product->image))){
                unlink(public_path('uploads/products/'.$product->image));
            }
    
            $fileName = time() . '.'. $request->image->extension();
            $request->image->move(public_path('uploads/products'), $fileName);
            $data['image'] = $fileName;
        }

        $product->update($data);

        return redirect()->route('products.index')->with('success', 'Product Update');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $product = Product::findOrFail($id);
        $product->delete();

        return back()->with('success', 'Product Delete');
    }
}
