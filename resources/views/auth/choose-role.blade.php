<!doctype html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <title>Choose Role</title>
    <meta name="viewport" content="width=device-width,initial-scale=1">

    <!-- ThemeWagon Covid Theme Fonts & CSS -->
    <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/style.css') }}">
  </head>
  <body>

    <!-- Header Section -->
    <div class="site-section bg-light">
      <div class="container">
        <div class="row justify-content-center text-center mb-5">
          <div class="col-md-8">
            <h2 class="section-heading">Select Your Role</h2>
            <p class="lead text-muted">Please choose how you want to login</p>
          </div>
        </div>

        <!-- Role Cards -->
        <div class="row justify-content-center">
          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 text-center p-4">
              <div class="card-body">
                <h5 class="card-title">Admin</h5>
                <a href="{{ route('login.form','admin') }}" class="btn btn-primary btn-block">Login as Admin</a>
              </div>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 text-center p-4">
              <div class="card-body">
                <h5 class="card-title">Patient</h5>
                <a href="{{ route('login.form','patient') }}" class="btn btn-primary btn-block">Login as Patient</a>
              </div>
            </div>
          </div>

          <div class="col-md-4 mb-4">
            <div class="card h-100 shadow-sm border-0 text-center p-4">
              <div class="card-body">
                <h5 class="card-title">Hospital Faculty</h5>
                <a href="{{ route('login.form','hospital') }}" class="btn btn-primary btn-block">Login as Faculty</a>
              </div>
            </div>
          </div>
        </div>

      </div>
    </div>

    <!-- JS (Bootstrap + Theme JS if needed) -->
    <script src="{{ asset('js/jquery-3.3.1.min.js') }}"></script>
    <script src="{{ asset('js/bootstrap.min.js') }}"></script>
    <script src="{{ asset('js/main.js') }}"></script>
  </body>
</html>
