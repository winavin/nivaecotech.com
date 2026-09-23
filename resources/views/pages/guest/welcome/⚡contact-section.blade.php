<?php

use Livewire\Component;

new class extends Component {}; ?>

<section id="contact" class="dark">
  <div class="wrap">
    <div class="contact-grid">
      <div class="reveal">
        <p class="eyebrow">Get In Touch</p>
        <h3>Let's discuss your green future.</h3>
        <p style="color:rgba(247,245,238,0.7);margin-bottom:24px;line-height:1.6;">Whether you're looking for utility-scale solar parks, rooftop EPC, operations &amp; maintenance, or project consulting, our team is here to assist you.</p>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 1 1 16 0z"/><circle cx="12" cy="10" r="2.6"/></svg>
          <div>
            <strong>Headquarter:</strong><br>
            2nd Floor, Monte Rosa, 205 A &amp; B, Sinhgad Rd, Hingne Khurd, Pune, Maharashtra 411051
          </div>
        </div>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z"/></svg>
          <a href="tel:+919404366896">+91 9404 366 896</a>
        </div>
        <div class="contact-line">
          <svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
          <a href="mailto:info@nivaecotech.com">info@nivaecotech.com</a>
        </div>
        <div class="social-row">
          <a href="https://www.facebook.com/nivaecotech" target="_blank" rel="noopener" aria-label="Facebook"><svg viewBox="0 0 24 24" stroke-width="1.6"><path d="M14 9h3V6h-3a3 3 0 00-3 3v2H9v3h2v6h3v-6h3l1-3h-4V9a1 1 0 011-1z"/></svg></a>
          <a href="https://www.linkedin.com/company/niva-ecotech-pvt-ltd/people/" target="_blank" rel="noopener" aria-label="LinkedIn"><svg viewBox="0 0 24 24" stroke-width="1.6"><rect x="3" y="9" width="4" height="12"/><circle cx="5" cy="5" r="1.6"/><path d="M11 21v-7a3 3 0 016 0v7M17 21v-7"/></svg></a>
        </div>
      </div>
      <div class="reveal">
        <div class="form-card">
          <div class="form-row">
            <div class="field"><label for="fname">Your Name</label><input id="fname" type="text" placeholder="Full name"></div>
            <div class="field"><label for="femail">Your Email</label><input id="femail" type="email" placeholder="you@company.com"></div>
          </div>
          <div class="form-row">
            <div class="field"><label for="fservice">Select a Service</label>
              <select id="fservice">
                <option>Solar Park Development</option>
                <option>Rooftop Solar EPC</option>
                <option>Operations &amp; Maintenance</option>
                <option>Fund Raising</option>
                <option>Project Consulting</option>
              </select>
            </div>
            <div class="field"><label for="fphone">Contact Number</label><input id="fphone" type="tel" placeholder="+91 9404 366 896"></div>
          </div>
          <div class="field" style="margin-bottom:16px;">
            <label for="fmsg">Special Request / Message</label>
            <textarea id="fmsg" placeholder="Tell us about your project requirements and site details"></textarea>
          </div>
          <x-guest.button type="button" variant="primary" onclick="alert('Thank you for contacting Niva Ecotech! We will reach out shortly.')" style="width:100%; justify-content:center;">Request a Callback</x-guest.button>
        </div>
      </div>
    </div>
  </div>
</section>
