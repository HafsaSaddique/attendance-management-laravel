@extends('layouts.admin')

@section('title', 'Create Class Arms')
@section('heading', 'Create Class Arms')

@section('content')
<div class="card mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">{{ $editing ? 'Edit Class Arm' : 'Create Class Arm' }}</h6>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ $editing ? route('admin.class-arms.update', $editing) : route('admin.class-arms.store') }}">
      @csrf
      @if ($editing) @method('PUT') @endif
      <div class="form-group row mb-3">
        <div class="col-xl-6">
          <label class="form-control-label">Select Class<span class="text-danger ml-2">*</span></label>
          <select required name="class_id" class="form-control mb-3">
            <option value="">--Select Class--</option>
            @foreach ($classes as $class)
              <option value="{{ $class->id }}" @selected(old('class_id', $editing?->class_id) == $class->id)>{{ $class->class_name }}</option>
            @endforeach
          </select>
        </div>
        <div class="col-xl-6">
          <label class="form-control-label">Class Arm Name<span class="text-danger ml-2">*</span></label>
          <input type="text" class="form-control" name="class_arm_name" required
            value="{{ old('class_arm_name', $editing?->class_arm_name) }}" placeholder="Class Arm Name">
        </div>
      </div>
      <button type="submit" class="btn btn-primary">{{ $editing ? 'Update' : 'Save' }}</button>
      @if ($editing) <a href="{{ route('admin.class-arms.index') }}" class="btn btn-secondary">Cancel</a> @endif
    </form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">All Class Arms</h6></div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
      <thead class="thead-light">
        <tr><th>#</th><th>Class Name</th><th>Class Arm Name</th><th>Status</th><th>Edit</th><th>Delete</th></tr>
      </thead>
      <tbody>
        @foreach ($arms as $arm)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $arm->schoolClass->class_name }}</td>
            <td>{{ $arm->class_arm_name }}</td>
            <td>{{ $arm->is_assigned ? 'Assigned' : 'UnAssigned' }}</td>
            <td><a href="{{ route('admin.class-arms.edit', $arm) }}"><i class="fas fa-fw fa-edit"></i></a></td>
            <td>@include('partials.delete-button', ['action' => route('admin.class-arms.destroy', $arm)])</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
