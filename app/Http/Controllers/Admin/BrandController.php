<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use Illuminate\Http\Request;

class BrandController extends Controller
{
 public function index(Request $request)
{
    $query = Brand::query();

    // سرچ
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // paginate + حفظ search
    $brands = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    return view('admin.brand.index', compact('brands'));
}

    public function create()
    {
        return view('admin.brand.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'brandName' => ['required', 'string', 'max:255'],
        ]);

        Brand::create([
            'name' => $request->brandName,
        ]);

        return redirect()->route('brands.index')->with('success', 'Brand created successfully.');
    }

    public function edit(Brand $brand)
    {
        return view('admin.brand.edit', compact('brand'));
    }

    public function update(Request $request, Brand $brand)
    {
        $request->validate([
            'brandName' => ['required', 'string', 'max:255'],
        ]);

        $brand->update([
            'name' => $request->brandName,
        ]);

        return redirect()->route('brands.index')->with('success', 'Brand updated successfully.');
    }

    public function destroy(Brand $brand)
    {
        $brand->delete();

        return redirect()->route('brands.index')->with('success', 'Brand deleted successfully.');
    }
}
