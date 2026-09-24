<?php

use Livewire\Component;

new class extends Component {}; ?>

@push('preload')
    <!-- High-Priority Preload Link for Instant About Section Rendering -->
    <link rel="preload" as="image" href="{{ asset('storage/assets/about-solar-farm.jpg') }}" fetchpriority="high">
    <script>
        (function() {
            var homeUrls = ["{{ asset('storage/assets/about-solar-farm.jpg') }}"];
            homeUrls.forEach(function(url) {
                var img = new Image();
                img.decoding = 'async';
                img.src = url;
            });
        })();
    </script>
@endpush

<section class="light" id="about">
  <div class="wrap">
    <div class="about-grid">
      <div class="reveal">
        <p class="eyebrow">Why Choose Niva Ecotech?</p>
        <h2 style="margin-bottom:20px;">Financial gains, convenience &amp; <em>future-proof investments.</em></h2>
        <div class="about-copy">
          <p>At Niva Ecotech, we stand out as your ideal partner in harnessing the power of sustainable energy solutions. With over nine years of experience, 200+ MW delivered, and 25+ Ground Mounted &amp; 150+ Rooftop clients, totaling 175+ satisfied clients across India, we build renewable assets designed for superior long-term performance.</p>
          <p>Our expertise, comprehensive services, proven track record, client-centric approach, turnkey convenience, and transparent communication set us apart.</p>
        </div>
        <ul class="about-points">
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Expertise that Matters</strong>
            </div>
            <p class="about-point-desc">Our experienced team brings a wealth of knowledge ensuring success from conception to completion.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Comprehensive Solution</strong>
            </div>
            <p class="about-point-desc">From project planning to maintenance, we offer a full-suite service covering every facet of solar energy.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Proven Track Record</strong>
            </div>
            <p class="about-point-desc">With a portfolio of successful projects, Niva Ecotech has a track record that speaks to our commitment to excellence.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Client-Centric Approach</strong>
            </div>
            <p class="about-point-desc">Your needs are at the heart of everything we do. We tailor our services to meet your unique requirements.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Turnkey Convenience</strong>
            </div>
            <p class="about-point-desc">Leave the complexities to us. Our turnkey solutions free you from technicalities to focus on what you do best.</p>
          </li>
          <li class="about-point-item">
            <div class="about-point-header">
              <span class="about-point-bullet" aria-hidden="true">
                <svg viewBox="0 0 16 16" fill="none">
                  <circle cx="8" cy="8" r="4" fill="currentColor"/>
                  <circle cx="8" cy="8" r="7" stroke="currentColor" stroke-opacity="0.35" stroke-width="1.5"/>
                </svg>
              </span>
              <strong class="about-point-title">Transparent Communication</strong>
            </div>
            <p class="about-point-desc">We believe in open and honest communication. Throughout the project, we keep you informed for well-informed decisions.</p>
          </li>
        </ul>
      </div>
      <div class="reveal about-media">
        <div class="about-photo" id="aboutPhotoContainer">
          <img id="aboutParallaxImg" src="{{ asset('storage/assets/about-solar-farm.jpg') }}" alt="Aerial drone view of Niva Ecotech utility-scale solar farm" width="800" height="600" loading="eager" decoding="async" fetchpriority="high">
        </div>
        <div class="about-badge" id="aboutParallaxBadge">
          <div class="num">9+</div>
          <div class="cap">Years in Renewable&nbsp;Energy</div>
        </div>
      </div>
    </div>
  </div>
</section>
