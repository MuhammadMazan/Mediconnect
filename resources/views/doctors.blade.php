@extends('layouts.app')

@section('title', 'Doctors Directory - MediConnect')

@section('content')
  <section class="page-header">
    <h1>Find a Doctor</h1>
    <p>Search verified specialists across Government and Private hospitals and book your OPD token.</p>
  </section>

  <!-- Doctor Search & Filter Form -->
  <section class="search-section">
    <form class="search-form" action="{{ url('/doctors') }}" method="GET">
      <div class="form-group">
        <label for="city">City</label>
        <select id="city" name="city" class="form-control">
          <option value="">All Cities</option>
          @foreach(['Rahim Yar Khan', 'Bahawalpur', 'Multan', 'Lahore'] as $cityName)
            <option value="{{ $cityName }}" {{ request('city') === $cityName ? 'selected' : '' }}>
              {{ $cityName }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="specialty">Specialty</label>
        <select id="specialty" name="specialty" class="form-control">
          <option value="">All Specialties</option>
          @foreach($specialties as $spec)
            <option value="{{ $spec }}" {{ request('specialty') === $spec ? 'selected' : '' }}>
              {{ $spec }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="hospital_id">Hospital</label>
        <select id="hospital_id" name="hospital_id" class="form-control">
          <option value="">All Hospitals</option>
          @foreach($hospitals as $hosp)
            <option value="{{ $hosp->id }}" {{ request('hospital_id') == $hosp->id ? 'selected' : '' }}>
              {{ $hosp->name }} ({{ $hosp->city }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="search">Doctor Name</label>
        <input
          type="text"
          id="search"
          name="search"
          class="form-control"
          value="{{ request('search') }}"
          placeholder="e.g., Dr. Ahmed"
        >
      </div>

      <div class="form-group" style="display: flex; gap: 8px;">
        <button type="submit" class="btn btn-primary">Search</button>
        <a href="{{ url('/doctors') }}" class="btn btn-outline">Reset</a>
      </div>
    </form>
  </section>

  <!-- Doctors Card Grid -->
  <section class="featured-hospitals">
    @if($doctors->count() > 0)
      <div class="card-grid">
        @foreach($doctors as $doctor)
          <article class="hospital-card">
            <span class="badge badge-private">{{ $doctor->specialty }}</span>
            <h3>{{ $doctor->user->name }}</h3>
            <p><strong>Qualification:</strong> {{ $doctor->qualification }}</p>
            <p><strong>Experience:</strong> {{ $doctor->experience_years }} Years</p>
            <p>
              <strong>Rating:</strong>
              @if($doctor->reviews_count > 0)
                {{ number_format($doctor->reviews_avg_rating, 1) }} / 5 ({{ $doctor->reviews_count }} {{ $doctor->reviews_count === 1 ? 'review' : 'reviews' }})
              @else
                No reviews yet
              @endif
            </p>

            <!-- Hospitals & Consultation Fees -->
            <p><strong>Hospitals & Fee:</strong></p>
            @if($doctor->hospitals->count() > 0)
              <ul style="margin: 4px 0 12px 18px; padding: 0;">
                @foreach($doctor->hospitals as $hosp)
                  <li>
                    {{ $hosp->name }} ({{ $hosp->city }}) — <strong>Rs. {{ number_format($hosp->pivot->fee, 0) }}</strong>
                  </li>
                @endforeach
              </ul>
            @else
              <p>Not assigned to any hospital yet.</p>
            @endif

            <div class="card-actions">
              <a href="{{ url('/doctors/' . $doctor->id) }}" class="btn btn-outline">View Profile</a>
              <a href="{{ url('/book-appointment?doctor_id=' . $doctor->id) }}" class="btn btn-primary">Book Token</a>
            </div>
          </article>
        @endforeach
      </div>
    @else
      <p>No doctors matched your search filters. Try clicking <strong>Reset</strong>.</p>
    @endif
  </section>
@endsection