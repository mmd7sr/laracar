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
            <li><a class="dropdown-item" href="{{route('cars.index')}}">List all cars</a></li>
            <li><a class="dropdown-item" href="{{ route('cars.create') }}">Create a new car</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <!-- <form  method="GET" action="{{ route('brands.index') }}" class="d-flex" role="search">
        <input class="form-control me-2" name="search"  type="text" value="{{ request('search') }}" placeholder="Search" aria-label="Search"/>
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form> -->
      <form method="GET" action="{{ route('models.index') }}" class="row mb-3">

    <div class="col-md-4">
        <input 
            type="text" 
            name="search" 
            class="form-control"
            placeholder="Search model..."
            value="{{ request('search') }}"
        >
    </div>

    <div class="col-md-4">
        <select name="brand" class="form-control">
            <option value="">All Brands</option>
            @foreach($brands as $brand)
                <option 
                    value="{{ $brand->id }}"
                    {{ request('brand') == $brand->id ? 'selected' : '' }}
                >
                    {{ $brand->name }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="col-md-4">
        <button type="submit" class="btn btn-primary">
            Filter
        </button>
    </div>

</form>

    </div>
  </div>
</nav>