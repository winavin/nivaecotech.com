<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Contact Us - Niva Ecotech')] class extends Component {
    public function with(): array
    {
        return [
            'description' => 'Get in touch with Niva Ecotech for sustainable energy solutions. We are here to assist you with your solar projects.',
        ];
    }
}; ?>

<div>
<!-- Page Hero Section -->
<section class="hero" style="padding-bottom: 50px;">
    <div class="panel-grid"></div>
    <div class="wrap" style="position: relative; text-align: center;">
        <p class="eyebrow" style="color:var(--amber-soft); justify-content: center;">Get In Touch</p>
        <h1 style="font-size: clamp(32px, 4.5vw, 54px); margin-bottom: 16px;">
            Let's Discuss Your <em>Green Future.</em>
        </h1>
        <p class="lede" style="max-width: 680px; margin: 0 auto;">
            Ready to start your sustainability journey? Our solar engineering experts are here to assist with feasibility, EPC, O&amp;M, and project financing.
        </p>
    </div>
</section>

<!-- Main Contact Section -->
<section class="light" style="background: var(--paper);">
    <div class="wrap">
        <div class="contact-grid">

            <!-- Left Column: Contact Info & Map -->
            <div class="reveal">
                <div class="section-head" style="margin-bottom: 28px;">
                    <p class="eyebrow">Connect With Us</p>
                    <h2>We're here to answer every question.</h2>
                    <p>Reach out directly to our leadership or project consultants for tailored advice on your renewable energy investments.</p>
                </div>

                <!-- Info Cards Grid -->
                <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap: 18px; margin-bottom: 28px;">
                    <!-- Headquarter -->
                    <div class="profile-card" style="padding: 22px;">
                        <div class="profile-icon" style="margin-top: 0;">
                            <svg viewBox="0 0 24 24" stroke-width="1.8">
                                <path d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                            </svg>
                        </div>
                        <h3 style="font-size: 16px; margin-bottom: 6px;">Headquarter</h3>
                        <p style="font-size: 13px; line-height: 1.5; color: rgba(10,22,20,0.75);">
                            2nd Floor, Monte Rosa, 205 A &amp; B, Sinhgad Rd, Hingne Khurd, Pune, Maharashtra 411051
                        </p>
                    </div>

                    <!-- Direct Contact -->
                    <div class="profile-card" style="padding: 22px;">
                        <div class="profile-icon" style="margin-top: 0;">
                            <svg viewBox="0 0 24 24" stroke-width="1.8">
                                <path d="M3 5a2 2 0 012-2h2l2 5-2 1a11 11 0 006 6l1-2 5 2v2a2 2 0 01-2 2A16 16 0 013 5z" />
                            </svg>
                        </div>
                        <h3 style="font-size: 16px; margin-bottom: 6px;">Direct Line</h3>
                        <p style="font-size: 13px; line-height: 1.6; color: rgba(10,22,20,0.75);">
                            <strong>Phone:</strong> <a href="tel:+919404366896" style="color:var(--copper);font-family:var(--font-mono);">+91 9404 366 896</a><br>
                            <strong>Director:</strong> <a href="tel:+919890993201" style="color:var(--copper);font-family:var(--font-mono);">+91 989 099 3201</a><br>
                            <strong>Email:</strong> <a href="mailto:info@nivaecotech.com" style="color:var(--copper);">info@nivaecotech.com</a>
                        </p>
                    </div>
                </div>

                <!-- Google Map Embed -->
                <div style="border-radius: 14px; overflow: hidden; border: 1px solid var(--line-light); height: 260px; box-shadow: 0 4px 18px -4px rgba(10,22,20,0.06);">
                    <iframe
                        src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3783.3941470473917!2d73.81881531489269!3d18.511099987414457!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x3bc2bf8f7d882093%3A0x62479603094d8205!2sPinnac%20Apartments!5e0!3m2!1sen!2sin!4v1628585461245!5m2!1sen!2sin"
                        width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy"></iframe>
                </div>
            </div>

            <!-- Right Column: Contact Form -->
            <div class="reveal">
                <div class="form-card" style="box-shadow: 0 16px 36px -10px rgba(10,22,20,0.12); border: 1px solid var(--line-light);">
                    <h3 style="font-size: 20px; font-weight: 700; margin-bottom: 6px; color: var(--ink);">Send Us a Message</h3>
                    <p style="font-size: 13px; color: rgba(10,22,20,0.65); margin-bottom: 22px;">Fill out the form below and an engineer will respond within 24 business hours.</p>

                    <form onsubmit="event.preventDefault(); alert('Thank you for contacting Niva Ecotech! We will reach out shortly.');">
                        <div class="form-row">
                            <div class="field">
                                <label for="fname">First Name</label>
                                <input id="fname" type="text" placeholder="John" required>
                            </div>
                            <div class="field">
                                <label for="flast">Last Name</label>
                                <input id="flast" type="text" placeholder="Doe" required>
                            </div>
                        </div>

                        <div class="form-row">
                            <div class="field">
                                <label for="femail">Email Address</label>
                                <input id="femail" type="email" placeholder="john@company.com" required>
                            </div>
                            <div class="field">
                                <label for="fphone">Phone Number</label>
                                <input id="fphone" type="tel" placeholder="+91 9404 366 896" required>
                            </div>
                        </div>

                        <div class="field" style="margin-bottom: 14px;">
                            <label for="fservice">Service of Interest</label>
                            <select id="fservice" required>
                                <option value="" disabled selected>Select a service</option>
                                <option>Solar Park Development</option>
                                <option>Rooftop Solar EPC</option>
                                <option>Operations &amp; Maintenance</option>
                                <option>Fund Raising</option>
                                <option>Project Consulting</option>
                            </select>
                        </div>

                        <div class="field" style="margin-bottom: 20px;">
                            <label for="fmsg">Project Details / Message</label>
                            <textarea id="fmsg" placeholder="Tell us about your estimated load, available roof/land area, and location..." style="min-height: 110px;" required></textarea>
                        </div>

                        <x-guest.button type="submit" variant="primary" size="lg" style="width: 100%; justify-content: center;">
                            Send Message &rarr;
                        </x-guest.button>
                    </form>
                </div>
            </div>

        </div>
    </div>
</section>
</div>
