@extends('layouts.teacher')

@section('title', 'View Student Attendance')
@section('heading', 'View Student Attendance')

@php($type = $filters['type'] ?? '')

@section('content')
<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">View Student Attendance</h6></div>
  <div class="card-body">
    <form method="GET" action="{{ route('teacher.attendance.student') }}">
      <div class="form-group row mb-3">
        <div class="col-xl-6">
          <label class="form-control-label">Select Student<span class="text-danger ml-2">*</span></label>
          <select required name="student_id" class="form-control mb-3">
            <option value="">--Select Student--</option>
            @foreach ($students as $student)
              <option value="{{ $student->id }}" @selected(($filters['student_id'] ?? null) == $student->id)>
                {{ $student->full_name }} ({{ $student->admission_number }})
              </option>
            @endforeach
          </select>
        </div>
        <div class="col-xl-6">
          <label class="form-control-label">Type<span class="text-danger ml-2">*</span></label>
          <select required name="type" id="typeSelect" class="form-control mb-3">
            <option value="">--Select--</option>
            <option value="all" @selected($type === 'all')>All</option>
            <option value="single" @selected($type === 'single')>By Single Date</option>
            <option value="range" @selected($type === 'range')>By Date Range</option>
          </select>
        </div>
      </div>

      <div class="form-group row mb-3 type-fields" data-type="single" style="display:none">
        <div class="col-xl-6">
          <label class="form-control-label">Select Date<span class="text-danger ml-2">*</span></label>
          <input type="date" class="form-control" name="date" value="{{ $filters['date'] ?? '' }}">
        </div>
      </div>
      <div class="form-group row mb-3 type-fields" data-type="range" style="display:none">
        <div class="col-xl-6">
          <label class="form-control-label">From Date<span class="text-danger ml-2">*</span></label>
          <input type="date" class="form-control" name="from" value="{{ $filters['from'] ?? '' }}">
        </div>
        <div class="col-xl-6">
          <label class="form-control-label">To Date<span class="text-danger ml-2">*</span></label>
          <input type="date" class="form-control" name="to" value="{{ $filters['to'] ?? '' }}">
        </div>
      </div>

      <button type="submit" class="btn btn-primary">View Attendance</button>
    </form>
  </div>
</div>

@if (! empty($filters['student_id']) && $type)
  @if ($records->isEmpty())
    <div class="alert alert-danger">No Record Found!</div>
  @else
    <div class="alert alert-info">
      Present: <b>{{ $records->where('status', true)->count() }}</b> of <b>{{ $records->count() }}</b> days
      ({{ round($records->where('status', true)->count() / $records->count() * 100) }}%)
    </div>
    @include('teacher.attendance._records-table', ['records' => $records, 'title' => 'Student Attendance'])
  @endif
@endif
@endsection

@push('scripts')
<script>
  // Show the date inputs that match the chosen "Type"
  function showTypeFields() {
    var type = $('#typeSelect').val();
    $('.type-fields').each(function () {
      var show = $(this).data('type') === type;
      $(this).toggle(show).find('input').prop('disabled', !show).prop('required', show);
    });
  }
  $('#typeSelect').on('change', showTypeFields);
  showTypeFields();
</script>
@endpush
