@extends('layout.admin')

@section('content')

<h1>Create a new Model</h1>

<form action="{{ route('models.store') }}" method="post">
    @csrf

    <div class="mb-3">
        <label for="modelName" class="form-label">Model name</label>
        <input 
            name="modelName" 
            type="text" 
            class="form-control" 
            id="modelName"
            value="{{ old('modelName') }}"
        >
    </div>
 
    @if(!empty($brands))
    <div class="mb-3">
        <label for="brandId" class="form-label">Brand</label>

        <select name="brandId" class="form-control" id="brandId">

            <option value="">Select Brand</option>

            @foreach($brands as $brand)

                <option 
                    value="{{ $brand->id }}"
                    {{ old('brandId') == $brand->id ? 'selected' : '' }}
                >
                    {{ $brand->name }}
                </option>

            @endforeach

        </select>

    </div>
    @endif

    <button type="submit" class="btn btn-primary">
        Submit
    </button>

</form>

@endsection
