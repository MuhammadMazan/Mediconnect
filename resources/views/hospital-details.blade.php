@extends('layouts.app')

@section('title', $hospital->name . ' - MediConnect')

@section('content')
  <!-- Hospital Overview Card -->
  <section class="hospital-card" style="margin-bottom: 24px;">
    <span class="badge {{ $hospital->category === 'Government' ? 'badge-govt' : 'badge-private' }}">
      {{ $hospital->category }}
    </span>
    <h1>{{ $hospital->name }}</h1>
    <p><strong>City:</strong> {{ $hospital->city }}</p>
    <p><strong>Address:</strong> {{ $hospital->address }}</p>
    <p><strong>Contact Phone:</strong> {{ $hospital->phone ?? 'Not available' }}</p>
    <p>{{ $hospital->description }}</p>

    <div class="card-actions" style="margin-top: 15px;">
      <a href="{{ url('/book-appointment?hospital_id=' . $hospital->id) }}" class="btn btn-primary">Book Appointment Here</a>
      <a href="{{ url('/hospitals') }}" class="btn btn-outline">Back to Hospitals</a>
    </div>
  </section>

  <!-- Departments Section -->
  <section style="margin-bottom: 28px;">
    <h2>Available Departments</h2>
    @if($hospital->departments->count() > 0)
      <div class="card-grid">
        @foreach($hospital->departments as $department)
          <div class="hospital-card">
            <h3>{{ $department->name }}</h3>
            <p>{{ $department->description ?? 'Outpatient consultation and diagnostic services.' }}</p>
          </div>
        @endforeach
      </div>
    @else
      <p>No departments listed yet for this hospital.</p>
    @endif
  </section>

  <!-- Doctors Practicing at This Hospital -->
  <section>
    <h2>Doctors at {{ $hospital->name }}</h2>
    @if($hospital->doctors->count() > 0)
      <div class="card-grid">
        @foreach($hospital->doctors as $doctor)
          <article class="hospital-card">
            <h3>{{ $doctor->user->name }}</h3>
            <p><strong>Specialty:</strong> {{ $doctor->specialty }}</p>
            <p><strong>Qualification:</strong> {{ $doctor->qualification }}</p>
            <p><strong>Experience:</strong> {{ $doctor->experience_years }} Years</p>
            <p><strong>Consultation Fee:</strong> Rs. {{ number_format($doctor->pivot->fee, 0) }}</p>

            <!-- OPD Schedule at this hospital -->
            @php
              $docSchedules = $hospital->schedules->where('doctor_id', $doctor->id);
            @endphp
            @if($docSchedules->count() > 0)
              <p><strong>OPD Timings:</strong></p>
              <ul style="margin: 4px 0 12px 18px; padding: 0;">
                @foreach($docSchedules as $sch)
                  <li>
                    {{ $sch->day_of_week }}:
                    {{ \Carbon\Carbon::parse($sch->start_time)->format('h:i A') }} -
                    {{ \Carbon\Carbon::parse($sch->end_time)->format('h:i A') }}
                  </li>
                @endforeach
              </ul>
            @endif

            <div class="card-actions">
              <a href="{{ url('/doctors/' . $doctor->id) }}" class="btn btn-outline">Doctor Profile</a>
              <a href="{{ url('/book-appointment?hospital_id=' . $hospital->id . '&doctor_id=' . $doctor->id) }}" class="btn btn-primary">Book Token</a>
            </div>
          </article>
        @endforeach
      </div>
    @else
      <p>No doctors are currently assigned to this hospital.</p>
    @endif
  </section>
@endsection