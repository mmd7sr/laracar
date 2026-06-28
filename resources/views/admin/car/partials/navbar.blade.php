<nav class="navbar navbar-expand-lg bg-body-tertiary">
  <div class="container-fluid">
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
            <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle activve" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Brands
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('brands.index')}}">List all brands</a></li>
            <li><a class="dropdown-item" href="{{route('brands.create')}}">Create a new brand</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Models
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('models.index')}}">List all models</a></li>
            <li><a class="dropdown-item" href="{{route('models.create')}}">Create a new model</a></li>
          </ul>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Cars
          </a>
          <ul class="dropdown-menu">
            <li><a class="dropdown-item" href="{{route('cars.index')}}">List all brands</a></li>
            <li><a class="dropdown-item" href="{{ route('cars.create') }}">Create a new car</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form method="GET" action="{{ route('cars.index') }}" class="row mb-4">

<div class="col-md-3">
<input
type="text"
name="search"
class="form-control"
placeholder="Search car..."
value="{{ request('search') }}"
>
</div>

<div class="col-md-3">
<select name="brand" class="form-control">

<option value="">All Brands</option>

@foreach($brands as $brand)
<option value="{{ $brand->id }}"
{{ request('brand') == $brand->id ? 'selected' : '' }}>
{{ $brand->name }}
</option>
@endforeach

</select>
</div>

<div class="col-md-3">
<select name="model" class="form-control">

<option value="">All Models</option>

@foreach($models as $model)
<option value="{{ $model->id }}"
{{ request('model') == $model->id ? 'selected' : '' }}>
{{ $model->name }}
</option>
@endforeach

</select>
</div>

<div class="col-md-2">
<select name="status" class="form-control">

<option value="">Status</option>

<option value="available"
{{ request('status') == 'available' ? 'selected' : '' }}>
Available
</option>

<option value="sold"
{{ request('status') == 'sold' ? 'selected' : '' }}>
Sold
</option>

</select>
</div>

<div class="col-md-1">
<button class="btn btn-primary w-100">
Search
</button>
</div>

</form>

    </div>
  </div>
</nav>