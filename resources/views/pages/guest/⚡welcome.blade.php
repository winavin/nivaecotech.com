<?php

use Livewire\Attributes\Layout;
use Livewire\Attributes\Title;
use Livewire\Component;

new #[Layout('layouts.guest')] #[Title('Niva Ecotech Pvt. Ltd. — Solar EPC, BESS, Open Access & Rooftop Power Plants')] class extends Component {}; ?>

<div>
    <livewire:pages::guest.welcome.hero />
    <livewire:pages::guest.welcome.stat-strip />
    <livewire:pages::guest.welcome.client-marquee />
    <livewire:pages::guest.welcome.about />
    <livewire:pages::guest.welcome.trust-strip />
    <livewire:pages::guest.welcome.services />
    <livewire:pages::guest.welcome.methodology />
    <livewire:pages::guest.welcome.leadership />
    <livewire:pages::guest.welcome.testimonials />
    <livewire:pages::guest.welcome.featured-portfolio />
    <livewire:pages::guest.welcome.insights />
    <livewire:pages::guest.welcome.cta-banner />
    <livewire:pages::guest.welcome.contact-section />
</div>
