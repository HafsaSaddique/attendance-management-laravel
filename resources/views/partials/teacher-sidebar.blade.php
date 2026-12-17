<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
  <a class="sidebar-brand d-flex align-items-center bg-gradient-primary justify-content-center" href="{{ route('teacher.dashboard') }}">
    <div class="sidebar-brand-icon"><img src="{{ asset('img/logo/attnlg.jpg') }}"></div>
    <div class="sidebar-brand-text mx-3">AMS</div>
  </a>
  <hr class="sidebar-divider my-0">
  <li class="nav-item {{ request()->routeIs('teacher.dashboard') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('teacher.dashboard') }}">
      <i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
  </li>

  <hr class="sidebar-divider">
  <div class="sidebar-heading">Students</div>
  @include('partials.sidebar-item', ['id' => 'navStudents', 'icon' => 'fas fa-user-graduate', 'label' => 'Manage Students',
    'links' => ['View Students' => route('teacher.students.index')]])

  <hr class="sidebar-divider">
  <div class="sidebar-heading">Attendance</div>
  @include('partials.sidebar-item', ['id' => 'navAttendance', 'icon' => 'fa fa-calendar-alt', 'label' => 'Manage Attendance',
    'links' => [
      'Take Attendance' => route('teacher.attendance.create'),
      'View Class Attendance' => route('teacher.attendance.class'),
      'View Student Attendance' => route('teacher.attendance.student'),
      "Today's Report (Excel)" => route('teacher.attendance.download'),
    ]])

  <hr class="sidebar-divider">
</ul>
