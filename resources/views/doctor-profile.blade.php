<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Dr. Tariq Mahmood - Doctor Profile - MediConnect</title>
  <link rel="stylesheet" href="css/style.css">
</head>
<body>

  <header class="site-header">
    <div class="header-container">
      <a href="index.html" class="brand-logo">MediConnect</a>
      <nav class="main-nav" aria-label="Main Navigation">
        <ul class="nav-list">
          <li><a href="index.html" class="nav-link">Home</a></li>
          <li><a href="hospitals.html" class="nav-link">Hospitals</a></li>
          <li><a href="doctors.html" class="nav-link active">Doctors</a></li>
          <li><a href="symptom-helper.html" class="nav-link">Symptom Helper</a></li>
          <li><a href="book-appointment.html" class="nav-link">Book Appointment</a></li>
          <li><a href="about.html" class="nav-link">About</a></li>
          <li><a href="contact.html" class="nav-link">Contact</a></li>
          <li><a href="login.html" class="nav-link">Login</a></li>
          <li><a href="register.html" class="nav-link">Register</a></li>
        </ul>
      </nav>
    </div>
  </header>

  <main class="main-content">
    <nav class="breadcrumb" aria-label="Breadcrumb">
      <a href="doctors.html">← Back to Doctors List</a>
    </nav>

    <section class="profile-header-card">
      <div class="profile-photo-wrapper">
        <img src="images/doctor-1.jpg" alt="Photo of Dr. Tariq Mahmood" class="profile-photo">
      </div>
      <div class="profile-info">
        <span class="badge badge-dept">Cardiology</span>
        <h1>Dr. Tariq Mahmood</h1>
        <p><strong>Qualification:</strong> MBBS, FCPS (Cardiology), Dip. Card</p>
        <p><strong>Experience:</strong> 14 Years of Clinical Experience</p>
        <p><strong>PMDC Registration:</strong> 45892-P</p>
        <p class="star-rating"><strong>Overall Rating:</strong> ★ ★ ★ ★ ☆ (4.8 / 5 based on 42 patient reviews)</p>
        <p class="doctor-bio">Senior Consultant Cardiologist specializing in hypertension management, ischemic heart disease, ECG/Echocardiography evaluation, and preventive cardiac care.</p>
        <div class="profile-actions">
          <a href="book-appointment.html" class="btn btn-primary">Book Appointment</a>
        </div>
      </div>
    </section>

    <section class="hospital-schedules">
      <h2>Hospitals, Consultation Fee & OPD Timings</h2>
      <table class="data-table">
        <thead>
          <tr>
            <th>Hospital Name</th>
            <th>City</th>
            <th>Category</th>
            <th>Available Days</th>
            <th>OPD Timings</th>
            <th>Consultation Fee</th>
            <th>Action</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td><a href="hospital-details.html">Sheikh Zayed Hospital</a></td>
            <td>Rahim Yar Khan</td>
            <td>Government</td>
            <td>Monday, Wednesday, Friday</td>
            <td>09:00 AM – 01:00 PM</td>
            <td>PKR 200</td>
            <td><a href="book-appointment.html" class="btn btn-primary">Book Here</a></td>
          </tr>
          <tr>
            <td><a href="hospital-details.html">Al-Shifa Medical Complex</a></td>
            <td>Rahim Yar Khan</td>
            <td>Private</td>
            <td>Tuesday, Thursday, Saturday</td>
            <td>05:00 PM – 08:30 PM</td>
            <td>PKR 1,500</td>
            <td><a href="book-appointment.html" class="btn btn-primary">Book Here</a></td>
          </tr>
        </tbody>
      </table>
    </section>

    <section class="patient-reviews">
      <h2>Patient Ratings & Reviews (42)</h2>
      <p class="review-note">Patients who have completed an appointment can submit a rating from their <a href="patient-dashboard.html">Patient Dashboard</a>.</p>

      <div class="reviews-list">
        <article class="review-card">
          <div class="review-header">
            <strong>Muhammad Irfan</strong>
            <span class="review-rating">★ ★ ★ ★ ★ (5/5)</span>
            <span class="review-date">Visited: 18 Nov 2026</span>
          </div>
          <p class="review-hospital">Hospital: Sheikh Zayed Hospital, Rahim Yar Khan</p>
          <p class="review-text">Very polite and thorough doctor. Listened to all symptoms patiently and explained the blood pressure medication clearly.</p>
        </article>

        <article class="review-card">
          <div class="review-header">
            <strong>Zainab Bibi</strong>
            <span class="review-rating">★ ★ ★ ★ ★ (5/5)</span>
            <span class="review-date">Visited: 04 Nov 2026</span>
          </div>
          <p class="review-hospital">Hospital: Al-Shifa Medical Complex, Rahim Yar Khan</p>
          <p class="review-text">The token system saved us hours of waiting. Dr. Tariq checked my father's ECG reports carefully and suggested lifestyle changes.</p>
        </article>

        <article class="review-card">
          <div class="review-header">
            <strong>Hamza Akhtar</strong>
            <span class="review-rating">★ ★ ★ ★ ☆ (4/5)</span>
            <span class="review-date">Visited: 22 Oct 2026</span>
          </div>
          <p class="review-hospital">Hospital: Sheikh Zayed Hospital, Rahim Yar Khan</p>
          <p class="review-text">Good experience overall. OPD was busy, so my token was called 15 minutes after the estimated time, but the checkup was very satisfactory.</p>
        </article>
      </div>
    </section>
  </main>

  <footer class="site-footer">
    <div class="footer-container">
      <div class="footer-about">
        <h3>MediConnect</h3>
        <p>Smart Hospital and Doctor Appointment Booking System for Rahim Yar Khan, Bahawalpur, Multan, and Lahore.</p>
      </div>
      <div class="footer-links">
        <h4>Quick Links</h4>
        <ul>
          <li><a href="hospitals.html">Find Hospitals</a></li>
          <li><a href="doctors.html">Find Doctors</a></li>
          <li><a href="symptom-helper.html">Symptom Helper</a></li>
          <li><a href="token-slip.html">Sample Token Slip</a></li>
        </ul>
      </div>
      <div class="footer-dashboards">
        <h4>Portals</h4>
        <ul>
          <li><a href="patient-dashboard.html">Patient Dashboard</a></li>
          <li><a href="doctor-dashboard.html">Doctor Dashboard</a></li>
          <li><a href="admin-dashboard.html">Admin Dashboard</a></li>
        </ul>
      </div>
    </div>
    <p class="copyright">© 2026 MediConnect University Project. All rights reserved.</p>
  </footer>

  <script src="js/app.js"></script>
</body>
</html>