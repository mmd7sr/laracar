@extends('layout.admin')

@section('content')
    <h1>Brands</h1>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('brands.store') }}" method="post">
        @csrf
        <div class="mb-3">
            <label for="brandName" class="form-label">Brand Name</label>
            <input
                name="brandName"
                type="text"
                class="form-control"
                id="brandName"
                value="{{ old('brandName') }}"
            >
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
    </form>
@endsection
