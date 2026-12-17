@extends('layouts.teacher')

@section('title', 'View Class Attendance')
@section('heading', 'View Class Attendance')

@section('content')
<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">View Class Attendance</h6></div>
  <div class="card-body">
    <form method="GET" action="{{ route('teacher.attendance.class') }}">
      <div class="form-group row mb-3">
        <div class="col-xl-6">
          <label class="form-control-label">Select Date<span class="text-danger ml-2">*</span></label>
          <input type="date" class="form-control" name="date" required value="{{ $date ?? now()->toDateString() }}">
        </div>
      </div>
      <button type="submit" class="btn btn-primary">View Attendance</button>
      @if ($date)
        <a href="{{ route('teacher.attendance.download', ['date' => $date]) }}" class="btn btn-success">
          <i class="fas fa-file-excel"></i> Download (Excel)
        </a>
      @endif
    </form>
  </div>
</div>

@if ($date)
  @if ($records->isEmpty())
    <div class="alert alert-danger">No Record Found for {{ $date }}!</div>
  @else
    @include('teacher.attendance._records-table', ['records' => $records, 'title' => 'Class Attendance on '.$date])
  @endif
@endif
@endsection
