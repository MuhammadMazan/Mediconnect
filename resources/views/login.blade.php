@extends('layouts.app')

@section('title', 'Login - MediConnect')

@section('content')
  <section class="auth-section" style="max-width: 480px; margin: 30px auto; background: #ffffff; padding: 28px; border-radius: 8px; border: 1px solid #cbd5e1;">
    <h1>Login to MediConnect</h1>
    <p>Sign in using your Patient, Doctor, or Admin account.</p>

    <!-- Login Form -->
    <form action="{{ url('/login') }}" method="POST">
      @csrf

      <div class="form-group">
        <label for="email">Email Address</label>
        <input
          type="email"
          id="email"
          name="email"
          class="form-control"
          value="{{ old('email') }}"
          placeholder="e.g., patient@mediconnect.pk"
          required
        >
      </div>

      <div class="form-group">
        <label for="password">Password</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          placeholder="Enter your password"
          required
        >
      </div>

      <div class="form-group" style="display: flex; align-items: center; gap: 8px;">
        <input type="checkbox" id="remember" name="remember" value="1">
        <label for="remember" style="margin: 0; font-weight: normal;">Remember me</label>
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-primary" style="width: 100%;">Login</button>
      </div>
    </form>

    <p style="margin-top: 15px; text-align: center;">
      New patient? <a href="{{ url('/register') }}">Create a Patient Account</a>
    </p>

    <!-- Demo Credentials Box for Easy Testing & Viva -->
    <div style="margin-top: 20px; padding: 14px; background-color: #f1f5f9; border-left: 4px solid #0284c7; font-size: 0.9rem;">
      <strong>Demo Accounts (Password: <code>password123</code>)</strong>
      <ul style="margin: 8px 0 0 18px; padding: 0;">
        <li><strong>Admin:</strong> admin@mediconnect.pk</li>
        <li><strong>Doctor:</strong> doctor@mediconnect.pk</li>
        <li><strong>Patient:</strong> patient@mediconnect.pk</li>
      </ul>
    </div>
  </section>
@endsection