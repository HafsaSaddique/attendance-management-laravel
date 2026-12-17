@extends('layouts.admin')

@section('title', 'Create Class')
@section('heading', 'Create Class')

@section('content')
<div class="card mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">{{ $editing ? 'Edit Class' : 'Create Class' }}</h6>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ $editing ? route('admin.classes.update', $editing) : route('admin.classes.store') }}">
      @csrf
      @if ($editing) @method('PUT') @endif
      <div class="form-group row mb-3">
        <div class="col-xl-6">
          <label class="form-control-label">Class Name<span class="text-danger ml-2">*</span></label>
          <input type="text" class="form-control" name="class_name" required
            value="{{ old('class_name', $editing?->class_name) }}" placeholder="Class Name">
        </div>
      </div>
      <button type="submit" class="btn btn-primary">{{ $editing ? 'Update' : 'Save' }}</button>
      @if ($editing) <a href="{{ route('admin.classes.index') }}" class="btn btn-secondary">Cancel</a> @endif
    </form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">All Classes</h6></div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
      <thead class="thead-light">
        <tr><th>#</th><th>Class Name</th><th>Edit</th><th>Delete</th></tr>
      </thead>
      <tbody>
        @foreach ($classes as $class)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $class->class_name }}</td>
            <td><a href="{{ route('admin.classes.edit', $class) }}"><i class="fas fa-fw fa-edit"></i></a></td>
            <td>@include('partials.delete-button', ['action' => route('admin.classes.destroy', $class)])</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
