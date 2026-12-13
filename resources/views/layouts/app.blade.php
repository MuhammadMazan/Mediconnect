<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>@yield('title', 'MediConnect - Smart Hospital & Doctor Appointment Booking')</title>
  <link rel="stylesheet" href="{{ asset('css/style.css') }}">
</head>
<body>

  <!-- Shared Header & Navigation Bar -->
  <header class="site-header">
    <div class="header-container">
      <a href="{{ url('/') }}" class="brand-logo">MediConnect</a>
      <nav class="main-nav" aria-label="Main Navigation">
        <ul class="nav-list">
          <li><a href="{{ url('/') }}" class="nav-link {{ request()->is('/') ? 'active' : '' }}">Home</a></li>
          <li><a href="{{ url('/hospitals') }}" class="nav-link {{ request()->is('hospitals*') ? 'active' : '' }}">Hospitals</a></li>
          <li><a href="{{ url('/doctors') }}" class="nav-link {{ request()->is('doctors*') ? 'active' : '' }}">Doctors</a></li>
          <li><a href="{{ url('/symptom-helper') }}" class="nav-link {{ request()->is('symptom-helper') ? 'active' : '' }}">Symptom Helper</a></li>
          <li><a href="{{ url('/book-appointment') }}" class="nav-link {{ request()->is('book-appointment') ? 'active' : '' }}">Book Appointment</a></li>
          <li><a href="{{ url('/about') }}" class="nav-link {{ request()->is('about') ? 'active' : '' }}">About</a></li>
          <li><a href="{{ url('/contact') }}" class="nav-link {{ request()->is('contact') ? 'active' : '' }}">Contact</a></li>

          @guest
            <!-- Links shown when nobody is logged in -->
            <li><a href="{{ url('/login') }}" class="nav-link {{ request()->is('login') ? 'active' : '' }}">Login</a></li>
            <li><a href="{{ url('/register') }}" class="nav-link {{ request()->is('register') ? 'active' : '' }}">Register</a></li>
          @else
            <!-- Dashboard link based on the logged-in user's role -->
            @if(auth()->user()->role === 'patient')
              <li><a href="{{ url('/patient-dashboard') }}" class="nav-link {{ request()->is('patient-dashboard') ? 'active' : '' }}">Dashboard</a></li>
            @elseif(auth()->user()->role === 'doctor')
              <li><a href="{{ url('/doctor-dashboard') }}" class="nav-link {{ request()->is('doctor-dashboard') ? 'active' : '' }}">Dashboard</a></li>
            @elseif(auth()->user()->role === 'admin')
              <li><a href="{{ url('/admin-dashboard') }}" class="nav-link {{ request()->is('admin-dashboard') ? 'active' : '' }}">Admin Panel</a></li>
            @endif
            <li>
              <form action="{{ url('/logout') }}" method="POST" style="display:inline;">
                @csrf
                <button type="submit" class="nav-link" style="background:none; border:none; cursor:pointer; font-family:inherit;">Logout</button>
              </form>
            </li>
          @endguest
        </ul>
      </nav>
    </div>
  </header>

  <!-- Main Content Area -->
  <main class="main-content">

    <!-- Success Alert Box -->
    @if(session('success'))
      <div class="alert-warning" style="background-color:#dcfce7; border-color:#15803d; color:#14532d;" role="alert">
        <strong>Success:</strong> {{ session('success') }}
      </div>
    @endif

    <!-- Error Alert Box -->
    @if(session('error'))
      <div class="alert-warning" style="background-color:#fee2e2; border-color:#dc2626; color:#7f1d1d;" role="alert">
        <strong>Error:</strong> {{ session('error') }}
      </div>
    @endif

    <!-- Validation Error List -->
    @if($errors->any())
      <div class="alert-warning" style="background-color:#fee2e2; border-color:#dc2626; color:#7f1d1d;" role="alert">
        <strong>Please fix the following errors:</strong>
        <ul style="margin-top:6px; margin-bottom:0;">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <!-- Each page's unique HTML goes here -->
    @yield('content')

  </main>

  <!-- Shared Footer -->
  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-about">
        <h3>MediConnect</h3>
        <p>Smart Hospital and Doctor Appointment Booking System for Rahim Yar Khan, Bahawalpur, Multan, and Lahore.</p>
      </div>
      <div class="footer-links">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{ url('/hospitals') }}">Find Hospitals</a></li>
          <li><a href="{{ url('/doctors') }}">Find Doctors</a></li>
          <li><a href="{{ url('/symptom-helper') }}">Symptom Helper</a></li>
          <li><a href="{{ url('/book-appointment') }}">Book Appointment</a></li>
        </ul>
      </div>
      <div class="footer-dashboards">
        <h4>Portals</h4>
        <ul>
          <li><a href="{{ url('/patient-dashboard') }}">Patient Dashboard</a></li>
          <li><a href="{{ url('/doctor-dashboard') }}">Doctor Dashboard</a></li>
          <li><a href="{{ url('/admin-dashboard') }}">Admin Dashboard</a></li>
        </ul>
      </div>
    </div>
    <p class="copyright">© 2026 MediConnect University Project. All rights reserved.</p>
  </footer>

  <script src="{{ asset('js/app.js') }}"></script>
</body>
</html>