@extends('layout.admin')

@section('content')
    <h1>Edit Brand</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('brands.update', $brand->id) }}" method="post">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="brandName" class="form-label">Brand Name</label>
            <input
                name="brandName"
                type="text"
                class="form-control"
                id="brandName"
                value="{{ old('brandName', $brand->name) }}"
            >
        </div>

        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
