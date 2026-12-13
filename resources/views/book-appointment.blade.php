@extends('layouts.app')

@section('title', 'Book Appointment - MediConnect')

@section('content')
  <section class="page-header">
    <h1>Book Doctor Appointment</h1>
    <p>Select your preferred hospital, doctor, and visit date to generate an instant OPD token slip.</p>
  </section>

  @php
    // Prepare simple hospital -> doctors -> schedule data for plain JavaScript dropdown filtering
    $hospitalData = [];
    foreach ($hospitals as $hosp) {
        $docs = [];
        foreach ($hosp->doctors as $doc) {
            $schedList = [];
            foreach ($doc->schedules->where('hospital_id', $hosp->id) as $sch) {
                $schedList[] = $sch->day_of_week . ' (' .
                    \Carbon\Carbon::parse($sch->start_time)->format('h:i A') . ' - ' .
                    \Carbon\Carbon::parse($sch->end_time)->format('h:i A') . ')';
            }

            $docs[] = [
                'id' => $doc->id,
                'name' => $doc->user->name,
                'specialty' => $doc->specialty,
                'fee' => number_format($doc->pivot->fee, 0),
                'schedules' => $schedList,
            ];
        }

        $hospitalData[$hosp->id] = [
            'name' => $hosp->name,
            'city' => $hosp->city,
            'doctors' => $docs,
        ];
    }

    $preselectedHospital = old('hospital_id', $selectedHospitalId);
    $preselectedDoctor = old('doctor_id', $selectedDoctorId);
  @endphp

  <section class="auth-section" style="max-width: 650px; margin: 24px auto; background: #ffffff; padding: 28px; border-radius: 8px; border: 1px solid #cbd5e1;">
    <form action="{{ url('/book-appointment') }}" method="POST">
      @csrf

      <!-- 1. Select Hospital -->
      <div class="form-group">
        <label for="hospital_id">Select Hospital</label>
        <select id="hospital_id" name="hospital_id" class="form-control" required>
          <option value="">-- Choose a Hospital --</option>
          @foreach($hospitals as $hospital)
            <option value="{{ $hospital->id }}" {{ $preselectedHospital == $hospital->id ? 'selected' : '' }}>
              {{ $hospital->name }} ({{ $hospital->city }} - {{ $hospital->category }})
            </option>
          @endforeach
        </select>
      </div>

      <!-- 2. Select Doctor (Populated automatically based on selected Hospital) -->
      <div class="form-group">
        <label for="doctor_id">Select Doctor</label>
        <select id="doctor_id" name="doctor_id" class="form-control" required>
          <option value="">-- Choose a Hospital First --</option>
        </select>
      </div>

      <!-- Doctor Fee & OPD Schedule Preview Box -->
      <div id="doctor-info-box" style="display: none; margin-bottom: 18px; padding: 14px; background-color: #f1f5f9; border-left: 4px solid #0284c7; font-size: 0.95rem;">
        <p style="margin: 0 0 6px 0;"><strong>Consultation Fee:</strong> Rs. <span id="doc-fee-text">0</span></p>
        <p style="margin: 0;"><strong>Available OPD Days & Timings:</strong> <span id="doc-schedule-text"></span></p>
      </div>

      <!-- 3. Select Visit Date -->
      <div class="form-group">
        <label for="appointment_date">Appointment Date</label>
        <input
          type="date"
          id="appointment_date"
          name="appointment_date"
          class="form-control"
          min="{{ date('Y-m-d') }}"
          value="{{ old('appointment_date', date('Y-m-d')) }}"
          required
        >
      </div>

      <!-- 4. Symptoms / Reason for Visit -->
      <div class="form-group">
        <label for="symptoms">Symptoms or Reason for Visit (Optional)</label>
        <textarea
          id="symptoms"
          name="symptoms"
          class="form-control"
          rows="3"
          placeholder="e.g., Fever and sore throat for 2 days"
        >{{ old('symptoms') }}</textarea>
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-primary" style="width: 100%;">Confirm & Generate Token</button>
      </div>
    </form>
  </section>

  <!-- Plain JavaScript to Filter Doctors & Show OPD Timings -->
  <script>
    document.addEventListener("DOMContentLoaded", function () {
      const hospitalData = @json($hospitalData);
      const preselectedDoctorId = "{{ $preselectedDoctor }}";

      const hospitalSelect = document.getElementById("hospital_id");
      const doctorSelect = document.getElementById("doctor_id");
      const infoBox = document.getElementById("doctor-info-box");
      const feeText = document.getElementById("doc-fee-text");
      const scheduleText = document.getElementById("doc-schedule-text");

      function updateDoctorsList(selectedDocId) {
        const hospitalId = hospitalSelect.value;
        doctorSelect.innerHTML = "";
        infoBox.style.display = "none";

        if (!hospitalId || !hospitalData[hospitalId]) {
          doctorSelect.innerHTML = '<option value="">-- Choose a Hospital First --</option>';
          return;
        }

        const doctors = hospitalData[hospitalId].doctors;

        if (doctors.length === 0) {
          doctorSelect.innerHTML = '<option value="">No doctors available at this hospital</option>';
          return;
        }

        const defaultOpt = document.createElement("option");
        defaultOpt.value = "";
        defaultOpt.textContent = "-- Choose a Doctor --";
        doctorSelect.appendChild(defaultOpt);

        doctors.forEach(function (doc) {
          const opt = document.createElement("option");
          opt.value = doc.id;
          opt.textContent = doc.name + " (" + doc.specialty + " - Rs. " + doc.fee + ")";
          if (selectedDocId && String(doc.id) === String(selectedDocId)) {
            opt.selected = true;
          }
          doctorSelect.appendChild(opt);
        });

        showDoctorDetails();
      }

      function showDoctorDetails() {
        const hospitalId = hospitalSelect.value;
        const doctorId = doctorSelect.value;

        if (!hospitalId || !doctorId || !hospitalData[hospitalId]) {
          infoBox.style.display = "none";
          return;
        }

        const doctor = hospitalData[hospitalId].doctors.find(function (d) {
          return String(d.id) === String(doctorId);
        });

        if (!doctor) {
          infoBox.style.display = "none";
          return;
        }

        feeText.textContent = doctor.fee;
        scheduleText.textContent = doctor.schedules.length > 0
          ? doctor.schedules.join(", ")
          : "No active schedule set";
        infoBox.style.display = "block";
      }

      hospitalSelect.addEventListener("change", function () {
        updateDoctorsList("");
      });

      doctorSelect.addEventListener("change", showDoctorDetails);

      // Initialize dropdown if a hospital was already selected
      if (hospitalSelect.value) {
        updateDoctorsList(preselectedDoctorId);
      }
    });
  </script>
@endsection