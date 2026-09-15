<!-- HEADER -->
<header id="mainHeader">
  <div class="navbar">
    <!-- Brand Logo -->
    <a href="{{ route('home') }}" wire:navigate class="brand" aria-label="Niva Ecotech Homepage">
      <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo">
      <div class="brand-text">
        <strong>NIVA ECOTECH</strong>
        <span>Committed to ecological revolution</span>
      </div>
    </a>

    <!-- Clean, Streamlined Desktop Links -->
    <nav class="links" id="navLinks">
      <!-- Services Dropdown -->
      <div class="nav-dropdown" id="servicesDropdown">
        <button type="button" class="dropdown-trigger" aria-haspopup="true" aria-expanded="false">
          Services
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="dropdown-menu" role="menu">
          <a href="{{ route('guest.services.solar-park-development') }}" wire:navigate role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Solar Park Development</strong>
              <span>Utility scale ground mount parks</span>
            </div>
          </a>
          <a href="{{ route('guest.services.rooftop-solar-epc') }}" wire:navigate role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Rooftop Solar EPC</strong>
              <span>C&amp;I and residential rooftop systems</span>
            </div>
          </a>
          <a href="{{ route('guest.services.operations-maintenance') }}" wire:navigate role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Operations &amp; Maintenance</strong>
              <span>Preventive care &amp; plant monitoring</span>
            </div>
          </a>
          <a href="{{ route('guest.services.fund-raising') }}" wire:navigate role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Fund Raising</strong>
              <span>Project financing &amp; equity structuring</span>
            </div>
          </a>
          <a href="{{ route('guest.services.project-consulting') }}" wire:navigate role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Project Consulting</strong>
              <span>Feasibility, regulatory &amp; DISCOM liaison</span>
            </div>
          </a>
        </div>
      </div>

      <!-- Portfolio Dropdown -->
      <div class="nav-dropdown" id="portfolioDropdown">
        <button type="button" class="dropdown-trigger" aria-haspopup="true" aria-expanded="false">
          Portfolio
          <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
        </button>
        <div class="dropdown-menu" role="menu">
          <a href="{{ route('guest.portfolio.solar-parks') }}" wire:navigate role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><rect x="2" y="6" width="9" height="6"/><rect x="13" y="6" width="9" height="6"/><rect x="2" y="14" width="9" height="6"/><rect x="13" y="14" width="9" height="6"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Solar Parks</strong>
              <span>Utility-scale projects across India</span>
            </div>
          </a>
          <a href="{{ route('guest.portfolio.rooftop') }}" wire:navigate role="menuitem">
            <div class="dropdown-icon">
              <svg viewBox="0 0 24 24" stroke-width="2"><path d="M4 21V10l8-6 8 6v11"/><path d="M9 21v-6h6v6"/></svg>
            </div>
            <div class="dropdown-info">
              <strong>Rooftop Solar</strong>
              <span>Commercial &amp; industrial installations</span>
            </div>
          </a>
        </div>
      </div>

      <!-- Blog Link -->
      <a href="{{ route('guest.blogs.index') }}" wire:navigate>Blog</a>

      <!-- About Us Link -->
      <a href="{{ route('home') }}#about" wire:navigate>About Us</a>
    </nav>

    <!-- Header Actions -->
    <div class="header-actions">
      <button type="button" class="nav-iso-btn" id="isoModalTrigger" title="View ISO 9001:2015 Certificate" aria-label="View ISO 9001:2015 Certificate" aria-haspopup="dialog">
        <img src="{{ asset('images/iso-9001-2015.svg') }}" alt="ISO 9001:2015 Certified" class="nav-iso-icon">
        <div class="nav-iso-text">
          <span class="nav-iso-code">ISO 9001:2015</span>
          <span class="nav-iso-tag">CERTIFIED</span>
        </div>
      </button>
      <x-guest.button :href="route('guest.contact')" wire:navigate size="sm" class="nav-consult-btn" title="Book a Consultation" aria-label="Book a Consultation">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" class="nav-consult-icon" aria-hidden="true">
          <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
          <line x1="16" y1="2" x2="16" y2="6"></line>
          <line x1="8" y1="2" x2="8" y2="6"></line>
          <line x1="3" y1="10" x2="21" y2="10"></line>
          <path d="M9 16l2 2 4-4"></path>
        </svg>
        <span class="nav-consult-text">Book a Consultation</span>
      </x-guest.button>
      <button class="burger" id="burgerBtn" aria-label="Toggle navigation menu" aria-expanded="false">
        <span></span><span></span><span></span>
      </button>
    </div>
  </div>
</header>

