@extends('layouts.app')

@section('title', 'Doctor Dashboard - MediConnect')

@section('content')
  <!-- 1. Doctor Profile Summary Header -->
  <section class="hospital-card" style="margin-bottom: 24px;">
    <span class="badge badge-private">{{ $doctor->specialty }}</span>
    <h1 style="margin: 8px 0 6px 0;">{{ $user->name }}</h1>
    <p style="margin: 0 0 6px 0; color: #475569;">
      <strong>Qualification:</strong> {{ $doctor->qualification }} |
      <strong>Experience:</strong> {{ $doctor->experience_years }} Years |
      <strong>Department:</strong> {{ $doctor->department->name ?? 'General OPD' }}
    </p>
    <p style="margin: 0; color: #475569;">
      <strong>Rating:</strong>
      @if($doctor->reviews_count > 0)
        {{ number_format($doctor->reviews_avg_rating, 1) }} / 5 ({{ $doctor->reviews_count }} {{ $doctor->reviews_count === 1 ? 'review' : 'reviews' }})
      @else
        No reviews yet
      @endif
      | <strong>Hospitals:</strong> {{ $doctor->hospitals->pluck('name')->implode(', ') ?: 'None assigned' }}
    </p>
  </section>

  <!-- 2. Date & Hospital Filter for OPD Queue -->
  <section class="search-section" style="margin-bottom: 24px;">
    <form class="search-form" action="{{ url('/doctor-dashboard') }}" method="GET">
      <div class="form-group">
        <label for="date">OPD Queue Date</label>
        <input
          type="date"
          id="date"
          name="date"
          class="form-control"
          value="{{ $selectedDate }}"
        >
      </div>

      <div class="form-group">
        <label for="hospital_id">Hospital</label>
        <select id="hospital_id" name="hospital_id" class="form-control">
          <option value="">All My Hospitals</option>
          @foreach($doctor->hospitals as $hosp)
            <option value="{{ $hosp->id }}" {{ (string) $selectedHospitalId === (string) $hosp->id ? 'selected' : '' }}>
              {{ $hosp->name }} ({{ $hosp->city }})
            </option>
          @endforeach
        </select>
      </div>

      <div class="form-group" style="display: flex; gap: 8px;">
        <button type="submit" class="btn btn-primary">Load Queue</button>
        <a href="{{ url('/doctor-dashboard') }}" class="btn btn-outline">Today</a>
      </div>
    </form>
  </section>

  <!-- 3. Daily Queue Counters -->
  <section class="steps-grid" style="margin-bottom: 28px;">
    <div class="step-item">
      <h3>Total Active Tokens</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #0f172a; margin: 4px 0;">
        {{ $stats['total'] }}
      </p>
    </div>
    <div class="step-item">
      <h3>Waiting in Queue</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #0284c7; margin: 4px 0;">
        {{ $stats['waiting'] }}
      </p>
    </div>
    <div class="step-item">
      <h3>Completed</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #15803d; margin: 4px 0;">
        {{ $stats['completed'] }}
      </p>
    </div>
    <div class="step-item">
      <h3>Missed</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #dc2626; margin: 4px 0;">
        {{ $stats['missed'] }}
      </p>
    </div>
  </section>

  <!-- 4. Active Consultation Room ("Now Serving") & Digital Prescription Box -->
  <section class="hospital-card" style="margin-bottom: 32px; border: 2px solid #0284c7;">
    <h2 style="margin-top: 0;">Consultation Room — Live Token Control</h2>

    @if($currentlyServing)
      <div style="background: #e0f2fe; padding: 14px; border-radius: 6px; margin-bottom: 18px;">
        <p style="margin: 0 0 6px 0; font-size: 1.1rem; color: #0369a1;">
          <strong>NOW SERVING: Token #{{ $currentlyServing->token_number }}</strong> —
          {{ $currentlyServing->patient->user->name }}
        </p>
        <p style="margin: 0 0 6px 0; font-size: 0.92rem;">
          <strong>Age/Gender:</strong> {{ $currentlyServing->patient->age ?? '-' }} yrs ({{ $currentlyServing->patient->gender ?? '-' }}) |
          <strong>Blood Group:</strong> {{ $currentlyServing->patient->blood_group ?? 'N/A' }} |
          <strong>Phone:</strong> {{ $currentlyServing->patient->phone ?? 'N/A' }} |
          <strong>Hospital:</strong> {{ $currentlyServing->hospital->name }}
        </p>
        <p style="margin: 0; font-size: 0.92rem;">
          <strong>Reported Symptoms:</strong> {{ $currentlyServing->symptoms ?: 'No symptoms entered by patient' }}
        </p>
      </div>

      <!-- Digital Prescription & Complete Visit Form -->
      <form action="{{ url('/doctor/appointments/' . $currentlyServing->id . '/complete') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="diagnosis">Diagnosis *</label>
          <input
            type="text"
            id="diagnosis"
            name="diagnosis"
            class="form-control"
            value="{{ old('diagnosis') }}"
            placeholder="e.g., Seasonal Viral Fever / Upper Respiratory Infection"
            required
          >
        </div>

        <div class="form-group">
          <label for="prescription">Medicines & Dosage Prescription *</label>
          <textarea
            id="prescription"
            name="prescription"
            class="form-control"
            rows="4"
            placeholder="e.g.,
