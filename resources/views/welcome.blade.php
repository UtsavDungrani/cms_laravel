@extends('layouts.app')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
  <div class="container">
    <h1 class="hero-title">Resolve Your Complaints Effortlessly</h1>
    <p class="hero-subtitle">
      A modern platform to register, track, and resolve your complaints with
      ease. Get your issues addressed quickly and efficiently.
    </p>
    <a href="{{ url('users/register') }}" class="btn btn-hero btn-lg">
      <i class="fas fa-paper-plane"></i> Get Started
    </a>
  </div>
</section>

<!-- Features Section -->
<section class="features-section">
  <div class="container">
    <h2 class="section-title">How It Works</h2>
    <div class="row">
      <div class="col-md-4 mb-4">
        <div class="feature-card text-center">
          <div class="feature-icon">
            <i class="fas fa-edit"></i>
          </div>
          <h3 class="feature-title">Register Complaint</h3>
          <p>
            Create a detailed complaint with necessary information and
            documents in just a few minutes.
          </p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="feature-card text-center">
          <div class="feature-icon">
            <i class="fas fa-sync-alt"></i>
          </div>
          <h3 class="feature-title">Track Progress</h3>
          <p>
            Monitor the status of your complaint in real-time and receive
            updates on resolution progress.
          </p>
        </div>
      </div>
      <div class="col-md-4 mb-4">
        <div class="feature-card text-center">
          <div class="feature-icon">
            <i class="fas fa-check-circle"></i>
          </div>
          <h3 class="feature-title">Get Resolution</h3>
          <p>
            Receive timely resolution to your complaints and close the loop
            with satisfaction feedback.
          </p>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- CTA Section -->
<section class="cta-section">
  <div class="container">
    <h2 class="cta-title">Ready to Resolve Your Complaints?</h2>
    <p class="lead">
      Join thousands of satisfied users who have successfully resolved their
      issues with our platform.
    </p>
    <a href="{{ url('users/registration') }}" class="btn btn-cta btn-lg">
      <i class="fas fa-user-plus"></i> Create Account
    </a>
  </div>
</section>
@endsection

@section('scripts')
<script>
  // Add animation to feature cards on scroll
  document.addEventListener("DOMContentLoaded", function () {
    const featureCards = document.querySelectorAll(".feature-card");

    const observer = new IntersectionObserver(
      (entries) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.style.opacity = 1;
            entry.target.style.transform = "translateY(0)";
          }
        });
      },
      { threshold: 0.1 }
    );

    featureCards.forEach((card) => {
      card.style.opacity = 0;
      card.style.transform = "translateY(20px)";
      card.style.transition = "opacity 0.6s ease, transform 0.6s ease";
      observer.observe(card);
    });
  });
</script>
@endsection
