<?php

use App\Models\ClientBusiness;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    /**
     * @return Collection<int, ClientBusiness>
     */
    #[Computed]
    public function scrollerClients(): Collection
    {
        return ClientBusiness::query()
            ->showOnWelcome()
            ->with('media')
            ->orderBy('name')
            ->get()
            ->filter(fn (ClientBusiness $client) => $client->hasMedia('logo'))
            ->values();
    }
}; ?>

<section class="hero-marquee-section" aria-label="Trusted Clients">
  <div class="marquee-header">
    <span class="marquee-title">Trusted by 200+ Leading Industrial Enterprises Across India</span>
  </div>
  <div class="marquee-container">
    <div class="marquee-track">
      <div class="marquee-group">
        @foreach($this->scrollerClients as $client)
          @if($media = $client->getFirstMedia('logo'))
            <div class="marquee-card" title="{{ $client->name }}">
              {{ $media->img()->attributes([
                  'alt' => $client->name,
                  'loading' => 'eager',
                  'decoding' => 'async',
              ]) }}
            </div>
          @endif
        @endforeach
      </div>
      <div class="marquee-group" aria-hidden="true">
        @foreach($this->scrollerClients as $client)
          @if($media = $client->getFirstMedia('logo'))
            <div class="marquee-card" title="{{ $client->name }}">
              {{ $media->img()->attributes([
                  'alt' => $client->name,
                  'loading' => 'eager',
                  'decoding' => 'async',
              ]) }}
            </div>
          @endif
        @endforeach
      </div>
    </div>
  </div>

  <!-- Component Preloader for Client Logos -->
  <script>
    (function() {
      var clientImgs = [
        @foreach($this->scrollerClients as $client)
          @if($media = $client->getFirstMedia('logo'))
            "{{ $media->getUrl() }}",
          @endif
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
