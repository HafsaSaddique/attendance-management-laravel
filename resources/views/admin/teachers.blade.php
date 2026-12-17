@extends('layouts.admin')

@section('title', 'Create Class Teachers')
@section('heading', 'Create Class Teachers')

@section('content')
<div class="card mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">{{ $editing ? 'Edit Class Teacher' : 'Create Class Teacher' }}</h6>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ $editing ? route('admin.teachers.update', $editing) : route('admin.teachers.store') }}">
      @csrf
      @if ($editing) @method('PUT') @endif
      <div class="form-group row mb-3">
        <div class="col-xl-6">
          <label class="form-control-label">Firstname<span class="text-danger ml-2">*</span></label>
          <input type="text" class="form-control" required name="first_name" value="{{ old('first_name', $editing?->first_name) }}">
        </div>
        <div class="col-xl-6">
          <label class="form-control-label">Lastname<span class="text-danger ml-2">*</span></label>
          <input type="text" class="form-control" required name="last_name" value="{{ old('last_name', $editing?->last_name) }}">
        </div>
      </div>
      <div class="form-group row mb-3">
        <div class="col-xl-6">
          <label class="form-control-label">Email Address<span class="text-danger ml-2">*</span></label>
          <input type="email" class="form-control" required name="email" value="{{ old('email', $editing?->email) }}">
        </div>
        <div class="col-xl-6">
          <label class="form-control-label">Phone No</label>
          <input type="text" class="form-control" name="phone_no" value="{{ old('phone_no', $editing?->phone_no) }}">
        </div>
      </div>
      @include('partials.class-arm-select', [
        'classId' => old('class_id', $editing?->class_id),
        'armId' => old('class_arm_id', $editing?->class_arm_id),
        'unassignedOnly' => true,
      ])
      @unless ($editing)
        <p class="text-muted small">The new teacher's password will be <b>{{ \App\Models\Teacher::DEFAULT_PASSWORD }}</b>.</p>
      @endunless
      <button type="submit" class="btn btn-primary">{{ $editing ? 'Update' : 'Save' }}</button>
      @if ($editing) <a href="{{ route('admin.teachers.index') }}" class="btn btn-secondary">Cancel</a> @endif
    </form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">All Class Teachers</h6></div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
      <thead class="thead-light">
        <tr>
          <th>#</th><th>First Name</th><th>Last Name</th><th>Email Address</th><th>Phone No</th>
          <th>Class</th><th>Class Arm</th><th>Date Created</th><th>Edit</th><th>Delete</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($teachers as $teacher)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $teacher->first_name }}</td>
            <td>{{ $teacher->last_name }}</td>
            <td>{{ $teacher->email }}</td>
            <td>{{ $teacher->phone_no }}</td>
            <td>{{ $teacher->schoolClass->class_name }}</td>
            <td>{{ $teacher->classArm->class_arm_name }}</td>
            <td class="text-nowrap">{{ $teacher->created_at?->format('Y-m-d') }}</td>
            <td><a href="{{ route('admin.teachers.edit', $teacher) }}"><i class="fas fa-fw fa-edit"></i></a></td>
            <td>@include('partials.delete-button', ['action' => route('admin.teachers.destroy', $teacher)])</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
