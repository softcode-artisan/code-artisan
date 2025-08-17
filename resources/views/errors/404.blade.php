<!DOCTYPE html>
<html lang="en">


<!-- errors-404.html  21 Nov 2019 04:05:02 GMT -->
<head>
  <meta charset="UTF-8">
  <meta content="width=device-width, initial-scale=1, maximum-scale=1, shrink-to-fit=no" name="viewport">
  <title>AGROVET - ERROR PAGE </title>
  <!-- General CSS Files -->
  <link rel="stylesheet" href="{{ asset('static/assets/css/app.min.css') }}">
  <link rel="stylesheet" href="{{ asset('static/assets/bundles/bootstrap-social/bootstrap-social.css') }}">
  <!-- Template CSS -->
  <link rel="stylesheet" href="{{ asset('static/assets/css/style.css') }}">
  <link rel="stylesheet" href="{{ asset('static/assets/css/components.css') }}">
  <!-- Custom style CSS -->
  <link rel="stylesheet" href="{{ asset('static/assets/css/custom.css') }}">
  <link rel='shortcut icon' type='image/x-icon' href='assets/img/favicon.ico' />
</head>

<body>
  <div class="loader"></div>
  <div id="app">
    <section class="section">
      <div class="container mt-5">
        <div class="page-error">
          <div class="page-inner">
            <h1>404</h1>
            <div class="page-description">
              The page you were looking for could not be found.
            </div>
            <div class="page-search">
              <form>
                <div class="form-group floating-addon floating-addon-not-append">
                  <div class="input-group">
                    <div class="input-group-prepend">
                      <div class="input-group-text">
                        <i class="fas fa-search"></i>
                      </div>
                    </div>
                    <input type="text" class="form-control" placeholder="Search">
                    <div class="input-group-append">
                      <button class="btn btn-primary btn-lg">
                        Search
                      </button>
                    </div>
                  </div>
                </div>
              </form>
              <div class="mt-3">
                @auth
                  @php
                    $role = Auth::user()->role;
                    $redirectUrl = '/dashboard';

                    if ($role === 'admin') {
                        $redirectUrl = '/admin/dashboard';
                    } elseif ($role === 'agronomist') {
                        $redirectUrl = '/agronomist/dashboard';
                    }elseif ($role === 'user') {
                        $redirectUrl = '/user/dashboard';
                    }
                  @endphp
                  
                  <p>Redirecting you to your dashboard...</p>
                  <script>
                    setTimeout(() => {
                      window.location.href = "{{ $redirectUrl }}";
                    }, 2000); // 2 seconds delay before redirect
                  </script>
                @else
                  <p><a href="{{ route('logout') }}">Login</a> to access your dashboard.</p>
                @endauth
                    {{-- <a href="{{url('logout')}}">Start Session</a> --}}
              </div>
            </div>
          </div>
        </div>
      </div>
    </section>
  </div>
  <!-- General JS Scripts -->
<script src="{{ asset('static/assets/js/app.min.js') }}"></script>
  <!-- JS Libraies -->
  <!-- Page Specific JS File -->
  <!-- Template JS File -->
<script src="{{ asset('static/assets/js/scripts.js') }}"></script>
  <!-- Custom JS File -->
<script src="{{ asset('static/assets/js/custom.js') }}"></script>
</body>


<!-- auth-login.html  21 Nov 2019 03:49:32 GMT -->
</html>