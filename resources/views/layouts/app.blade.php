<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <link href="{{ asset('img/logo/attnlg.jpg') }}" rel="icon">
  <title>@yield('title', 'Dashboard') - AMS</title>
  <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('vendor/datatables/dataTables.bootstrap4.min.css') }}" rel="stylesheet">
  <link href="{{ asset('css/ruang-admin.min.css') }}" rel="stylesheet">
</head>

<body id="page-top">
  <div id="wrapper">
    {{-- Sidebar (admin or teacher, chosen by the child layout) --}}
    @yield('sidebar')

    <div id="content-wrapper" class="d-flex flex-column">
      <div id="content">
        @include('partials.topbar')

        <div class="container-fluid" id="container-wrapper">
          <div class="d-sm-flex align-items-center justify-content-between mb-4">
            <h1 class="h3 mb-0 text-gray-800">@yield('heading')</h1>
            <ol class="breadcrumb">
              <li class="breadcrumb-item"><a href="@yield('home_url')">Home</a></li>
              <li class="breadcrumb-item active" aria-current="page">@yield('title')</li>
            </ol>
          </div>

          @include('partials.alerts')

          @yield('content')
        </div>
      </div>

      <footer class="sticky-footer bg-white">
        <div class="container my-auto">
          <div class="copyright text-center my-auto">
            <span>&copy; {{ date('Y') }} - Developed by UIIT STUDENT OF 4rth SEMESTER</span>
          </div>
        </div>
      </footer>
    </div>
  </div>

  <a class="scroll-to-top rounded" href="#page-top"><i class="fas fa-angle-up"></i></a>

  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('vendor/jquery-easing/jquery.easing.min.js') }}"></script>
  <script src="{{ asset('js/ruang-admin.min.js') }}"></script>
  <script src="{{ asset('vendor/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('vendor/datatables/dataTables.bootstrap4.min.js') }}"></script>
  <script>
    $(function () {
      $('#dataTableHover').DataTable();
    });

    // Fill a "Class Arm" <select> with the arms of the chosen class (AJAX).
    // Used on the Teachers and Students forms.
    function loadClassArms(classSelect) {
      var armSelect = document.getElementById(classSelect.dataset.armsTarget);
      var selected = armSelect.dataset.selected || '';
      armSelect.innerHTML = '<option value="">--Select Class Arm--</option>';
      if (!classSelect.value) return;

      var url = classSelect.dataset.armsUrl.replace('__CLASS__', classSelect.value);
      $.getJSON(url, function (arms) {
        arms.forEach(function (arm) {
          var opt = new Option(arm.class_arm_name, arm.id, false, String(arm.id) === String(selected));
          armSelect.add(opt);
        });
      });
    }
    $(function () {
      $('select[data-arms-target]').each(function () { if (this.value) loadClassArms(this); });
    });
  </script>
  @stack('scripts')
</body>
</html>
