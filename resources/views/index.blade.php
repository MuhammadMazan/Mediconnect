@extends('layouts.app')

@section('title', 'MediConnect - Smart Hospital & Doctor Appointment Booking')

@section('content')
  <section class="hero-section">
    <div class="hero-content">
      <h1>Smart Hospital & Doctor Appointment Booking</h1>
      <p>Find trusted Government and Private hospitals across Rahim Yar Khan, Bahawalpur, Multan, and Lahore. Book your OPD visit date online and receive an instant digital token slip to skip long waiting queues.</p>
      <div class="hero-actions">
        <a href="{{ url('/book-appointment') }}" class="btn btn-primary">Book Appointment</a>
        <a href="{{ url('/symptom-helper') }}" class="btn btn-secondary">Check Symptoms</a>
      </div>
    </div>
  </section>

  <section class="search-section">
    <h2>Find a Hospital</h2>
    <form class="search-form" action="{{ url('/hospitals') }}" method="GET">
      <div class="form-group">
        <label for="search-city">Select City</label>
        <select id="search-city" name="city" class="form-control">
          <option value="">All Cities</option>
          <option value="Rahim Yar Khan">Rahim Yar Khan</option>
          <option value="Bahawalpur">Bahawalpur</option>
          <option value="Multan">Multan</option>
          <option value="Lahore">Lahore</option>
        </select>
      </div>

      <div class="form-group">
        <label for="search-category">Hospital Category</label>
        <select id="search-category" name="category" class="form-control">
          <option value="">All Categories (Government & Private)</option>
          <option value="Government">Government</option>
          <option value="Private">Private</option>
        </select>
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-primary">Search Hospitals</button>
      </div>
    </form>
  </section>

  <section class="featured-hospitals">
    <h2>Featured Hospitals</h2>
    <div class="card-grid">
      @if(isset($featuredHospitals) && $featuredHospitals->count() > 0)
        @foreach($featuredHospitals as $hospital)
          <article class="hospital-card">
            <span class="badge {{ $hospital->category === 'Government' ? 'badge-govt' : 'badge-private' }}">{{ $hospital->category }}</span>
            <h3>{{ $hospital->name }}</h3>
            <p class="hospital-city"><strong>City:</strong> {{ $hospital->city }}</p>
            <p class="hospital-address"><strong>Address:</strong> {{ $hospital->address }}</p>
            <p class="hospital-depts"><strong>Key Departments:</strong> {{ $hospital->departments_list ?: 'General OPD' }}</p>
            <div class="card-actions">
              <a href="{{ url('/hospitals/' . $hospital->id) }}" class="btn btn-outline">View Details</a>
              <a href="{{ url('/book-appointment?hospital_id=' . $hospital->id) }}" class="btn btn-primary">Book Token</a>
            </div>
          </article>
        @endforeach
      @else
        <p>Sample hospitals will appear here once we run the database seeder in Step 2.</p>
      @endif
    </div>
  </section>

  <section class="how-it-works">
    <h2>How MediConnect Works</h2>
    <div class="steps-grid">
      <div class="step-item">
        <h3>1. Choose Hospital & Doctor</h3>
        <p>Filter hospitals by city or category, check doctor schedules, qualifications, and consultation fees.</p>
      </div>
      <div class="step-item">
        <h3>2. Select Your Visit Date</h3>
        <p>Pick an available OPD date and generate your token number with an estimated checkup time.</p>
      </div>
      <div class="step-item">
        <h3>3. Track Live Token & Visit</h3>
        <p>Monitor the "Now Serving" token number from your dashboard and arrive at the hospital right on time.</p>
      </div>
    </div>
  </section>
@endsection