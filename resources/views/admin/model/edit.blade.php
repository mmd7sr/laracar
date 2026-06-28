 @extends('layout.admin')
@section('content')
 <h1>Edit Model</h1>
  <form action="{{ route('models.update' , $model->id) }}" method="post">
    @csrf
    @method('PUT')
  <div class="mb-3">
    <label for="modelName" class="form-label">Model name</label>
    <input value="{{ $model->name }}" placeholder="{{ $model->name }}" name="modelName" type="text" class="form-control" id="modelName">
  </div>
  @if(!empty($brands))
  <div class="mb-3">
    <label for="brandId" class="form-label">Brand name</label>
    <select name="brandId" class="form-control" id="brandId">
      @foreach($brands as $brand)
        <option value="{{ $brand->id }}" {{ $model->brand_id == $brand->id ? 'selected' : '' }}>
          {{ $brand->name }}
        </option>
      @endforeach
    </select>
  </div>
  @endif
  <button type="submit" class="btn btn-primary">Submit</button>
</form>
@endsection