@extends('layouts.teacher')

@section('title', 'Take Attendance')
@section('heading')Take Attendance (Today's Date: {{ $today }})@endsection

@section('content')
@if (! $activeSession)
  <div class="alert alert-warning">There is no active Session and Term. Ask the administrator to activate one before taking attendance.</div>
@else
  <div class="alert alert-info">
    Active session: <b>{{ $activeSession->session_name }} - {{ $activeSession->term->term_name }} Term</b>.
    @if ($taken->isNotEmpty())
      Attendance for today has already been taken; you can change it and save again.
    @endif
  </div>
@endif

<form method="POST" action="{{ route('teacher.attendance.store') }}">
  @csrf
  <div class="card mb-4">
    <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
      <h6 class="m-0 font-weight-bold text-primary">
        All Students in ({{ $teacher->schoolClass->class_name }} - {{ $teacher->classArm->class_arm_name }}) Class
      </h6>
      <h6 class="m-0 font-weight-bold text-danger">Note: <i>Tick the checkbox of each student who is present</i></h6>
    </div>
    <div class="table-responsive p-3">
      <table class="table align-items-center table-flush table-hover">
        <thead class="thead-light">
          <tr>
            <th>#</th><th>First Name</th><th>Last Name</th><th>Other Name</th><th>Admission No</th>
            <th>Class</th><th>Class Arm</th>
            <th><label class="mb-0"><input type="checkbox" id="checkAll"> Present</label></th>
          </tr>
        </thead>
        <tbody>
          @forelse ($students as $student)
            <tr>
              <td>{{ $loop->iteration }}</td>
              <td>{{ $student->first_name }}</td>
              <td>{{ $student->last_name }}</td>
              <td>{{ $student->other_name }}</td>
              <td>{{ $student->admission_number }}</td>
              <td>{{ $teacher->schoolClass->class_name }}</td>
              <td>{{ $teacher->classArm->class_arm_name }}</td>
              <td>
                <input type="checkbox" name="present[]" value="{{ $student->id }}" class="form-control present-box"
                  @checked(old('present') ? in_array($student->id, old('present')) : ($taken[$student->id] ?? false))>
              </td>
            </tr>
          @empty
            <tr><td colspan="8"><div class="alert alert-danger mb-0">No Record Found!</div></td></tr>
          @endforelse
        </tbody>
      </table>
      @if ($students->isNotEmpty() && $activeSession)
        <button type="submit" class="btn btn-primary">{{ $taken->isNotEmpty() ? 'Update Attendance' : 'Take Attendance' }}</button>
      @endif
    </div>
  </div>
</form>
@endsection

@push('scripts')
<script>
  $('#checkAll').on('change', function () { $('.present-box').prop('checked', this.checked); });
</script>
@endpush
