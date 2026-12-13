@extends('layouts.app')

@section('title', $doctor->user->name . ' - MediConnect')

@section('content')
  <!-- Doctor Profile Header Card -->
  <section class="hospital-card" style="margin-bottom: 24px;">
    <span class="badge badge-private">{{ $doctor->specialty }}</span>
    <h1>{{ $doctor->user->name }}</h1>
    <p><strong>Qualification:</strong> {{ $doctor->qualification }}</p>
    <p><strong>Experience:</strong> {{ $doctor->experience_years }} Years</p>
    <p><strong>Department:</strong> {{ $doctor->department->name ?? 'General OPD' }}</p>
    <p>
      <strong>Patient Rating:</strong>
      @if($doctor->reviews_count > 0)
        {{ number_format($doctor->reviews_avg_rating, 1) }} / 5 ({{ $doctor->reviews_count }} {{ $doctor->reviews_count === 1 ? 'review' : 'reviews' }})
      @else
        No reviews yet
      @endif
    </p>
    <p>{{ $doctor->bio ?? 'Experienced specialist providing patient-centered outpatient consultations.' }}</p>

    <div class="card-actions" style="margin-top: 15px;">
      <a href="{{ url('/book-appointment?doctor_id=' . $doctor->id) }}" class="btn btn-primary">Book Appointment</a>
      <a href="{{ url('/doctors') }}" class="btn btn-outline">Back to Doctors</a>
    </div>
  </section>

  <!-- Practicing Hospitals & Fees -->
  <section style="margin-bottom: 28px;">
    <h2>Practicing Hospitals & Consultation Fees</h2>
    @if($doctor->hospitals->count() > 0)
      <div class="card-grid">
        @foreach($doctor->hospitals as $hosp)
          <div class="hospital-card">
            <span class="badge {{ $hosp->category === 'Government' ? 'badge-govt' : 'badge-private' }}">
              {{ $hosp->category }}
            </span>
            <h3>{{ $hosp->name }}</h3>
            <p><strong>City:</strong> {{ $hosp->city }}</p>
            <p><strong>Address:</strong> {{ $hosp->address }}</p>
            <p><strong>Consultation Fee:</strong> Rs. {{ number_format($hosp->pivot->fee, 0) }}</p>
            <div class="card-actions">
              <a href="{{ url('/book-appointment?hospital_id=' . $hosp->id . '&doctor_id=' . $doctor->id) }}" class="btn btn-primary">
                Book at This Hospital
              </a>
            </div>
          </div>
        @endforeach
      </div>
    @else
      <p>No hospitals linked to this doctor yet.</p>
    @endif
  </section>

  <!-- Weekly OPD Schedule -->
  <section style="margin-bottom: 28px;">
    <h2>Weekly OPD Schedule</h2>
    @if($doctor->schedules->count() > 0)
      <table style="width: 100%; border-collapse: collapse; background: #ffffff;">
        <thead>
          <tr style="background: #f1f5f9; text-align: left;">
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Day</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Hospital</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">OPD Timings</th>
          </tr>
        </thead>
        <tbody>
          @foreach($doctor->schedules as $schedule)
            <tr>
              <td style="padding: 10px; border: 1px solid #cbd5e1;"><strong>{{ $schedule->day_of_week }}</strong></td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $schedule->hospital->name }} ({{ $schedule->hospital->city }})</td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                {{ \Carbon\Carbon::parse($schedule->start_time)->format('h:i A') }} -
                {{ \Carbon\Carbon::parse($schedule->end_time)->format('h:i A') }}
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    @else
      <p>No weekly schedule published yet.</p>
    @endif
  </section>

  <!-- Patient Reviews Section -->
  <section>
    <h2>Patient Reviews ({{ $doctor->reviews_count }})</h2>
    @if($doctor->reviews->count() > 0)
      <div class="card-grid">
        @foreach($doctor->reviews as $review)
          <article class="hospital-card">
            <p><strong>{{ $review->patient->user->name ?? 'Patient' }}</strong> — Rating: <strong>{{ $review->rating }} / 5</strong></p>
            <p>{{ $review->comment ?? 'No written comment.' }}</p>
            <p style="font-size: 0.85rem; color: #64748b;">{{ $review->created_at->format('d M Y') }}</p>
          </article>
        @endforeach
      </div>
    @else
      <p>No patient reviews yet for this doctor.</p>
    @endif
  </section>
@endsection