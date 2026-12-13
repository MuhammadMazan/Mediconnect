@extends('layouts.app')

@section('title', 'Patient Dashboard - MediConnect')

@section('content')
  <!-- 1. Dashboard Header & Quick Info -->
  <section class="hospital-card" style="margin-bottom: 24px; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 16px;">
    <div>
      <h1 style="margin-bottom: 6px;">Welcome, {{ $user->name }}</h1>
      <p style="margin: 0; color: #475569;">
        <strong>City:</strong> {{ $patient->city ?? 'N/A' }} |
        <strong>Age/Gender:</strong> {{ $patient->age ?? '-' }} yrs ({{ $patient->gender ?? '-' }}) |
        <strong>Blood Group:</strong> {{ $patient->blood_group ?? 'Not set' }} |
        <strong>Phone:</strong> {{ $patient->phone ?? 'N/A' }}
      </p>
    </div>
    <div>
      <a href="{{ url('/book-appointment') }}" class="btn btn-primary">+ Book New Appointment</a>
    </div>
  </section>

  <!-- Summary Counters -->
  <section class="steps-grid" style="margin-bottom: 28px;">
    <div class="step-item">
      <h3>Active Tokens</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #0284c7; margin: 4px 0;">
        {{ $upcomingAppointments->count() }}
      </p>
    </div>
    <div class="step-item">
      <h3>Past Visits</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #0f172a; margin: 4px 0;">
        {{ $pastAppointments->count() }}
      </p>
    </div>
    <div class="step-item">
      <h3>Medical Records</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #15803d; margin: 4px 0;">
        {{ $medicalRecords->count() }}
      </p>
    </div>
  </section>

  <!-- 2. Upcoming Appointments & Live Queue Tracker -->
  <section style="margin-bottom: 32px;">
    <h2>Upcoming Appointments & Live Queue Status</h2>
    @if($upcomingAppointments->count() > 0)
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: #ffffff;">
          <thead>
            <tr style="background: #f1f5f9; text-align: left;">
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Your Token</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Hospital & Doctor</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Date & Est. Time</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Live Queue ("Now Serving")</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Status</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($upcomingAppointments as $appt)
              <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  <strong style="font-size: 1.15rem; color: #0284c7;">#{{ $appt->token_number }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  <strong>{{ $appt->doctor->user->name }}</strong> ({{ $appt->doctor->specialty }})<br>
                  <span style="font-size: 0.9rem; color: #475569;">{{ $appt->hospital->name }}</span>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  {{ $appt->appointment_date->format('d M Y') }}<br>
                  <strong>{{ \Carbon\Carbon::parse($appt->estimated_time)->format('h:i A') }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  <span style="background: #e0f2fe; color: #0369a1; padding: 4px 8px; border-radius: 4px; font-weight: bold; font-size: 0.9rem;">
                    {{ $appt->live_status }}
                  </span>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1; text-transform: uppercase;">
                  <strong>{{ $appt->status }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                    <a href="{{ url('/appointments/' . $appt->id . '/slip') }}" class="btn btn-outline" style="padding: 6px 10px; font-size: 0.85rem;">
                      View Slip
                    </a>
                    @if($appt->status === 'booked')
                      <form action="{{ url('/appointments/' . $appt->id . '/cancel') }}" method="POST" style="display: inline;" onsubmit="return confirm('Cancel Token #{{ $appt->token_number }}?');">
                        @csrf
                        <button type="submit" class="btn btn-outline" style="padding: 6px 10px; font-size: 0.85rem; border-color: #dc2626; color: #dc2626;">
                          Cancel
                        </button>
                      </form>
                    @endif
                  </div>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="hospital-card">
        <p style="margin: 0;">You have no active appointments. <a href="{{ url('/book-appointment') }}">Book a token now</a>.</p>
      </div>
    @endif
  </section>

  <!-- 3. Medical Records & Prescriptions -->
  <section style="margin-bottom: 32px;">
    <h2>My Medical Records & Prescriptions</h2>
    @if($medicalRecords->count() > 0)
      <div class="card-grid">
        @foreach($medicalRecords as $record)
          <article class="hospital-card" style="border-left: 4px solid #15803d;">
            <span class="badge badge-govt">{{ $record->created_at->format('d M Y') }}</span>
            <h3>Diagnosis: {{ $record->diagnosis }}</h3>
            <p><strong>Doctor:</strong> {{ $record->doctor->user->name }} ({{ $record->doctor->specialty }})</p>
            <p><strong>Hospital:</strong> {{ $record->appointment->hospital->name ?? 'N/A' }}</p>
            <p style="margin-bottom: 4px;"><strong>Prescription:</strong></p>
            <div style="background: #f8fafc; padding: 10px; border: 1px solid #e2e8f0; border-radius: 4px; margin-bottom: 10px; font-size: 0.92rem;">
              {!! nl2br(e($record->prescription)) !!}
            </div>
            @if($record->notes)
              <p><strong>Doctor Notes:</strong> {{ $record->notes }}</p>
            @endif
            @if($record->next_visit_date)
              <p style="color: #0284c7; margin-bottom: 0;">
                <strong>Recommended Follow-Up:</strong> {{ $record->next_visit_date->format('d M Y') }}
              </p>
            @endif
          </article>
        @endforeach
      </div>
    @else
      <div class="hospital-card">
        <p style="margin: 0;">No medical records or prescriptions recorded yet.</p>
      </div>
    @endif
  </section>

  <!-- 4. Past Visits & Doctor Rating -->
  <section style="margin-bottom: 32px;">
    <h2>Appointment History & Doctor Ratings</h2>
    @if($pastAppointments->count() > 0)
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: #ffffff;">
          <thead>
            <tr style="background: #f1f5f9; text-align: left;">
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Date & Token</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Doctor & Hospital</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Status</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Rate Doctor</th>
            </tr>
          </thead>
          <tbody>
            @foreach($pastAppointments as $past)
              <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  {{ $past->appointment_date->format('d M Y') }}<br>
                  <strong>Token #{{ $past->token_number }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  <strong>{{ $past->doctor->user->name }}</strong><br>
                  <span style="font-size: 0.9rem; color: #475569;">{{ $past->hospital->name }}</span>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1; text-transform: uppercase;">
                  <strong>{{ $past->status }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  @if($past->status === 'completed')
                    @if($past->review)
                      <p style="margin: 0;">
                        <strong>Rated: {{ $past->review->rating }} / 5</strong>
                        @if($past->review->comment)
                          <br><span style="font-size: 0.9rem; color: #475569;">"{{ $past->review->comment }}"</span>
                        @endif
                      </p>
                    @else
                      <form action="{{ url('/appointments/' . $past->id . '/review') }}" method="POST" style="display: flex; flex-wrap: wrap; gap: 6px; align-items: center;">
                        @csrf
                        <select name="rating" class="form-control" style="width: auto; padding: 6px;" required>
                          <option value="5">5 - Excellent</option>
                          <option value="4">4 - Good</option>
                          <option value="3">3 - Average</option>
                          <option value="2">2 - Fair</option>
                          <option value="1">1 - Poor</option>
                        </select>
                        <input
                          type="text"
                          name="comment"
                          class="form-control"
                          style="width: 190px; padding: 6px;"
                          placeholder="Optional feedback..."
                        >
                        <button type="submit" class="btn btn-primary" style="padding: 6px 12px; font-size: 0.85rem;">
                          Submit
                        </button>
                      </form>
                    @endif
                  @else
                    <span style="color: #64748b; font-size: 0.9rem;">Rating available only for completed visits</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="hospital-card">
        <p style="margin: 0;">No past appointments found.</p>
      </div>
    @endif
  </section>

  <!-- 5. Update Patient Profile -->
  <section class="hospital-card" style="max-width: 680px;">
    <h2>Update My Profile</h2>
    <form action="{{ url('/patient/profile') }}" method="POST">
      @csrf

      <div class="form-group">
        <label for="prof-name">Full Name</label>
        <input type="text" id="prof-name" name="name" class="form-control" value="{{ old('name', $user->name) }}" required>
      </div>

      <div class="form-group">
        <label for="prof-phone">Phone Number</label>
        <input type="text" id="prof-phone" name="phone" class="form-control" value="{{ old('phone', $patient->phone) }}" required>
      </div>

      <div class="form-group">
        <label for="prof-gender">Gender</label>
        <select id="prof-gender" name="gender" class="form-control" required>
          @foreach(['Male', 'Female', 'Other'] as $g)
            <option value="{{ $g }}" {{ old('gender', $patient->gender) === $g ? 'selected' : '' }}>{{ $g }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="prof-age">Age (Years)</label>
        <input type="number" id="prof-age" name="age" class="form-control" min="1" max="120" value="{{ old('age', $patient->age) }}" required>
      </div>

      <div class="form-group">
        <label for="prof-blood">Blood Group</label>
        <select id="prof-blood" name="blood_group" class="form-control">
          <option value="">-- Select Blood Group --</option>
          @foreach(['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg)
            <option value="{{ $bg }}" {{ old('blood_group', $patient->blood_group) === $bg ? 'selected' : '' }}>{{ $bg }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="prof-city">City</label>
        <select id="prof-city" name="city" class="form-control" required>
          @foreach(['Rahim Yar Khan', 'Bahawalpur', 'Multan', 'Lahore'] as $cityName)
            <option value="{{ $cityName }}" {{ old('city', $patient->city) === $cityName ? 'selected' : '' }}>{{ $cityName }}</option>
          @endforeach
        </select>
      </div>

      <div class="form-group">
        <label for="prof-address">Home Address</label>
        <input type="text" id="prof-address" name="address" class="form-control" value="{{ old('address', $patient->address) }}">
      </div>

      <button type="submit" class="btn btn-primary">Save Profile Changes</button>
    </form>
  </section>
@endsection