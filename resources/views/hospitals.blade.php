@extends('layouts.app')

@section('title', 'Hospitals Directory - MediConnect')

@section('content')
  <section class="page-header">
    <h1>Hospitals Directory</h1>
    <p>Browse Government and Private hospitals across Rahim Yar Khan, Bahawalpur, Multan, and Lahore.</p>
  </section>

  <!-- Search & Filter Form -->
  <section class="search-section">
    <form class="search-form" action="{{ url('/hospitals') }}" method="GET">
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
        <label for="category">Category</label>
        <select id="category" name="category" class="form-control">
          <option value="">All Categories</option>
          <option value="Government" {{ request('category') === 'Government' ? 'selected' : '' }}>Government</option>
          <option value="Private" {{ request('category') === 'Private' ? 'selected' : '' }}>Private</option>
        </select>
      </div>

      <div class="form-group">
        <label for="search">Hospital Name or Address</label>
        <input
          type="text"
          id="search"
          name="search"
          class="form-control"
          value="{{ request('search') }}"
          placeholder="Search hospital..."
        >
      </div>

      <div class="form-group" style="display: flex; gap: 8px;">
        <button type="submit" class="btn btn-primary">Filter</button>
        <a href="{{ url('/hospitals') }}" class="btn btn-outline">Reset</a>
      </div>
    </form>
  </section>

  <!-- Hospitals Card Grid -->
  <section class="featured-hospitals">
    @if($hospitals->count() > 0)
      <div class="card-grid">
        @foreach($hospitals as $hospital)
          <article class="hospital-card">
            <span class="badge {{ $hospital->category === 'Government' ? 'badge-govt' : 'badge-private' }}">
              {{ $hospital->category }}
            </span>
            <h3>{{ $hospital->name }}</h3>
            <p class="hospital-city"><strong>City:</strong> {{ $hospital->city }}</p>
            <p class="hospital-address"><strong>Address:</strong> {{ $hospital->address }}</p>
            <p><strong>Phone:</strong> {{ $hospital->phone ?? 'N/A' }}</p>
            <p class="hospital-depts">
              <strong>Departments:</strong>
              {{ $hospital->departments->pluck('name')->implode(', ') ?: 'General OPD' }}
            </p>
            <div class="card-actions">
              <a href="{{ url('/hospitals/' . $hospital->id) }}" class="btn btn-outline">View Details</a>
              <a href="{{ url('/book-appointment?hospital_id=' . $hospital->id) }}" class="btn btn-primary">Book Token</a>
            </div>
          </article>
        @endforeach
      </div>
    @else
      <p>No hospitals matched your search filters. Try clicking <strong>Reset</strong>.</p>
    @endif
  </section>
@endsection