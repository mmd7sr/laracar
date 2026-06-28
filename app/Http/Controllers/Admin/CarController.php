<?php

namespace App\Http\Controllers\Admin;



use App\Http\Controllers\Controller;
use App\Models\Car;
use App\Models\Model;
use App\Models\Brand;
use Illuminate\Http\Request;

class CarController extends Controller
{
 public function index(Request $request)
{
    $query = Car::with(['model.brand']);

    // search
    if ($request->filled('search')) {
        $query->where('name', 'like', '%' . $request->search . '%');
    }

    // filter brand
    if ($request->filled('brand')) {
        $query->whereHas('model', function ($q) use ($request) {
            $q->where('brand_id', $request->brand);
        });
    }

    // filter model
    if ($request->filled('model')) {
        $query->where('model_id', $request->model);
    }

    // filter status
    if ($request->filled('status')) {
        $query->where('status', $request->status);
    }

    $cars = $query
        ->latest()
        ->paginate(10)
        ->withQueryString();

    $brands = Brand::orderBy('name')->get();
    $models = Model::orderBy('name')->get();

    return view('admin.car.index', compact('cars','brands','models'));
}
public function create()
{
    $models = Model::with('brand')->orderBy('name')->get();

    return view('admin.car.create', compact('models'));
}


public function store(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',
        'model_id' => 'required|exists:models,id',
        'year_of_construction' => 'required|digits:4|integer|min:1900|max:' . date('Y'),
        'transmission' => 'required|in:manual,automatic',
        'mileage' => 'required|integer|min:0',
        'asking_price' => 'required|numeric|min:0',
        'color' => 'required|string|max:100',
        'description' => 'nullable|string',
        'status' => 'required|in:available,sold',
    ]);

    Car::create([
        'name' => $request->name,
        'model_id' => $request->model_id,
        'year_of_construction' => $request->year_of_construction,
        'transmission' => $request->transmission,
        'mileage' => $request->mileage,
        'asking_price' => $request->asking_price,
        'color' => $request->color,
        'description' => $request->description,
        'status' => $request->status,
    ]);

    return redirect()
        ->route('cars.index')
        ->with('success', 'Car created successfully.');
}

//  public function show($id)
//     {

// $car = Car::find($id);

//         return view("admin.car.edit", compact("car") );
// }
//  public function update(Request $request,$id )
//     {
//         $car = Car::find($id);
//         $car->update(["name"=> $request->input("brandName")]);
//         return redirect()->route("cars")->with("success","");
// }

// public function destroy(Car $car) { 
//     $car->delete();
// return redirect()->route("cars")->with("success","");
// }
}