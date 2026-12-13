@extends('layouts.app')

@section('title', 'Contact Us - MediConnect')

@section('content')
  <section class="page-header">
    <h1>Contact Us</h1>
    <p>Have a question about hospital listings, doctor timings, or appointment booking? Send us a message.</p>
  </section>

  <section class="auth-section" style="max-width: 600px; margin: 24px auto; background: #ffffff; padding: 28px; border-radius: 8px; border: 1px solid #cbd5e1;">
    <form action="{{ url('/contact') }}" method="POST">
      @csrf

      <div class="form-group">
        <label for="name">Your Name</label>
        <input
          type="text"
          id="name"
          name="name"
          class="form-control"
          value="{{ old('name', auth()->user()->name ?? '') }}"
          placeholder="Enter your full name"
          required
        >
      </div>

      <div class="form-group">
        <label for="email">Email Address</label>
        <input
          type="email"
          id="email"
          name="email"
          class="form-control"
          value="{{ old('email', auth()->user()->email ?? '') }}"
          placeholder="e.g., name@example.com"
          required
        >
      </div>

      <div class="form-group">
        <label for="subject">Subject</label>
        <input
          type="text"
          id="subject"
          name="subject"
          class="form-control"
          value="{{ old('subject') }}"
          placeholder="e.g., OPD Timing Question"
          required
        >
      </div>

      <div class="form-group">
        <label for="message">Message</label>
        <textarea
          id="message"
          name="message"
          class="form-control"
          rows="5"
          placeholder="Write your message here..."
          required
        >{{ old('message') }}</textarea>
      </div>

      <div class="form-group">
        <button type="submit" class="btn btn-primary" style="width: 100%;">Send Message</button>
      </div>
    </form>
  </section>
@endsection