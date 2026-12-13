@extends('layouts.app')

@section('title', 'Symptom Helper - MediConnect')

@section('content')
  <section class="page-header">
    <h1>Smart Symptom Helper</h1>
    <p>Not sure which doctor to visit? Select your main symptom below to find the right medical specialist.</p>
  </section>

  <!-- Medical Disclaimer -->
  <div class="alert-warning" style="margin-bottom: 20px;">
    <strong>Important Note:</strong> This tool provides basic guidance for OPD booking only and is not a medical diagnosis. In case of a medical emergency, visit the nearest hospital emergency ward immediately.
  </div>

  <!-- Symptom Selection Form -->
  <section class="search-section">
    <form class="search-form" action="{{ url('/symptom-helper') }}" method="GET">
      <div class="form-group">
        <label for="symptom">Select Your Primary Symptom</label>
        <select id="symptom" name="symptom" class="form-control" required>
          <option value="">-- Choose a Symptom --</option>
          <option value="fever" {{ $selectedSymptom === 'fever' ? 'selected' : '' }}>
            Fever, Flu, Cough, or Body Aches
          </option>
          <option value="chest_pain" {{ $selectedSymptom === 'chest_pain' ? 'selected' : '' }}>
            Chest Tightness, High Blood Pressure, or Heart Palpitations
          </option>
          <option value="child_care" {{ $selectedSymptom === 'child_care' ? 'selected' : '' }}>
            Child / Infant Fever, Cold, or Vaccination Checkup
          </option>
          <option value="skin_allergy" {{ $selectedSymptom === 'skin_allergy' ? 'selected' : '' }}>
            Skin Rash, Itching, Acne, or Allergy
          </option>
        </select>
      </div>

      <div class="form-group" style="display: flex; gap: 8px;">
        <button type="submit" class="btn btn-primary">Find Specialist</button>
        <a href="{{ url('/symptom-helper') }}" class="btn btn-outline">Reset</a>
      </div>
    </form>
  </section>

  <!-- Recommendation Result -->
  @if($recommendedSpecialty)
    <section class="hospital-card" style="margin-top: 24px; margin-bottom: 24px; border-left: 4px solid #0284c7;">
      <h2>Recommended Specialist: {{ $recommendedSpecialty }}</h2>
      <p>{{ $advice }}</p>
      <a href="{{ url('/doctors?specialty=' . urlencode($recommendedSpecialty)) }}" class="btn btn-outline">
        View All {{ $recommendedSpecialty }}s
      </a>
    </section>

    <section class="featured-hospitals">
      <h2>Available {{ $recommendedSpecialty }} Doctors</h2>
      @if($matchingDoctors->count() > 0)
        <div class="card-grid">
          @foreach($matchingDoctors as $doctor)
            <article class="hospital-card">
              <span class="badge badge-private">{{ $doctor->specialty }}</span>
              <h3>{{ $doctor->user->name }}</h3>
              <p><strong>Qualification:</strong> {{ $doctor->qualification }}</p>
              <p><strong>Experience:</strong> {{ $doctor->experience_years }} Years</p>
              <p><strong>Hospitals:</strong> {{ $doctor->hospitals->pluck('name')->implode(', ') ?: 'N/A' }}</p>
              <div class="card-actions">
                <a href="{{ url('/doctors/' . $doctor->id) }}" class="btn btn-outline">View Profile</a>
                <a href="{{ url('/book-appointment?doctor_id=' . $doctor->id) }}" class="btn btn-primary">Book Token</a>
              </div>
            </article>
          @endforeach
        </div>
      @else
        <p>No active doctors found for this specialty right now.</p>
      @endif
    </section>
  @endif
@endsection