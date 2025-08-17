<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Store;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        //
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($store)
    {
        return view('stores.products.form', [
            'product' => new Product(),
            'page_meta' => [
                'title' => 'Create a Product',
                'description' => 'Create a New Product',
                'url' => route('stores.products.store', $store),
                'method' => 'POST',
                'btnText' => 'Create'
            ]
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request, Store $store)
    {
        $store->products()->create([
            'name' => $name = $request->name,
            'slug' => str($name)->slug(),
            'price' => $request->price
        ]);

        return to_route('stores.show', $store);
    }

    /**
     * Display the specified resource.
     */
    public function show(Store $store, Product $product)
    {
        return $product;
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Product $product)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Product $product)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Product $product)
    {
        //
    }
}
