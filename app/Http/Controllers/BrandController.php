<?php

namespace App\Http\Controllers;

use App\Models\Brand;

use Illuminate\Http\Request;

class BrandController extends Controller
{
    public function index()
    {
        $brands = Brand::withCount('products')->orderBy('name')->paginate(25);
        return view('brands.index', compact('brands'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255|unique:brands,name',
        ]);

        $brand = Brand::create($validated);

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'brand'   => $brand
            ]);
        }

        return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
    }
}
