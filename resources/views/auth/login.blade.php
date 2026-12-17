<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
  <link href="{{ asset('img/logo/attnlg.jpg') }}" rel="icon">
  <title>AMS - Login</title>
  <link href="{{ asset('vendor/fontawesome-free/css/all.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('vendor/bootstrap/css/bootstrap.min.css') }}" rel="stylesheet" type="text/css">
  <link href="{{ asset('css/ruang-admin.min.css') }}" rel="stylesheet">
</head>

<body class="bg-gradient-login">
  <div class="container-login">
    <div class="row justify-content-center">
      <div class="col-xl-10 col-lg-12 col-md-9">
        <div class="card shadow-sm my-5">
          <div class="card-body p-0">
            <div class="row">
              <div class="col-lg-12">
                <div class="login-form">
                  <h5 class="text-center">STUDENT ATTENDANCE SYSTEM</h5>
                  <div class="text-center">
                    <img src="{{ asset('img/logo/attnlg.jpg') }}" style="width:100px;height:100px">
                    <br><br>
                    <h1 class="h4 text-gray-900 mb-4">Login Panel</h1>
                  </div>

                  @include('partials.alerts')

                  <form class="user" method="POST" action="{{ route('login.attempt') }}">
                    @csrf
                    <div class="form-group">
                      <select required name="user_type" class="form-control mb-3">
                        <option value="">--Select User Roles--</option>
                        <option value="admin" @selected(old('user_type') === 'admin')>Administrator</option>
                        <option value="teacher" @selected(old('user_type') === 'teacher')>ClassTeacher</option>
                      </select>
                    </div>
                    <div class="form-group">
                      <input type="email" class="form-control" required name="email" value="{{ old('email') }}" placeholder="Enter Email Address">
                    </div>
                    <div class="form-group">
                      <input type="password" name="password" required class="form-control" placeholder="Enter Password">
                    </div>
                    <div class="form-group">
                      <button type="submit" class="btn btn-success btn-block">Login</button>
                    </div>
                  </form>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <script src="{{ asset('vendor/jquery/jquery.min.js') }}"></script>
  <script src="{{ asset('vendor/bootstrap/js/bootstrap.bundle.min.js') }}"></script>
  <script src="{{ asset('js/ruang-admin.min.js') }}"></script>
</body>
</html>
