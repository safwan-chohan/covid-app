<!doctype html>
<html lang="en">
<head>
  <title>Covid &mdash; Website Template by Colorlib</title>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">    

  <link href="https://fonts.googleapis.com/css2?family=Mulish:wght@400;700;900&display=swap" rel="stylesheet">

  <link rel="stylesheet" href="{{ asset('icomoon/style.css') }}">

  <link rel="stylesheet" href="{{ asset('css/bootstrap.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/jquery-ui.css') }}">
  <link rel="stylesheet" href="{{ asset('css/owl.carousel.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">
  <link rel="stylesheet" href="{{ asset('css/owl.theme.default.min.css') }}">

  <link rel="stylesheet" href="{{ asset('css/jquery.fancybox.min.css') }}">

  <link rel="stylesheet" href="{{ asset('css/bootstrap-datepicker.css') }}">

  <link rel="stylesheet" href="{{ asset('flaticon/font/flaticon.css') }}">
  <link rel="stylesheet" href="{{ asset('flaticon-covid/font/flaticon.css') }}">

  <link rel="stylesheet" href="{{ asset('css/aos.css') }}">

  <link rel="stylesheet" href="{{ asset('css/style.css') }}">

</head>
<body data-spy="scroll" data-target=".site-navbar-target" data-offset="300">


  <div id="overlayer"></div>
  <div class="loader">
    <div class="spinner-border text-primary" role="status">
      <span class="sr-only">Loading...</span>
    </div>
  </div>


  <div class="site-wrap">

    <div class="site-mobile-menu site-navbar-target">
      <div class="site-mobile-menu-header">
        <div class="site-mobile-menu-close mt-3">
          <span class="icon-close2 js-menu-toggle"></span>
        </div>
      </div>
      <div class="site-mobile-menu-body"></div>
    </div>

    
<header class="site-navbar light js-sticky-header site-navbar-target" role="banner">
  <div class="container">
    <div class="row align-items-center">

      <!-- Logo -->
      <div class="col-6 col-xl-2">
        <div class="mb-0 site-logo">
          <a href="{{ url('/') }}" class="mb-0">Covid<span class="text-primary">.</span></a>
        </div>
      </div>

      <!-- Navigation Menu -->
      <div class="col-12 col-md-7 d-none d-xl-block">
        <nav class="site-navigation position-relative text-right" role="navigation">
            <ul class="site-menu main-menu js-clone-nav d-flex justify-content-center">
              @if(Auth::check())
                  @if(Auth::user()->role === 'admin')
                      <li><a href="{{ route('admin.dashboard') }}" class="nav-link">Home</a></li>
                  @elseif(Auth::user()->role === 'patient')
                      <li><a href="{{ route('patient.dashboard') }}" class="nav-link">Home</a></li>
                  @elseif(Auth::user()->role === 'hospital')
                      <li><a href="{{ route('hospital.dashboard') }}" class="nav-link">Home</a></li>
                  @endif
              @endif
              <li><a href="{{ route('info.page') }}" class="nav-link">Info</a></li>
            </ul>

        </nav>
      </div>

      <!-- User Info + Logout -->
      <div class="col-12 col-md-3 text-right d-flex justify-content-end align-items-center">
        <div class="user-info mr-3 text-muted small">
          Logged in as: <b>{{ Auth::user()->role }}</b> ({{ Auth::user()->name }})
        </div>
        <form action="{{ route('logout') }}" method="POST" style="margin:0;">
          @csrf
          <button type="submit" class="btn btn-sm btn-outline-danger">Logout</button>
        </form>
      </div>

      <!-- Mobile Menu -->
      <div class="col-6 d-inline-block d-xl-none ml-md-0 py-3">
        <a href="#" class="site-menu-toggle js-menu-toggle float-right">
          <span class="icon-menu h3 text-black"></span>
        </a>
      </div>
    </div>
  </div>
</header>

<div class="hero-v1">
  <div class="container">
    <div class="row align-items-center">
      <div class="col-lg-6 mr-auto text-center text-lg-left">
        <span class="d-block subheading">Covid-19 Awareness</span>
        <h1 class="heading mb-3">Stay Safe. Stay Home.</h1>
        <p class="mb-5">
          Protect yourself and your loved ones by following health guidelines: wear masks, wash hands frequently, and avoid crowded places.
        </p>
      </div>
      <div class="col-lg-6">
        <figure class="illustration">
          <img src="{{ asset('images/illustration.png') }}" alt="COVID-19 Awareness Illustration" class="img-fluid">
        </figure>
      </div>
      <div class="col-lg-6"></div>
    </div>
  </div>
</div>


