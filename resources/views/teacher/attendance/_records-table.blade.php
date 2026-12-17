{{-- Attendance records table. $records, $title --}}
<div class="card mb-4">
  <div class="card-header py-3"><h6 class="m-0 font-weight-bold text-primary">{{ $title }}</h6></div>
  <div class="table-responsive p-3">
    <table class="table align-items-center table-flush table-hover" id="dataTableHover">
      <thead class="thead-light">
        <tr>
          <th>#</th><th>First Name</th><th>Last Name</th><th>Other Name</th><th>Admission No</th>
          <th>Class</th><th>Class Arm</th><th>Session</th><th>Term</th><th>Status</th><th>Date</th>
        </tr>
      </thead>
      <tbody>
        @foreach ($records as $r)
          <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $r->student->first_name }}</td>
            <td>{{ $r->student->last_name }}</td>
            <td>{{ $r->student->other_name }}</td>
            <td>{{ $r->student->admission_number }}</td>
            <td>{{ $r->schoolClass->class_name }}</td>
            <td>{{ $r->classArm->class_arm_name }}</td>
            <td>{{ $r->sessionTerm->session_name }}</td>
            <td>{{ $r->sessionTerm->term->term_name }}</td>
            <td>
              @if ($r->status)
                <span class="badge badge-success">Present</span>
              @else
                <span class="badge badge-danger">Absent</span>
              @endif
            </td>
            <td class="text-nowrap">{{ $r->date_taken }}</td>
          </tr>
        @endforeach
      </tbody>
    </table>
  </div>
</div>
