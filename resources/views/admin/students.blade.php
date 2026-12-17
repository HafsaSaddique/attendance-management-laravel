@extends('layouts.admin')

@section('title', 'Create Students')
@section('heading', 'Create Students')

@section('content')
<div class="card mb-4">
  <div class="card-header py-3">
    <h6 class="m-0 font-weight-bold text-primary">{{ $editing ? 'Edit Student' : 'Create Student' }}</h6>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ $editing ? route('admin.students.update', $editing) : route('admin.students.store') }}">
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
          <label class="form-control-label">Other Name</label>
          <input type="text" class="form-control" name="other_name" value="{{ old('other_name', $editing?->other_name) }}">
        </div>
        <div class="col-xl-6">
          <label class="form-control-label">Admission Number<span class="text-danger ml-2">*</span></label>
          <input type="text" class="form-control" required name="admission_number" value="{{ old('admission_number', $editing?->admission_number) }}">
        </div>
      </div>
      @include('partials.class-arm-select', [
        'classId' => old('class_id', $editing?->class_id),
        'armId' => old('class_arm_id', $editing?->class_arm_id),
        'unassignedOnly' => false,
      ])
      <button type="submit" class="btn btn-primary">{{ $editing ? 'Update' : 'Save' }}</button>
      @if ($editing) <a href="{{ route('admin.students.index') }}" class="btn btn-secondary">Cancel</a> @endif
    </form>
  </div>
</div>

<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">All Students</h6></div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
      <thead class="thead-light">
        <tr>
          <th>#</th><th>First Name</th><th>Last Name</th><th>Other Name</th><th>Admission No</th>
          <th>Class</th><th>Class Arm</th><th>Date Created</th><th>Edit</th><th>Delete</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($students as $student)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $student->first_name }}</td>
            <td>{{ $student->last_name }}</td>
            <td>{{ $student->other_name }}</td>
            <td>{{ $student->admission_number }}</td>
            <td>{{ $student->schoolClass->class_name }}</td>
            <td>{{ $student->classArm->class_arm_name }}</td>
            <td class="text-nowrap">{{ $student->created_at?->format('Y-m-d') }}</td>
            <td><a href="{{ route('admin.students.edit', $student) }}"><i class="fas fa-fw fa-edit"></i></a></td>
            <td>@include('partials.delete-button', ['action' => route('admin.students.destroy', $student)])</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
