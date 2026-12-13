@extends('layouts.app')

@section('title', 'OPD Token Slip #' . $appointment->token_number . ' - MediConnect')

@section('content')
  <section class="hospital-card" style="max-width: 620px; margin: 30px auto; border: 2px solid #0284c7; padding: 28px;">
    <div style="text-align: center; border-bottom: 2px dashed #cbd5e1; padding-bottom: 16px; margin-bottom: 20px;">
      <h1 style="margin-bottom: 4px;">MediConnect OPD Token Slip</h1>
      <p style="margin: 0; color: #475569;">{{ $appointment->hospital->name }} ({{ $appointment->hospital->city }})</p>

      <div style="margin: 18px auto 8px auto; display: inline-block; padding: 12px 28px; background-color: #0284c7; color: #ffffff; border-radius: 8px;">
        <span style="display: block; font-size: 0.85rem; text-transform: uppercase;">Your Token Number</span>
        <strong style="font-size: 2.2rem;">#{{ $appointment->token_number }}</strong>
      </div>

      <p style="margin: 8px 0 0 0;">
        <strong>Estimated Checkup Time:</strong>
        {{ \Carbon\Carbon::parse($appointment->estimated_time)->format('h:i A') }}
      </p>
    </div>

    <!-- Appointment & Patient Details Table -->
    <table style="width: 100%; border-collapse: collapse; margin-bottom: 20px;">
      <tbody>
        <tr>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Appointment ID:</strong></td>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">#APT-{{ $appointment->id }}</td>
        </tr>
        <tr>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Patient Name:</strong></td>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $appointment->patient->user->name }}</td>
        </tr>
        <tr>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Patient Phone:</strong></td>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $appointment->patient->phone ?? 'N/A' }}</td>
        </tr>
        <tr>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Doctor:</strong></td>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $appointment->doctor->user->name }} ({{ $appointment->doctor->specialty }})</td>
        </tr>
        <tr>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Hospital Address:</strong></td>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $appointment->hospital->address }}</td>
        </tr>
        <tr>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Visit Date:</strong></td>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">
            {{ $appointment->appointment_date->format('l, d M Y') }}
          </td>
        </tr>
        <tr>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Consultation Fee:</strong></td>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">Rs. {{ number_format($fee, 0) }} (Pay at Hospital Counter)</td>
        </tr>
        <tr>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Status:</strong></td>
          <td style="padding: 8px; border-bottom: 1px solid #e2e8f0; text-transform: uppercase;">
            <strong>{{ $appointment->status }}</strong>
          </td>
        </tr>
        @if($appointment->symptoms)
          <tr>
            <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;"><strong>Symptoms:</strong></td>
            <td style="padding: 8px; border-bottom: 1px solid #e2e8f0;">{{ $appointment->symptoms }}</td>
          </tr>
        @endif
      </tbody>
    </table>

    <p style="font-size: 0.9rem; color: #475569; margin-bottom: 18px;">
      Please arrive at the OPD reception at least 15 minutes before your estimated time and track the live "Now Serving" token on your Patient Dashboard.
    </p>

    <div class="card-actions" style="display: flex; gap: 10px; justify-content: center;">
      <button type="button" class="btn btn-primary btn-print">Print Token Slip</button>
      <a href="{{ url('/patient-dashboard') }}" class="btn btn-outline">Go to Patient Dashboard</a>
    </div>
  </section>
@endsection