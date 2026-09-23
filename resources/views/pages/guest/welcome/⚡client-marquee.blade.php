<?php

use Livewire\Component;

new class extends Component {
    /**
     * @return array{scrollerClients: array<int, array{file: string, name: string}>}
     */
    public function with(): array
    {
        return [
            'scrollerClients' => [
                ['file' => 'menon-pistons.jpg', 'name' => 'Menon Pistons'],
                ['file' => 'sanstar.jpg', 'name' => 'Sanstar'],
                ['file' => 'menon-pistons-and-rings.jpg', 'name' => 'Menon Pistons and Rings'],
                ['file' => 'finolex-plasson.jpg', 'name' => 'Finolex Plasson'],
                ['file' => 'precision-camshaft-limited.jpg', 'name' => 'Precision Camshafts Limited'],
                ['file' => 'bajaj-castings.jpg', 'name' => 'Bajaj Castings'],
                ['file' => 'western-coal-india.jpg', 'name' => 'Western Coal India'],
                ['file' => 'mayura-steels-private-limited.jpg', 'name' => 'Mayura Steels'],
                ['file' => 'kasturi-foundry.jpg', 'name' => 'Kasturi Foundry'],
                ['file' => 'adm-joinflex-private-limited.jpg', 'name' => 'ADM Joinflex'],
                ['file' => 'deeksha-exports.jpg', 'name' => 'Deeksha Exports'],
                ['file' => 'castco.jpg', 'name' => 'Castco'],
                ['file' => 'kie-engineering.jpg', 'name' => 'KIE Engineering'],
                ['file' => 'kw-polypack.jpg', 'name' => 'KW Polypack'],
                ['file' => 'litens-automotive.jpg', 'name' => 'Litens Automotive'],
                ['file' => 'jagadeesh-castings.jpg', 'name' => 'Jagadeesh Castings'],
                ['file' => 'ravicam-manufacturing.jpg', 'name' => 'Ravicam Manufacturing'],
                ['file' => 'ravikiran-paper.jpg', 'name' => 'Ravikiran Paper'],
                ['file' => 'samudra-electronics-private-limited.jpg', 'name' => 'Samudra Electronics'],
                ['file' => 'sapre-auto-ancilary.jpg', 'name' => 'Sapre Auto Ancillary'],
                ['file' => 'seinumero-nirman-private-limited.jpg', 'name' => 'Seinumero Nirman'],
                ['file' => 'siddhivinayak-hospital.jpg', 'name' => 'Siddhivinayak Hospital'],
                ['file' => 'sumit-packaging.jpg', 'name' => 'Sumit Packaging'],
                ['file' => 'hotel-ssk-solitaire.jpg', 'name' => 'Hotel SSK Solitaire'],
                ['file' => 'maks.png', 'name' => 'MAKS'],
                ['file' => 'shri-power-sp-college.png', 'name' => 'Shri Power - SP College'],
                ['file' => 'armee.png', 'name' => 'Armee'],
                ['file' => 'vikran.png', 'name' => 'Vikran'],
                ['file' => 'jmr.png', 'name' => 'JMR'],
                ['file' => 'mungi.png', 'name' => 'Mungi'],
                ['file' => 'epic.png', 'name' => 'EPIC'],
                ['file' => 'trent.png', 'name' => 'Trent'],
            ],
        ];
    }
}; ?>

<section class="hero-marquee-section" aria-label="Trusted Clients">
  <div class="marquee-header">
    <span class="marquee-title">Trusted by 200+ Leading Industrial Enterprises Across India</span>
  </div>
  <div class="marquee-container">
    <div class="marquee-track">
      <div class="marquee-group">
        @foreach($scrollerClients as $client)
          <div class="marquee-card" title="{{ $client['name'] }}">
            <img src="{{ asset('images/clients/' . $client['file']) }}" alt="{{ $client['name'] }}" loading="eager" decoding="async">
          </div>
        @endforeach
      </div>
      <div class="marquee-group" aria-hidden="true">
        @foreach($scrollerClients as $client)
          <div class="marquee-card" title="{{ $client['name'] }}">
            <img src="{{ asset('images/clients/' . $client['file']) }}" alt="{{ $client['name'] }}" loading="eager" decoding="async">
          </div>
        @endforeach
      </div>
    </div>
  </div>

  <!-- Component Preloader for Client Logos -->
  <script>
    (function() {
      var clientImgs = [
        @foreach($scrollerClients as $client)
          "{{ asset('images/clients/' . $client['file']) }}",
        @endforeach
      ];
      clientImgs.forEach(function(src) {
        var img = new Image();
        img.decoding = 'async';
        img.src = src;
      });
    })();
  </script>
</section>
