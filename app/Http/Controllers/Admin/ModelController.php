<?php

namespace App\Http\Controllers\Admin;

use App\Models\Model;
use App\Models\Brand;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;

class ModelController extends Controller
{
public function index(Request $request)
{
    $query = Model::with('brand');

    // search model name
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // filter by brand
    if ($request->filled('brand')) {
        $query->where('brand_id', $request->brand);
    }

    $models = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $brands = Brand::orderBy('name')->get();

    return view('admin.model.index', compact('models','brands'));
}
 public function create()
    {
       $brands = Brand::all();

    return view('admin.model.create', compact('brands'));
}


public function store(Request $request)
{
    
    $validatedData = $request->validate([
        'modelName' => ['required', 'string', 'max:255'],
        'brandId'   => ['required', 'exists:brands,id'], // چک میکنه برند حتما تو دیتابیس باشه
    ], [
        'brandId.exists' => 'The selected brand is invalid.',
    ]);


    Model::create([
        'name'     => $request->modelName,
        'brand_id' => $request->brandId,
    ]);

    // ۳. ریدایرکت با پیام موفقیت
    return redirect()
        ->route('models.index')
        ->with('success', 'Model created successfully!');
}

 public function show($id)
    {

        $model = Model::find($id);
        $brands = Brand::all();
        return view("admin.model.edit", compact("model", "brands") );
}
 public function update(Request $request,$id )
    {
        
        $model = Model::find($id);
        $brandId = $request->input("brandId");
        $modelName= $request->input("modelName");
        $model->update(["name"=> $modelName, "brand_id"=> $brandId]);
        return redirect()->route("models")->with("success","");
}
public function destroy(Model $model) { 
    $model->delete();
    return redirect()->route("models")->with("success","");
}
}
