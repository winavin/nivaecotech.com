<!-- FOOTER -->
<footer>
  <div class="wrap">
    <div class="footer-grid">
      <div>
        <a href="{{ route('home') }}" wire:navigate class="brand" aria-label="Niva Ecotech Homepage" style="margin-bottom:16px;">
          <img src="{{ asset('images/Logo.svg') }}" alt="Niva Ecotech Logo">
          <div class="brand-text">
            <strong>NIVA ECOTECH</strong>
            <span>Committed to ecological revolution</span>
          </div>
        </a>
        <p style="max-width:280px;font-size:13px;line-height:1.6;color:rgba(247,245,238,0.7);">"Empowering Your Future with Sustainable Excellence." India's trusted partner for solar park development, rooftop solar EPC, O&amp;M, and clean energy financing.</p>
      </div>
      <div>
        <h4>Services</h4>
        <ul>
          <li><a href="{{ route('guest.services.solar-park-development') }}" wire:navigate>Solar Park Development</a></li>
          <li><a href="{{ route('guest.services.rooftop-solar-epc') }}" wire:navigate>Rooftop Solar EPC</a></li>
          <li><a href="{{ route('guest.services.operations-maintenance') }}" wire:navigate>Operations &amp; Maintenance</a></li>
          <li><a href="{{ route('guest.services.fund-raising') }}" wire:navigate>Fund Raising</a></li>
          <li><a href="{{ route('guest.services.project-consulting') }}" wire:navigate>Project Consulting</a></li>
        </ul>
      </div>
      <div>
        <h4>Quick Links</h4>
        <ul>
          <li><a href="{{ route('guest.portfolio.solar-parks') }}" wire:navigate>Solar Parks Portfolio</a></li>
          <li><a href="{{ route('guest.portfolio.rooftop') }}" wire:navigate>Rooftop Portfolio</a></li>
          <li><a href="{{ route('home') }}#work" wire:navigate>Core Solutions</a></li>
          <li><a href="{{ route('home') }}#methodology" wire:navigate>Methodology</a></li>
          <li><a href="{{ route('home') }}#team" wire:navigate>Leadership Team</a></li>
          <li><a href="{{ route('home') }}#clients" wire:navigate>Esteemed Clients</a></li>
          <li><a href="{{ route('guest.blogs.index') }}" wire:navigate>Blog &amp; Insights</a></li>
          <li><a href="{{ route('guest.contact') }}" wire:navigate>Contact Us</a></li>
          <li><a href="{{ route('login') }}" wire:navigate>Login</a></li>
        </ul>
      </div>
      <div>
        <h4>Stay In Touch</h4>
        <p style="font-size:13px;margin-bottom:12px;color:rgba(247,245,238,0.65);">Get updates on new solar projects &amp; clean energy insights.</p>
        <div class="field"><input type="email" placeholder="Email address" style="background:rgba(247,245,238,0.06);border-color:rgba(247,245,238,0.18);color:var(--white);"></div>
      </div>
    </div>
    <div class="footer-bottom">
      <span>&copy; Niva Ecotech Private Limited {{ date('Y') }}. All rights reserved.</span>
      <div class="footer-bottom-links">
        <a href="{{ route('login') }}" wire:navigate>Login</a>
        <span>•</span>
        <span>Pune, Maharashtra, India</span>
      </div>
    </div>
  </div>
</footer>

<a href="https://wa.me/919404366896" target="_blank" rel="noopener noreferrer" class="float-btn" aria-label="Chat with Niva Ecotech on WhatsApp">
  <svg viewBox="0 0 24 24" fill="currentColor">
    <path d="M.057 24l1.687-6.163c-1.041-1.804-1.588-3.849-1.587-5.946.003-6.556 5.338-11.891 11.893-11.891 3.181.001 6.167 1.24 8.413 3.488 2.245 2.248 3.481 5.236 3.48 8.414-.003 6.557-5.338 11.892-11.893 11.892-1.99-.001-3.951-.5-5.688-1.448l-6.305 1.654zm6.597-3.807c1.676.995 3.276 1.591 5.316 1.592 5.448 0 9.886-4.434 9.889-9.885.002-5.462-4.415-9.89-9.881-9.892-5.452 0-9.887 4.434-9.889 9.884-.001 2.225.651 3.891 1.746 5.634l-.999 3.648 3.818-.981zm10.536-7.876c-.279-.14-1.653-.816-1.909-.909-.256-.093-.442-.14-.628.14-.186.279-.721.909-.884 1.095-.163.186-.326.21-.605.07-.279-.14-1.178-.434-2.244-1.385-.829-.739-1.389-1.652-1.552-1.931-.163-.279-.018-.43.122-.569.126-.125.279-.326.419-.489.14-.163.186-.279.279-.465.093-.186.047-.372-.023-.512-.07-.14-.628-1.512-.86-2.07-.226-.542-.456-.468-.628-.477-.163-.008-.349-.01-.535-.01-.186 0-.488.07-.744.349-.256.279-.977.954-.977 2.326s1.001 2.698 1.14 2.884c.14.186 1.968 3.005 4.77 4.213.667.288 1.188.46 1.594.59.67.214 1.28.184 1.763.112.538-.08 1.653-.675 1.886-1.326.233-.651.233-1.21.163-1.326-.07-.116-.256-.186-.535-.326z"/>
  </svg>
</a>
