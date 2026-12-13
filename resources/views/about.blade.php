@extends('layouts.app')

@section('title', 'About MediConnect')

@section('content')
  <section class="page-header">
    <h1>About MediConnect</h1>
    <p>Reducing overcrowded hospital waiting rooms through smart online OPD token booking.</p>
  </section>

  <section class="card-grid" style="margin-top: 20px;">
    <article class="hospital-card">
      <h2>Our Mission</h2>
      <p>Patients visiting Government and Private hospitals often wait for hours without knowing when their turn will come. MediConnect lets patients browse hospitals, compare consultation fees, and reserve a numbered OPD token before leaving home.</p>
    </article>

    <article class="hospital-card">
      <h2>How Token Scheduling Works</h2>
      <p>Each doctor's OPD session is divided into 15-minute intervals starting from their scheduled opening time. When you book an appointment, the system automatically assigns the next sequential token number and calculates your estimated checkup time.</p>
    </article>

    <article class="hospital-card">
      <h2>Three Role-Based Portals</h2>
      <ul style="margin: 8px 0 0 18px; padding: 0;">
        <li><strong>Patients:</strong> Book tokens, track live "Now Serving" numbers, print token slips, and view prescriptions.</li>
        <li><strong>Doctors:</strong> Manage daily OPD queues, call the next token, and write digital prescriptions.</li>
        <li><strong>Admins:</strong> Manage hospitals, departments, doctors, schedules, user accounts, and patient messages.</li>
      </ul>
    </article>
  </section>
@endsection