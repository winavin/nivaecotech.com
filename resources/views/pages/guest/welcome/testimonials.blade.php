<?php

use App\Models\Testimonial;
use Livewire\Component;

new class extends Component {
    /**
     * @return array{testimonialsRow1: array<int, array<string, mixed>>, testimonialsRow2: array<int, array<string, mixed>>}
     */
    public function with(): array
    {
        $activeTestimonials = Testimonial::query()->with(['clientBusiness.media'])->active()->ordered()->get();

        if ($activeTestimonials->isNotEmpty()) {
            $row1Models = $activeTestimonials->where('row', 1);
            $row2Models = $activeTestimonials->where('row', 2);

            if ($row1Models->isEmpty() && $row2Models->isNotEmpty()) {
                $row1Models = $row2Models;
            } elseif ($row2Models->isEmpty() && $row1Models->isNotEmpty()) {
                $row2Models = $row1Models;
            }

            $mapTestimonial = function (Testimonial $t): array {
                return [
                    'author' => $t->author,
                    'role' => $t->role,
                    'company' => $t->company,
                    'quote' => $t->quote,
                    'tag' => $t->tag ?? 'Solar EPC',
                    'metric' => $t->metric ?? 'Clean Energy',
                    'initials' => $t->avatar_initials,
                    'logo' => $t->logo ?? 'Logo.svg',
                    'logo_url' => $t->logo_url ?? asset('images/Logo.svg'),
                ];
            };

            $testimonialsRow1 = $row1Models->map($mapTestimonial)->values()->all();
            $testimonialsRow2 = $row2Models->map($mapTestimonial)->values()->all();
        } else {
            $testimonialsRow1 = [
                [
                    'quote' => 'Niva Ecotech executed our multi-megawatt captive solar park ahead of schedule with flawless grid synchronization. Their engineering rigor reduced our overall energy tariffs by over 40%.',
                    'author' => 'Amit Deshpande',
                    'role' => 'Vice President',
                    'company' => 'Menon Pistons Ltd.',
                    'initials' => 'AD',
                    'logo' => 'menon-pistons.jpg',
                    'logo_url' => asset('images/clients/menon-pistons.jpg'),
                    'tag' => '4.8 MW Captive Park',
                    'metric' => '42% Tariff Cut',
                ],
                [
                    'quote' => 'Transitioning our continuous processing facilities to clean solar power was seamless. Niva’s end-to-end liaisoning with MSEDCL and high-efficiency module engineering exceeded all yield targets.',
                    'author' => 'Sambhav Chowdhary',
                    'role' => 'Managing Director',
                    'company' => 'Sanstar Ltd.',
                    'initials' => 'SC',
                    'logo' => 'sanstar.jpg',
                    'logo_url' => asset('images/clients/sanstar.jpg'),
                    'tag' => 'Open Access Solar',
                    'metric' => '6.2 GWh Annual Yield',
                ],
                [
                    'quote' => 'Their turnkey EPC expertise for heavy industrial rooftop solar is unmatched. The customized mounting structures and BESS integration delivered rock-solid stability for our manufacturing lines.',
                    'author' => 'Ravindra Joshi',
                    'role' => 'Director & CFO',
                    'company' => 'Precision Camshafts Limited',
                    'initials' => 'RJ',
                    'logo' => 'precision-camshaft-limited.jpg',
                    'logo_url' => asset('images/clients/precision-camshaft-limited.jpg'),
                    'tag' => 'Rooftop EPC + BESS',
                    'metric' => 'Zero Grid Downtime',
                ],
                [
                    'quote' => 'Niva Ecotech’s proactive regulatory approvals and robust string inverter configuration gave us immediate financial ROI and full carbon footprint reduction across our steel plants.',
                    'author' => 'Chandrashekhar Dolli',
                    'role' => 'Managing Director',
                    'company' => 'Mayura Steels Pvt. Ltd.',
                    'initials' => 'CD',
                    'logo' => 'mayura-steels-private-limited.jpg',
                    'logo_url' => asset('images/clients/mayura-steels-private-limited.jpg'),
                    'tag' => '2.5 MW Ground Mount',
                    'metric' => '100% Green Compliance',
                ],
                [
                    'quote' => 'Healthcare requires zero power interruptions. Niva Ecotech engineered a bespoke rooftop solar system with smart hybrid storage that powers our critical care facilities sustainably.',
                    'author' => 'Dr. Rahul Shinde',
                    'role' => 'Director',
                    'company' => 'Siddhivinayak Hospital',
                    'initials' => 'RS',
                    'logo' => 'siddhivinayak-hospital.jpg',
                    'logo_url' => asset('images/clients/siddhivinayak-hospital.jpg'),
                    'tag' => 'Healthcare Solar + Storage',
                    'metric' => '24/7 Clean Power',
                ],
            ];

            $testimonialsRow2 = [
                [
                    'quote' => 'The rooftop solar installation engineered by Niva Ecotech delivered remarkable generation efficiency from day one. Their structural engineering and safety protocols on our industrial shed were exemplary.',
                    'author' => 'Milind Dhopeshwarkar',
                    'role' => 'Vice President',
                    'company' => 'Menon Piston Rings Pvt. Ltd.',
                    'initials' => 'MD',
                    'logo' => 'menon-pistons-and-rings.jpg',
                    'logo_url' => asset('images/clients/menon-pistons-and-rings.jpg'),
                    'tag' => '2.0 MW Captive Rooftop',
                    'metric' => '99.2% Plant Uptime',
                ],
                [
                    'quote' => 'The technical precision and safety standards exhibited during our 3.2 MW open-access project set a benchmark. They are our trusted long-term partner for all clean energy expansion across India.',
                    'author' => 'Vijay Jadhav',
                    'role' => 'Director - Operations',
                    'company' => 'Finolex Plasson Industries',
                    'initials' => 'VJ',
                    'logo' => 'finolex-plasson.jpg',
                    'logo_url' => asset('images/clients/finolex-plasson.jpg'),
                    'tag' => '3.2 MW Open Access',
                    'metric' => 'Fast-Track Clearance',
                ],
                [
                    'quote' => 'From land topography assessment and HT line approvals to Tier-1 inverter commissioning, Niva’s team proved to be true renewable energy leaders. Our power costs dropped drastically within 90 days.',
                    'author' => 'Niraj Zanwar',
                    'role' => 'Managing Director',
                    'company' => 'Kasturi Foundry',
                    'initials' => 'NZ',
                    'logo' => 'kasturi-foundry.jpg',
                    'logo_url' => asset('images/clients/kasturi-foundry.jpg'),
                    'tag' => 'Heavy Foundry Solar',
                    'metric' => '38% Power Cost Cut',
                ],
                [
                    'quote' => 'Our manufacturing operations demand sustainable and cost-effective power. Niva Ecotech’s rooftop solar solutions enabled us to achieve our clean energy goals while drastically lowering operating costs.',
                    'author' => 'Dhananjay Shedbale',
                    'role' => 'Director',
                    'company' => 'Deeksha Exports Pvt. Ltd.',
                    'initials' => 'DS',
                    'logo' => 'deeksha-exports.jpg',
                    'logo_url' => asset('images/clients/deeksha-exports.jpg'),
                    'tag' => 'Industrial Rooftop EPC',
                    'metric' => '35% OPEX Savings',
                ],
            ];
        }

        return [
            'testimonialsRow1' => $testimonialsRow1,
            'testimonialsRow2' => $testimonialsRow2,
        ];
    }
}; ?>

