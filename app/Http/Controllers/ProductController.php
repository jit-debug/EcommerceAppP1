<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

// At the top
use App\Models\Product;
use Illuminate\Http\Request; // Make sure this is imported

// ...

// Show all products
public function index()
{
    $products = Product::latest()->paginate(10); // Get 10 products per page
    return view('products.index', compact('products'));
}

// Show the "create new product" form
public function create()
{
    return view('products.create');
}

// Store the new product in the database
public function store(Request $request)
{
    // 1. Validate the request
    $request->validate([
        'name' => 'required|string|max:255',
        'description' => 'nullable|string',
        'price' => 'required|numeric|min:0',
    ]);

    // 2. Create and save the product
    Product::create($request->all());

    // 3. Redirect back with a success message
    return redirect()->route('products.index')
                     ->with('success', 'Product created successfully.');
}

