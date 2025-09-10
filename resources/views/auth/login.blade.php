<!doctype html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <title>{{ ucfirst($role) }} Login</title>
  <meta name="viewport" content="width=device-width,initial-scale=1">

  <!-- ThemeWagon Covid Theme Fonts & CSS -->
  <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- Login Section -->
  <div class="site-section bg-light">
    <div class="container">
      <div class="row justify-content-center">
        <div class="col-md-6">

          <div class="card shadow border-0 rounded-lg">
            <div class="card-body p-5">
              <h2 class="section-heading text-center mb-4">
                {{ ucfirst($role) }} Login
              </h2>

              <!-- Error Messages -->
              @if ($errors->any())
                <div class="alert alert-danger">
                  @foreach ($errors->all() as $e) 
                    <div>{{ $e }}</div> 
                  @endforeach
                </div>
              @endif

              <!-- Login Form -->
              <form method="POST" action="{{ route('login',$role) }}">
                @csrf
                <div class="form-group mb-3">
                  <input type="email" name="email" 
                         class="form-control" 
                         placeholder="Email" 
                         value="{{ old('email') }}" required>
                </div>
                <div class="form-group mb-4">
                  <input type="password" name="password" 
                         class="form-control" 
                         placeholder="Password" required>
                </div>
                <button type="submit" class="btn btn-primary btn-block">
                  Login
                </button>
              </form>

              <!-- Footer Text -->
              <p class="text-center text-muted mt-4 mb-0">
                Not registered? 
                <a href="{{ route('register.form',$role) }}">
                  Create an account
                </a>
              </p>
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
