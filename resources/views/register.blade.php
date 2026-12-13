@extends('layouts.app')

@section('title', 'Patient Registration - MediConnect')

@section('content')
  <section class="auth-section" style="max-width: 620px; margin: 30px auto; background: #ffffff; padding: 28px; border-radius: 8px; border: 1px solid #cbd5e1;">
    <h1>Patient Registration</h1>
    <p>Create your patient account to book doctor tokens and view your prescriptions online.</p>

    <!-- Patient Registration Form -->
    <form action="{{ url('/register') }}" method="POST">
      @csrf

      <div class="form-group">
        <label for="name">Full Name</label>
        <input
          type="text"
          id="name"
          name="name"
          class="form-control"
          value="{{ old('name') }}"
          placeholder="Enter your full name"
          required
        >
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input
          type="email"
          id="email"
          name="email"
          class="form-control"
          value="{{ old('email') }}"
          placeholder="e.g., ali@example.com"
          required
        >
      </div>

      <div class="form-group">
        <label for="phone">Phone Number</label>
        <input
          type="text"
          id="phone"
          name="phone"
          class="form-control"
          value="{{ old('phone') }}"
          placeholder="e.g., 0300-1234567"
          required
        >
      </div>

      <div class="form-group">
        <label for="gender">Gender</label>
        <select id="gender" name="gender" class="form-control" required>
          <option value="">Select Gender</option>
          <option value="Male" {{ old('gender') === 'Male' ? 'selected' : '' }}>Male</option>
          <option value="Female" {{ old('gender') === 'Female' ? 'selected' : '' }}>Female</option>
          <option value="Other" {{ old('gender') === 'Other' ? 'selected' : '' }}>Other</option>
        </select>
      </div>

      <div class="form-group">
        <label for="age">Age (Years)</label>
        <input
          type="number"
          id="age"
          name="age"
          class="form-control"
          value="{{ old('age') }}"
          min="1"
          max="120"
          placeholder="e.g., 24"
          required
        >
      </div>

      <div class="form-group">
        <label for="blood_group">Blood Group (Optional)</label>
        <select id="blood_group" name="blood_group" class="form-control">
          <option value="">Select Blood Group</option>
          @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $group)
            <option value="{{ $group }}" {{ old('blood_group') === $group ? 'selected' : '' }}>{{ $group }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="city">City</label>
        <select id="city" name="city" class="form-control" required>
          <option value="">Select City</option>
          @foreach(['Rahim Yar Khan', 'Bahawalpur', 'Multan', 'Lahore'] as $cityName)
            <option value="{{ $cityName }}" {{ old('city') === $cityName ? 'selected' : '' }}>{{ $cityName }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="address">Home Address (Optional)</label>
        <input
          type="text"
          id="address"
          name="address"
          class="form-control"
          value="{{ old('address') }}"
          placeholder="e.g., Model Town, Rahim Yar Khan"
        >
      </div>

      <div class="form-group">
        <label for="password">Password (Minimum 6 characters)</label>
        <input
          type="password"
          id="password"
          name="password"
          class="form-control"
          placeholder="Create a password"
          required
        >
      </div>

      <div class="form-group">
        <label for="password_confirmation">Confirm Password</label>
        <input
          type="password"
          id="password_confirmation"
          name="password_confirmation"
          class="form-control"
          placeholder="Re-enter your password"
          required
        >
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-primary" style="width: 100%;">Create Patient Account</button>
      </div>
    </form>

    <p style="margin-top: 15px; text-align: center;">
      Already have an account? <a href="{{ url('/login') }}">Login here</a>
    </p>
  </section>
@endsection