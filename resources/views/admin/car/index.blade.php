@extends('layout.admin')
 @include('admin.brand.partials.navbar')
@section('content')
    <h1>cars</h1>

   <table class="table table-bordered">

<thead>
<tr>

<th>ID</th>
<th>Name</th>
<th>Brand</th>
<th>Model</th>
<th>Year</th>
<th>Price</th>
<th>Status</th>
<th>Actions</th>

</tr>
</thead>

<tbody>

@foreach($cars as $car)

<tr>

<td>{{ $car->id }}</td>

<td>{{ $car->name }}</td>

<td>{{ $car->model->brand->name ?? '-' }}</td>

<td>{{ $car->model->name ?? '-' }}</td>

<td>{{ $car->year_of_construction }}</td>

<td>${{ number_format($car->asking_price) }}</td>

<td>

@if($car->status == 'available')

<span class="badge bg-success">
Available
</span>

@else

<span class="badge bg-danger">
Sold
</span>

@endif

</td>

<td class="d-flex gap-2">

<a href="{{ route('cars.edit',$car->id) }}" class="btn btn-sm btn-primary">
Edit
</a>

<form action="{{ route('cars.destroy',$car->id) }}" method="POST">

@csrf
@method('DELETE')

<button class="btn btn-sm btn-danger">
Delete
</button>

</form>

</td>

</tr>

@endforeach

</tbody>

</table>

<div class="d-flex justify-content-center mt-4">
{{ $cars->links() }}
</div>
@endsection