<!-- Mobile Drawer Navigation (Direct Child of Body) -->
<div class="mobile-nav" id="mobileNav">
  <div class="mobile-nav-links">
    <!-- Mobile Services Accordion -->
    <div class="mobile-accordion">
      <button type="button" class="mobile-accordion-toggle" id="mobileServicesBtn">
        <span>Services</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      <div class="mobile-accordion-content" id="mobileServicesContent">
        <a href="{{ route('guest.services.solar-park-development') }}" wire:navigate>
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>
          Solar Park Development
        </a>
        <a href="{{ route('guest.services.rooftop-solar-epc') }}" wire:navigate>
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"/></svg>
          Rooftop Solar EPC
        </a>
        <a href="{{ route('guest.services.operations-maintenance') }}" wire:navigate>
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"/><path d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
          Operations &amp; Maintenance
        </a>
        <a href="{{ route('guest.services.fund-raising') }}" wire:navigate>
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/></svg>
          Fund Raising
        </a>
        <a href="{{ route('guest.services.project-consulting') }}" wire:navigate>
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/></svg>
          Project Consulting
        </a>
      </div>
    </div>

    <!-- Mobile Portfolio Accordion -->
    <div class="mobile-accordion">
      <button type="button" class="mobile-accordion-toggle" id="mobilePortfolioBtn">
        <span>Portfolio</span>
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2"><path d="M6 9l6 6 6-6"/></svg>
      </button>
      <div class="mobile-accordion-content" id="mobilePortfolioContent">
        <a href="{{ route('guest.portfolio.solar-parks') }}" wire:navigate>
          <svg viewBox="0 0 24 24" stroke-width="2"><rect x="2" y="6" width="9" height="6"/><rect x="13" y="6" width="9" height="6"/><rect x="2" y="14" width="9" height="6"/><rect x="13" y="14" width="9" height="6"/></svg>
          Solar Parks
        </a>
        <a href="{{ route('guest.portfolio.rooftop') }}" wire:navigate>
          <svg viewBox="0 0 24 24" stroke-width="2"><path d="M4 21V10l8-6 8 6v11"/><path d="M9 21v-6h6v6"/></svg>
          Rooftop Solar
        </a>
      </div>
    </div>

    <!-- Mobile Blog Link -->
    <a href="{{ route('guest.blogs.index') }}" wire:navigate>
      <span>Blog &amp; Insights</span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:16px;height:16px;"><path d="M9 18l6-6-6-6"/></svg>
    </a>

    <!-- Mobile About Us Link -->
    <a href="{{ route('home') }}#about" wire:navigate>
      <span>About Us</span>
      <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" style="width:16px;height:16px;"><path d="M9 18l6-6-6-6"/></svg>
    </a>
  </div>

  <div class="mobile-nav-actions">
    <button type="button" class="mobile-iso-badge" id="mobileIsoModalTrigger" title="View ISO 9001:2015 Certificate" aria-label="View ISO 9001:2015 Certificate" aria-haspopup="dialog">
      <img src="{{ asset('images/iso-9001-2015.svg') }}" alt="ISO 9001:2015 Certified" class="nav-iso-icon">
      <div class="mobile-iso-text">
        <span class="mobile-iso-code">ISO 9001:2015</span>
        <span class="mobile-iso-tag">CERTIFIED COMPANY</span>
      </div>
    </button>
    <x-guest.button :href="route('guest.contact')" wire:navigate size="md" style="width:100%;">Book a Consultation</x-guest.button>
  </div>
</div>

<!-- ISO Certificate Modal -->
<div class="iso-modal-backdrop" id="isoCertificateModal" role="dialog" aria-modal="true" aria-labelledby="isoModalTitle" aria-hidden="true">
  <!-- Mobile Floating Close Button -->
  <button type="button" class="iso-modal-mobile-close" id="isoModalMobileCloseBtn" aria-label="Close certificate modal" title="Close modal">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
      <line x1="18" y1="6" x2="6" y2="18"></line>
      <line x1="6" y1="6" x2="18" y2="18"></line>
    </svg>
  </button>

  <div class="iso-modal-container">
    <div class="iso-modal-card">
      <!-- Modal Header -->
      <div class="iso-modal-header">
        <div class="iso-modal-header-left">
          <div class="iso-modal-badge">
            <img src="{{ asset('images/iso-9001-2015.svg') }}" alt="ISO Logo" class="nav-iso-icon" style="width: 14px; height: 14px;">
            <span>Quality Management System</span>
          </div>
          <h3 id="isoModalTitle" class="iso-modal-title">ISO 9001:2015 Certified</h3>
          <p class="iso-modal-subtitle">Niva Ecotech Private Limited &bull; Certificate No: <strong>IN63525A</strong></p>
        </div>
        <div class="iso-modal-actions">
          <a href="{{ asset('images/iso-certificate.jpg') }}" target="_blank" rel="noopener noreferrer" class="iso-modal-btn-ext" title="Open full resolution in new tab">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" style="width: 14px; height: 14px;"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
            <span>Full View</span>
          </a>
          <button type="button" class="iso-modal-close-btn" id="isoModalCloseBtn" aria-label="Close certificate modal" title="Close modal (Esc)">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" style="width: 18px; height: 18px;">
              <line x1="18" y1="6" x2="6" y2="18"></line>
              <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
          </button>
        </div>
      </div>

      <!-- Modal Body (Certificate Image) -->
      <div class="iso-modal-body">
        <div class="iso-modal-image-wrapper">
          <img src="{{ asset('images/iso-certificate.jpg') }}" alt="ISO 9001:2015 Certificate - Niva Ecotech Private Limited" class="iso-certificate-img" loading="eager" decoding="async">
        </div>
      </div>

      <!-- Modal Footer -->
      <div class="iso-modal-footer">
        <div class="iso-modal-scope">
          <strong>Certified Scope:</strong> Solar System Design, Development, Installation, Statutory Approvals &amp; Post Installation Services.
        </div>
        <div class="iso-modal-accreditation">
          <span>Accredited by EGAC &amp; IAF MLA</span>
        </div>
      </div>
    </div>
  </div>
</div>
