@extends('layouts.teacher')

@section('title', 'All Students')
@section('heading')All Students in ({{ $teacher->schoolClass->class_name }} - {{ $teacher->classArm->class_arm_name }}) Class @endsection

@section('content')
<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">All Students</h6></div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
      <thead class="thead-light">
        <tr><th>#</th><th>First Name</th><th>Last Name</th><th>Other Name</th><th>Admission No</th><th>Class</th><th>Class Arm</th></tr>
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
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
@endsection
