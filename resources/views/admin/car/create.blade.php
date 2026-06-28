@extends('layout.admin')

@section('content')
<div class="container">
    <h2 class="mb-4">Create Car</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('cars.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label class="form-label">Car Name</label>
            <input type="text" name="name" class="form-control" value="{{ old('name') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Model</label>
            <select name="model_id" class="form-control">
                <option value="">Select Model</option>
                @foreach($models as $model)
                    <option value="{{ $model->id }}" {{ old('model_id') == $model->id ? 'selected' : '' }}>
                        {{ $model->name }} ({{ $model->brand->name ?? '-' }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Year of Construction</label>
            <input type="number" name="year_of_construction" class="form-control" value="{{ old('year_of_construction') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Transmission</label>
            <select name="transmission" class="form-control">
                <option value="">Select Transmission</option>
                <option value="manual" {{ old('transmission') == 'manual' ? 'selected' : '' }}>Manual</option>
                <option value="automatic" {{ old('transmission') == 'automatic' ? 'selected' : '' }}>Automatic</option>
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Mileage</label>
            <input type="number" name="mileage" class="form-control" value="{{ old('mileage') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Asking Price</label>
            <input type="number" name="asking_price" class="form-control" value="{{ old('asking_price') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Color</label>
            <input type="text" name="color" class="form-control" value="{{ old('color') }}">
        </div>

        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ old('description') }}</textarea>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-control">
                <option value="">Select Status</option>
                <option value="available" {{ old('status') == 'available' ? 'selected' : '' }}>Available</option>
                <option value="sold" {{ old('status') == 'sold' ? 'selected' : '' }}>Sold</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Create Car</button>
    </form>
</div>
@endsection