1. Tab Panadol 500mg (1+1+1 for 3 days)
2. Syp. Rigix 10ml at bedtime for 5 days"
            required
          >{{ old('prescription') }}</textarea>
        </div>

        <div class="form-group">
          <label for="notes">Advice / Lab Test Notes (Optional)</label>
          <input
            type="text"
            id="notes"
            name="notes"
            class="form-control"
            value="{{ old('notes') }}"
            placeholder="e.g., Drink plenty of warm fluids, avoid cold drinks"
          >
        </div>

        <div class="form-group" style="max-width: 260px;">
          <label for="next_visit_date">Next Follow-Up Date (Optional)</label>
          <input
            type="date"
            id="next_visit_date"
            name="next_visit_date"
            class="form-control"
            min="{{ date('Y-m-d') }}"
            value="{{ old('next_visit_date') }}"
          >
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 10px; align-items: center;">
          <button type="submit" class="btn btn-primary">
            Save Prescription & Complete Token #{{ $currentlyServing->token_number }}
          </button>
        </div>
      </form>

      <!-- Separate Form to Mark Patient Missed if They Did Not Enter -->
      <form action="{{ url('/doctor/appointments/' . $currentlyServing->id . '/miss') }}" method="POST" style="margin-top: 10px;" onsubmit="return confirm('Mark Token #{{ $currentlyServing->token_number }} as Missed?');">
        @csrf
        <button type="submit" class="btn btn-outline" style="border-color: #dc2626; color: #dc2626;">
          Patient Absent — Mark Token #{{ $currentlyServing->token_number }} Missed
        </button>
      </form>

    @elseif($nextInQueue)
      <p style="margin-bottom: 12px;">
        No patient is currently inside the room. Next waiting patient is
        <strong>Token #{{ $nextInQueue->token_number }} ({{ $nextInQueue->patient->user->name }})</strong>
        at <strong>{{ $nextInQueue->hospital->name }}</strong>.
      </p>
      <form action="{{ url('/doctor/appointments/' . $nextInQueue->id . '/serve') }}" method="POST">
        @csrf
        <button type="submit" class="btn btn-primary">
          Call Token #{{ $nextInQueue->token_number }} into Room
        </button>
      </form>
    @else
      <p style="margin: 0; color: #475569;">
        No waiting patients in the queue for <strong>{{ \Carbon\Carbon::parse($selectedDate)->format('d M Y') }}</strong>.
      </p>
    @endif
  </section>

  <!-- 5. Full Daily OPD Token Queue Table -->
  <section style="margin-bottom: 32px;">
    <h2>OPD Token Queue ({{ \Carbon\Carbon::parse($selectedDate)->format('l, d M Y') }})</h2>

    @if($appointments->count() > 0)
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: #ffffff;">
          <thead>
            <tr style="background: #f1f5f9; text-align: left;">
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Token</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Patient Details</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Hospital & Est. Time</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Symptoms</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Status</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Queue Actions</th>
            </tr>
          </thead>
          <tbody>
            @foreach($appointments as $appt)
              <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  <strong style="font-size: 1.15rem; color: #0284c7;">#{{ $appt->token_number }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  <strong>{{ $appt->patient->user->name }}</strong><br>
                  <span style="font-size: 0.88rem; color: #475569;">
                    {{ $appt->patient->age ?? '-' }} yrs, {{ $appt->patient->gender ?? '-' }} |
                    Blood: {{ $appt->patient->blood_group ?? 'N/A' }}<br>
                    Phone: {{ $appt->patient->phone ?? 'N/A' }}
                  </span>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  {{ $appt->hospital->name }}<br>
                  <strong>{{ \Carbon\Carbon::parse($appt->estimated_time)->format('h:i A') }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  {{ $appt->symptoms ?: '—' }}
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1; text-transform: uppercase;">
                  <strong>{{ $appt->status }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  @if(in_array($appt->status, ['booked', 'missed']))
                    <div style="display: flex; gap: 6px; flex-wrap: wrap;">
                      <form action="{{ url('/doctor/appointments/' . $appt->id . '/serve') }}" method="POST" style="display: inline;">
                        @csrf
                        <button type="submit" class="btn btn-primary" style="padding: 6px 10px; font-size: 0.85rem;">
                          Call In
                        </button>
                      </form>

                      @if($appt->status === 'booked')
                        <form action="{{ url('/doctor/appointments/' . $appt->id . '/miss') }}" method="POST" style="display: inline;" onsubmit="return confirm('Mark Token #{{ $appt->token_number }} as Missed?');">
                          @csrf
                          <button type="submit" class="btn btn-outline" style="padding: 6px 10px; font-size: 0.85rem; border-color: #dc2626; color: #dc2626;">
                            Miss
                          </button>
                        </form>
                      @endif
                    </div>
                  @elseif($appt->status === 'serving')
                    <span style="color: #0284c7; font-weight: bold;">In Consultation Room</span>
                  @elseif($appt->status === 'completed')
                    <span style="color: #15803d; font-weight: bold;">Completed</span>
                    @if($appt->medicalRecord)
                      <br><span style="font-size: 0.85rem; color: #475569;">Dx: {{ $appt->medicalRecord->diagnosis }}</span>
                    @endif
                  @else
                    <span style="color: #64748b;">Cancelled</span>
                  @endif
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <div class="hospital-card">
        <p style="margin: 0;">No appointments booked for this date.</p>
      </div>
    @endif
  </section>

  <!-- 6. Recent Prescriptions Written -->
  <section style="margin-bottom: 32px;">
    <h2>Recent Prescriptions Issued</h2>
    @if($recentRecords->count() > 0)
      <div class="card-grid">
        @foreach($recentRecords as $rec)
          <article class="hospital-card">
            <span class="badge badge-govt">{{ $rec->created_at->format('d M Y') }}</span>
            <h3>{{ $rec->patient->user->name }}</h3>
            <p><strong>Diagnosis:</strong> {{ $rec->diagnosis }}</p>
            <p><strong>Hospital:</strong> {{ $rec->appointment->hospital->name ?? 'N/A' }}</p>
            <div style="background: #f8fafc; padding: 8px; border: 1px solid #e2e8f0; border-radius: 4px; font-size: 0.9rem;">
              {!! nl2br(e($rec->prescription)) !!}
            </div>
          </article>
        @endforeach
      </div>
    @else
      <div class="hospital-card">
        <p style="margin: 0;">No prescriptions issued yet.</p>
      </div>
    @endif
  </section>

  <!-- 7. Weekly Schedule & Profile Editor -->
  <section class="card-grid">
    <!-- Weekly Schedule Overview -->
    <div class="hospital-card">
      <h2>My Weekly OPD Schedule</h2>
      @if($doctor->schedules->count() > 0)
        <ul style="margin: 8px 0 0 18px; padding: 0;">
          @foreach($doctor->schedules as $sch)
            <li style="margin-bottom: 6px;">
              <strong>{{ $sch->day_of_week }}</strong> — {{ $sch->hospital->name }}
              ({{ \Carbon\Carbon::parse($sch->start_time)->format('h:i A') }} - {{ \Carbon\Carbon::parse($sch->end_time)->format('h:i A') }})
            </li>
          @endforeach
        </ul>
      @else
        <p>No OPD schedule configured yet. Contact Admin to assign timings.</p>
      @endif
    </div>

    <!-- Update Doctor Profile -->
    <div class="hospital-card">
      <h2>Update Doctor Profile</h2>
      <form action="{{ url('/doctor/profile') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="doc-qual">Qualification</label>
          <input type="text" id="doc-qual" name="qualification" class="form-control" value="{{ old('qualification', $doctor->qualification) }}" required>
        </div>

        <div class="form-group">
          <label for="doc-exp">Experience (Years)</label>
          <input type="number" id="doc-exp" name="experience_years" class="form-control" min="0" max="60" value="{{ old('experience_years', $doctor->experience_years) }}" required>
        </div>

        <div class="form-group">
          <label for="doc-phone">Contact Phone</label>
          <input type="text" id="doc-phone" name="phone" class="form-control" value="{{ old('phone', $doctor->phone) }}">
        </div>

        <div class="form-group">
          <label for="doc-bio">Short Professional Bio</label>
          <textarea id="doc-bio" name="bio" class="form-control" rows="3">{{ old('bio', $doctor->bio) }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">Save Doctor Profile</button>
      </form>
    </div>
  </section>
@endsection