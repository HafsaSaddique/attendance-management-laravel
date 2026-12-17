<ul class="navbar-nav sidebar sidebar-light accordion" id="accordionSidebar">
  <a class="sidebar-brand d-flex align-items-center bg-gradient-primary justify-content-center" href="{{ route('admin.dashboard') }}">
    <div class="sidebar-brand-icon"><img src="{{ asset('img/logo/attnlg.jpg') }}"></div>
    <div class="sidebar-brand-text mx-3">AMS</div>
  </a>
  <hr class="sidebar-divider my-0">
  <li class="nav-item {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}">
    <a class="nav-link" href="{{ route('admin.dashboard') }}">
      <i class="fas fa-fw fa-tachometer-alt"></i><span>Dashboard</span></a>
  </li>

  <hr class="sidebar-divider">
  <div class="sidebar-heading">Class and Class Arms</div>
  @include('partials.sidebar-item', ['id' => 'navClasses', 'icon' => 'fas fa-chalkboard', 'label' => 'Manage Classes',
    'links' => ['Create Class' => route('admin.classes.index')]])
  @include('partials.sidebar-item', ['id' => 'navArms', 'icon' => 'fas fa-code-branch', 'label' => 'Manage Class Arms',
    'links' => ['Create Class Arms' => route('admin.class-arms.index')]])

  <hr class="sidebar-divider">
  <div class="sidebar-heading">Teachers</div>
  @include('partials.sidebar-item', ['id' => 'navTeachers', 'icon' => 'fas fa-chalkboard-teacher', 'label' => 'Manage Teachers',
    'links' => ['Create Class Teachers' => route('admin.teachers.index')]])

  <hr class="sidebar-divider">
  <div class="sidebar-heading">Students</div>
  @include('partials.sidebar-item', ['id' => 'navStudents', 'icon' => 'fas fa-user-graduate', 'label' => 'Manage Students',
    'links' => ['Create Students' => route('admin.students.index')]])

  <hr class="sidebar-divider">
  <div class="sidebar-heading">Session &amp; Term</div>
  @include('partials.sidebar-item', ['id' => 'navSessions', 'icon' => 'fa fa-calendar-alt', 'label' => 'Manage Session & Term',
    'links' => ['Create Session and Term' => route('admin.session-terms.index')]])

  <hr class="sidebar-divider">
</ul>