<section id="clients" class="light testimonials-section" style="background:var(--paper-2);">
  <div class="wrap">
    <div class="section-head reveal" style="text-align: center; max-width: 780px; margin: 0 auto 44px;">
      <p class="eyebrow" style="justify-content: center;">
        <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5"><path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z"/></svg>
        Esteemed Clients &amp; Testimonials
      </p>
      <h2 style="margin-top: 8px;">Trusted by India's leading industrial enterprises.</h2>
      <p style="margin-top: 12px; font-size: 16px;">Hear how our turnkey solar parks, rooftop EPC, and open access power plants drive substantial tariff savings and clean energy independence.</p>
    </div>
  </div>

  <div class="testimonials-marquee-wrapper">
    <!-- Row 1: Leftward Auto Scroll -->
    <div class="testimonials-marquee-container">
      <div class="testimonials-marquee-track testimonials-scroll-left">
        <div class="testimonials-group">
          @foreach(array_merge($testimonialsRow1, $testimonialsRow1) as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ !empty($t['logo_url']) ? $t['logo_url'] : asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="eager" decoding="async">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">&ldquo;{{ $t['quote'] }}&rdquo;</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} &middot; <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
        <div class="testimonials-group" aria-hidden="true">
          @foreach(array_merge($testimonialsRow1, $testimonialsRow1) as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ !empty($t['logo_url']) ? $t['logo_url'] : asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="eager" decoding="async">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">&ldquo;{{ $t['quote'] }}&rdquo;</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} &middot; <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>

    <!-- Row 2: Rightward Auto Scroll -->
    <div class="testimonials-marquee-container">
      <div class="testimonials-marquee-track testimonials-scroll-right">
        <div class="testimonials-group">
          @foreach(array_merge($testimonialsRow2, $testimonialsRow2) as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ !empty($t['logo_url']) ? $t['logo_url'] : asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="eager" decoding="async">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">&ldquo;{{ $t['quote'] }}&rdquo;</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} &middot; <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
        <div class="testimonials-group" aria-hidden="true">
          @foreach(array_merge($testimonialsRow2, $testimonialsRow2) as $t)
            <div class="testimonial-card">
              <div class="testimonial-header">
                <div class="testimonial-logo-wrap" title="{{ $t['company'] }}">
                  <img src="{{ !empty($t['logo_url']) ? $t['logo_url'] : asset('images/clients/' . $t['logo']) }}" alt="{{ $t['company'] }}" loading="eager" decoding="async">
                </div>
                <div class="testimonial-meta-badge">
                  <div class="testimonial-stars" aria-label="5 out of 5 stars">
                    @for($i=0; $i<5; $i++)
                      <svg viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/></svg>
                    @endfor
                  </div>
                  <span class="testimonial-tag">{{ $t['tag'] }}</span>
                </div>
              </div>

              <p class="testimonial-quote">&ldquo;{{ $t['quote'] }}&rdquo;</p>

              <div class="testimonial-footer">
                <div class="testimonial-author">
                  <div class="testimonial-avatar">{{ $t['initials'] }}</div>
                  <div class="testimonial-author-details">
                    <h5>{{ $t['author'] }}</h5>
                    <p>{{ $t['role'] }} &middot; <strong style="color:var(--deep);font-weight:600;">{{ $t['company'] }}</strong></p>
                  </div>
                </div>
                <span class="testimonial-metric">
                  <svg viewBox="0 0 24 24"><path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/></svg>
                  {{ $t['metric'] }}
                </span>
              </div>
            </div>
          @endforeach
        </div>
      </div>
    </div>
  </div>
</section>
