  @extends('layout.admin')
   @include('admin.model.partials.navbar')
<table class="table">

<thead>
<tr>
    <th>ID</th>
    <th>Model Name</th>
    <th>Brand</th>
    <th>Operations</th>
</tr>
</thead>

<tbody>

@foreach($models as $model)

<tr>

<td>{{ $model->id }}</td>

<td>{{ $model->name }}</td>

<td>{{ $model->brand->name ?? '-' }}</td>

<td class="d-flex gap-2">

<a href="{{ route('models.edit',$model->id) }}" class="btn btn-sm btn-primary">
Edit
</a>

<form action="{{ route('models.destroy',$model->id) }}" method="POST">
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
    {{ $models->links() }}
</div>
