<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Stock;

class StockController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $stocks = Stock::all();
        return view ('stocks.index', compact('stocks'));

    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view ('stocks.create');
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
            'description' => 'required',
            'image' => 'nullable|image|mimes:jpg,jpeg,png',
        ]);

        $data = $request -> all();
        if ($request -> hasFile('image')){
            $fileName = time().'.'.$request -> image -> extension();
            $request->image->move(public_path('uploads/products'), $fileName);
            $data['image'] = $fileName;
        }
        Stock::create($data);
        return redirect()->route('stocks.index')->with('success', 'Product addes successfully');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $stock = Stock::findOrFail($id);
        return view('stocks.show', compact('stock'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $stock = Stock::findOrFail($id);
        return view ('stocks.edit', compact('stock'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
       $request->validate([
        'name' => 'required',
        'price' => 'required|numeric',
        'description' => 'required',
        'image' => 'nullable|image|mimes:jpg,jpeg,png',
       ]);

       $stock = Stock::findOrFail($id);
       $data = $request -> all();

       if($request->hasFile('image')){

            if($stock->image && file_exists(public_path('uploads/products/'.$stock->image))){
                unlink(public_path('uploads/products/'.$stock->image));
            }
           $fileName = time(). '.' . $request->image->extension();
           $request->image->move(public_path('uploades/products'), $fileName);
           $data['image'] = $fileName;
       }

       $stock -> update($data);
       return redirect()->route('stocks.index')->with('success', 'Stock Update');

    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $stock = Stock::findOrFail($id);
        $stock -> delete();

        return back()->with('success', 'Stock Delete');
    }
}
