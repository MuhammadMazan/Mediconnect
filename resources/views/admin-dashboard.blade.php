@extends('layouts.app')

@section('title', 'Admin Dashboard - MediConnect')

@section('content')
  <!-- 1. Admin Portal Header -->
  <section class="hospital-card" style="margin-bottom: 24px;">
    <span class="badge badge-private">System Administrator</span>
    <h1 style="margin: 8px 0 4px 0;">MediConnect Admin Control Panel</h1>
    <p style="margin: 0; color: #475569;">
      Manage hospitals, departments, doctors, weekly OPD schedules, user accounts, and visitor inquiries.
    </p>
  </section>

  <!-- 2. System-Wide Overview Counters -->
  <section class="steps-grid" style="margin-bottom: 32px;">
    <div class="step-item">
      <h3>Hospitals</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #0284c7; margin: 4px 0;">
        {{ $stats['hospitals'] }}
      </p>
    </div>
    <div class="step-item">
      <h3>Doctors</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #15803d; margin: 4px 0;">
        {{ $stats['doctors'] }}
      </p>
    </div>
    <div class="step-item">
      <h3>Registered Patients</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #0f172a; margin: 4px 0;">
        {{ $stats['patients'] }}
      </p>
    </div>
    <div class="step-item">
      <h3>Total Appointments</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #0284c7; margin: 4px 0;">
        {{ $stats['appointments'] }}
      </p>
    </div>
    <div class="step-item">
      <h3>Unread Messages</h3>
      <p style="font-size: 1.6rem; font-weight: bold; color: #dc2626; margin: 4px 0;">
        {{ $stats['unread_messages'] }}
      </p>
    </div>
  </section>

  <!-- 3. Add Hospital & Add Department Forms -->
  <section class="card-grid" style="margin-bottom: 32px;">
    <div class="hospital-card">
      <h2>Add New Hospital</h2>
      <form action="{{ url('/admin/hospitals') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="hosp-name">Hospital Name *</label>
          <input type="text" id="hosp-name" name="name" class="form-control" placeholder="e.g., City Care Hospital" required>
        </div>

        <div class="form-group">
          <label for="hosp-cat">Category *</label>
          <select id="hosp-cat" name="category" class="form-control" required>
            <option value="Government">Government</option>
            <option value="Private">Private</option>
          </select>
        </div>

        <div class="form-group">
          <label for="hosp-city">City *</label>
          <select id="hosp-city" name="city" class="form-control" required>
            <option value="Rahim Yar Khan">Rahim Yar Khan</option>
            <option value="Bahawalpur">Bahawalpur</option>
            <option value="Multan">Multan</option>
            <option value="Lahore">Lahore</option>
          </select>
        </div>

        <div class="form-group">
          <label for="hosp-address">Street Address *</label>
          <input type="text" id="hosp-address" name="address" class="form-control" placeholder="e.g., Main Canal Road, Rahim Yar Khan" required>
        </div>

        <div class="form-group">
          <label for="hosp-phone">Contact Phone</label>
          <input type="text" id="hosp-phone" name="phone" class="form-control" placeholder="e.g., 068-5870000">
        </div>

        <div class="form-group">
          <label for="hosp-desc">Short Description</label>
          <textarea id="hosp-desc" name="description" class="form-control" rows="2" placeholder="Facilities and OPD overview..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Add Hospital</button>
      </form>
    </div>

    <div class="hospital-card">
      <h2>Add Department to Hospital</h2>
      <form action="{{ url('/admin/departments') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="dept-hosp">Select Hospital *</label>
          <select id="dept-hosp" name="hospital_id" class="form-control" required>
            <option value="">-- Choose Hospital --</option>
            @foreach($hospitals as $hosp)
              <option value="{{ $hosp->id }}">{{ $hosp->name }} ({{ $hosp->city }})</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label for="dept-name">Department Name *</label>
          <input type="text" id="dept-name" name="name" class="form-control" placeholder="e.g., Orthopedics, ENT, Gynecology" required>
        </div>

        <div class="form-group">
          <label for="dept-desc">Department Description</label>
          <textarea id="dept-desc" name="description" class="form-control" rows="3" placeholder="Brief summary of services offered..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary">Add Department</button>
      </form>
    </div>
  </section>

  <!-- 4. Hospitals Directory & Status Management Table -->
  <section style="margin-bottom: 32px;">
    <h2>Manage Hospitals ({{ $hospitals->count() }})</h2>
    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse; background: #ffffff;">
        <thead>
          <tr style="background: #f1f5f9; text-align: left;">
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Hospital</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Category & City</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Departments</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Doctors</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Status</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($hospitals as $hosp)
            <tr>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                <strong>{{ $hosp->name }}</strong><br>
                <span style="font-size: 0.88rem; color: #475569;">{{ $hosp->address }}</span>
              </td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                <span class="badge {{ $hosp->category === 'Government' ? 'badge-govt' : 'badge-private' }}">
                  {{ $hosp->category }}
                </span><br>
                {{ $hosp->city }}
              </td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                {{ $hosp->departments->pluck('name')->implode(', ') ?: 'None' }}
              </td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                {{ $hosp->doctors->count() }}
              </td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                @if($hosp->is_active)
                  <strong style="color: #15803d;">ACTIVE</strong>
                @else
                  <strong style="color: #dc2626;">INACTIVE</strong>
                @endif
              </td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                <form action="{{ url('/admin/hospitals/' . $hosp->id . '/toggle') }}" method="POST">
                  @csrf
                  <button type="submit" class="btn btn-outline" style="padding: 6px 10px; font-size: 0.85rem;">
                    {{ $hosp->is_active ? 'Deactivate' : 'Activate' }}
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- 5. Register New Doctor & Assign Doctor to Hospital -->
  <section class="card-grid" style="margin-bottom: 32px;">
    <div class="hospital-card">
      <h2>Register New Doctor</h2>
      <form action="{{ url('/admin/doctors') }}" method="POST">
        @csrf

        <div class="form-group">
          <label for="doc-name">Doctor Full Name *</label>
          <input type="text" id="doc-name" name="name" class="form-control" placeholder="e.g., Dr. Kamran Siddiqui" required>
        </div>

        <div class="form-group">
          <label for="doc-email">Login Email *</label>
          <input type="email" id="doc-email" name="email" class="form-control" placeholder="e.g., kamran@mediconnect.pk" required>
        </div>

        <div class="form-group">
          <label for="doc-pass">Initial Password *</label>
          <input type="text" id="doc-pass" name="password" class="form-control" value="password123" required>
        </div>

        <div class="form-group">
          <label for="doc-hosp">Primary Hospital *</label>
          <select id="doc-hosp" name="hospital_id" class="form-control" required>
            <option value="">-- Select Hospital --</option>
            @foreach($hospitals as $hosp)
              <option value="{{ $hosp->id }}">{{ $hosp->name }} ({{ $hosp->city }})</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label for="doc-dept">Department (Optional)</label>
          <select id="doc-dept" name="department_id" class="form-control">
            <option value="">-- Select Department --</option>
            @foreach($departments as $dept)
              <option value="{{ $dept->id }}">{{ $dept->name }} — {{ $dept->hospital->name ?? '' }}</option>
            @endforeach
          </select>
        </div>

        <div class="form-group">
          <label for="doc-spec">Specialty *</label>
          <input type="text" id="doc-spec" name="specialty" class="form-control" placeholder="e.g., Cardiologist, ENT Specialist" required>
        </div>

        <div class="form-group">
          <label for="doc-qual">Qualification *</label>
          <input type="text" id="doc-qual" name="qualification" class="form-control" placeholder="e.g., MBBS, FCPS" required>
        </div>

        <div class="form-group">
          <label for="doc-exp">Experience (Years) *</label>
          <input type="number" id="doc-exp" name="experience_years" class="form-control" min="0" max="60" value="5" required>
        </div>

        <div class="form-group">
          <label for="doc-fee">Consultation Fee (Rs.) *</label>
          <input type="number" id="doc-fee" name="fee" class="form-control" min="0" step="50" value="1000" required>
        </div>

        <div class="form-group">
          <label for="doc-phone">Phone Number</label>
          <input type="text" id="doc-phone" name="phone" class="form-control" placeholder="e.g., 0300-9876543">
        </div>

        <button type="submit" class="btn btn-primary">Create Doctor Account</button>
      </form>
    </div>

    <div style="display: flex; flex-direction: column; gap: 20px;">
      <div class="hospital-card">
        <h2>Assign Doctor to Hospital / Set Fee</h2>
        <form action="{{ url('/admin/doctors/assign-hospital') }}" method="POST">
          @csrf

          <div class="form-group">
            <label for="assign-doc">Select Doctor *</label>
            <select id="assign-doc" name="doctor_id" class="form-control" required>
              <option value="">-- Choose Doctor --</option>
              @foreach($doctors as $doc)
                <option value="{{ $doc->id }}">{{ $doc->user->name }} ({{ $doc->specialty }})</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label for="assign-hosp">Select Hospital *</label>
            <select id="assign-hosp" name="hospital_id" class="form-control" required>
              <option value="">-- Choose Hospital --</option>
              @foreach($hospitals as $hosp)
                <option value="{{ $hosp->id }}">{{ $hosp->name }} ({{ $hosp->city }})</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label for="assign-fee">Consultation Fee (Rs.) *</label>
            <input type="number" id="assign-fee" name="fee" class="form-control" min="0" step="50" value="1000" required>
          </div>

          <button type="submit" class="btn btn-primary">Save Hospital Assignment</button>
        </form>
      </div>

      <div class="hospital-card">
        <h2>Add / Update Doctor OPD Schedule</h2>
        <form action="{{ url('/admin/schedules') }}" method="POST">
          @csrf

          <div class="form-group">
            <label for="sch-doc">Select Doctor *</label>
            <select id="sch-doc" name="doctor_id" class="form-control" required>
              <option value="">-- Choose Doctor --</option>
              @foreach($doctors as $doc)
                <option value="{{ $doc->id }}">{{ $doc->user->name }} ({{ $doc->specialty }})</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label for="sch-hosp">Select Hospital *</label>
            <select id="sch-hosp" name="hospital_id" class="form-control" required>
              <option value="">-- Choose Hospital --</option>
              @foreach($hospitals as $hosp)
                <option value="{{ $hosp->id }}">{{ $hosp->name }} ({{ $hosp->city }})</option>
              @endforeach
            </select>
          </div>

          <div class="form-group">
            <label for="sch-day">Day of Week *</label>
            <select id="sch-day" name="day_of_week" class="form-control" required>
              <option value="Monday">Monday</option>
              <option value="Tuesday">Tuesday</option>
              <option value="Wednesday">Wednesday</option>
              <option value="Thursday">Thursday</option>
              <option value="Friday">Friday</option>
              <option value="Saturday">Saturday</option>
              <option value="Sunday">Sunday</option>
            </select>
          </div>

          <div class="form-group">
            <label for="sch-start">OPD Start Time *</label>
            <input type="time" id="sch-start" name="start_time" class="form-control" value="09:00" required>
          </div>

          <div class="form-group">
            <label for="sch-end">OPD End Time *</label>
            <input type="time" id="sch-end" name="end_time" class="form-control" value="14:00" required>
          </div>

          <button type="submit" class="btn btn-primary">Save OPD Schedule</button>
        </form>
      </div>
    </div>
  </section>

  <!-- 6. Active Weekly OPD Schedules Table -->
  <section style="margin-bottom: 32px;">
    <h2>Doctor Weekly OPD Schedules ({{ $schedules->count() }})</h2>
    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse; background: #ffffff;">
        <thead>
          <tr style="background: #f1f5f9; text-align: left;">
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Doctor</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Hospital</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Day</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">OPD Hours</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($schedules as $sch)
            <tr>
              <td style="padding: 10px; border: 1px solid #cbd5e1;"><strong>{{ $sch->doctor->user->name ?? 'N/A' }}</strong></td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $sch->hospital->name ?? 'N/A' }}</td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $sch->day_of_week }}</td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                {{ \Carbon\Carbon::parse($sch->start_time)->format('h:i A') }} -
                {{ \Carbon\Carbon::parse($sch->end_time)->format('h:i A') }}
              </td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                <form action="{{ url('/admin/schedules/' . $sch->id . '/delete') }}" method="POST" onsubmit="return confirm('Remove this schedule slot?');">
                  @csrf
                  <button type="submit" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.85rem; border-color: #dc2626; color: #dc2626;">
                    Delete
                  </button>
                </form>
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- 7. Manage User Accounts -->
  <section style="margin-bottom: 32px;">
    <h2>Manage User Accounts ({{ $users->count() }})</h2>
    <div style="overflow-x: auto;">
      <table style="width: 100%; border-collapse: collapse; background: #ffffff;">
        <thead>
          <tr style="background: #f1f5f9; text-align: left;">
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Name</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Email</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Role</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Status</th>
            <th style="padding: 10px; border: 1px solid #cbd5e1;">Action</th>
          </tr>
        </thead>
        <tbody>
          @foreach($users as $u)
            <tr>
              <td style="padding: 10px; border: 1px solid #cbd5e1;"><strong>{{ $u->name }}</strong></td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $u->email }}</td>
              <td style="padding: 10px; border: 1px solid #cbd5e1; text-transform: uppercase;">{{ $u->role }}</td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                @if($u->is_active)
                  <strong style="color: #15803d;">ACTIVE</strong>
                @else
                  <strong style="color: #dc2626;">DEACTIVATED</strong>
                @endif
              </td>
              <td style="padding: 10px; border: 1px solid #cbd5e1;">
                @if($u->id !== auth()->id())
                  <form action="{{ url('/admin/users/' . $u->id . '/toggle') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-outline" style="padding: 5px 10px; font-size: 0.85rem;">
                      {{ $u->is_active ? 'Deactivate' : 'Activate' }}
                    </button>
                  </form>
                @else
                  <span style="color: #64748b; font-size: 0.88rem;">Current Admin</span>
                @endif
              </td>
            </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </section>

  <!-- 8. Recent System Appointments Monitor -->
  <section style="margin-bottom: 32px;">
    <h2>Recent Appointments Across All Hospitals</h2>
    @if($recentAppointments->count() > 0)
      <div style="overflow-x: auto;">
        <table style="width: 100%; border-collapse: collapse; background: #ffffff;">
          <thead>
            <tr style="background: #f1f5f9; text-align: left;">
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Date & Token</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Patient</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Doctor</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Hospital</th>
              <th style="padding: 10px; border: 1px solid #cbd5e1;">Status</th>
            </tr>
          </thead>
          <tbody>
            @foreach($recentAppointments as $appt)
              <tr>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">
                  {{ $appt->appointment_date->format('d M Y') }} — <strong>Token #{{ $appt->token_number }}</strong>
                </td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $appt->patient->user->name ?? 'N/A' }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $appt->doctor->user->name ?? 'N/A' }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1;">{{ $appt->hospital->name ?? 'N/A' }}</td>
                <td style="padding: 10px; border: 1px solid #cbd5e1; text-transform: uppercase;">
                  <strong>{{ $appt->status }}</strong>
                </td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    @else
      <p>No appointments booked yet.</p>
    @endif
  </section>

  <!-- 9. Contact Us Messages Inbox -->
  <section>
    <h2>Contact Us Inbox ({{ $messages->count() }})</h2>
    @if($messages->count() > 0)
      <div class="card-grid">
        @foreach($messages as $msg)
          <article class="hospital-card" style="border-left: 4px solid {{ $msg->is_read ? '#94a3b8' : '#0284c7' }};">
            <span class="badge {{ $msg->is_read ? 'badge-govt' : 'badge-private' }}">
              {{ $msg->is_read ? 'Read' : 'New Message' }}
            </span>
            <h3 style="margin-top: 8px;">{{ $msg->subject }}</h3>
            <p><strong>From:</strong> {{ $msg->name }} ({{ $msg->email }})</p>
            <p>{{ $msg->message }}</p>
            <p style="font-size: 0.85rem; color: #64748b;">Sent: {{ $msg->created_at->format('d M Y, h:i A') }}</p>

            @if(!$msg->is_read)
              <form action="{{ url('/admin/messages/' . $msg->id . '/read') }}" method="POST">
                @csrf
                <button type="submit" class="btn btn-outline" style="padding: 6px 12px; font-size: 0.85rem;">
                  Mark as Read
                </button>
              </form>
            @endif
          </article>
        @endforeach
      </div>
    @else
      <p>No visitor messages received yet.</p>
    @endif
  </section>
@endsection