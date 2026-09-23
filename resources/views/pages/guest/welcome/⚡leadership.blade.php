<?php

use Livewire\Component;

new class extends Component {
    /**
     * @return array{teamMembersRow3: array<int, array{name: string, role: string, desc: string, photo: string}>}
     */
    public function with(): array
    {
        return [
            'teamMembersRow3' => [
                [
                    'name' => 'Sashank Sapre',
                    'role' => 'Channel Management Associate',
                    'desc' => 'Provides professional advisory support and assists management on assigned organizational matters.',
                    'photo' => 'shashank-sapre.jpeg',
                ],
                [
                    'name' => 'Sagar Dalvi',
                    'role' => 'Manager - HR',
                    'desc' => 'Leads HR operations, recruitment, employee engagement, payroll coordination, compliance and workforce development.',
                    'photo' => 'sagar-dalvi.jpeg',
                ],
                [
                    'name' => 'Santosh Kadu',
                    'role' => 'Head - Business Development (Rooftop)',
                    'desc' => 'Seasoned solar energy professional with 26+ years of experience in business development, sales, and rooftop solutions.',
                    'photo' => 'santosh-kadu.jpeg',
                ],
                [
                    'name' => 'Raj Pandit',
                    'role' => 'Assistant Manager – Projects (Design & Execution)',
                    'desc' => 'Managing end-to-end solar project planning, design coordination, and execution. Responsible for design review, vendor coordination, site execution, quality, timelines, commissioning, and project handover.',
                    'photo' => 'raj-pandit.jpeg',
                ],
                [
                    'name' => 'Mahesh Patil',
                    'role' => 'Site Administrator',
                    'desc' => 'Oversees project site administration, operational workflow execution, documentation, and on-site logistics.',
                    'photo' => 'mahesh-patil.jpeg',
                ],
                [
                    'name' => 'Praphulla Kamble',
                    'role' => 'Project Management Executive',
                    'desc' => 'Utility-scale solar project and O&M professional with 5+ years of experience in project delivery and performance analysis.',
                    'photo' => 'praphulla-kamble.jpeg',
                ],
                [
                    'name' => 'Ketaki Gudadhe',
                    'role' => 'Junior Design Engineer',
                    'desc' => 'Junior Design Engineer supporting solar PV engineering designs, drawings, automation, and project documentation.',
                    'photo' => 'ketaki-gudadhe.jpeg',
                ],
            ],
        ];
    }
}; ?>

<section id="team" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Our Leadership Team</p>
      <h2>Guiding Niva Ecotech towards sustainable energy excellence.</h2>
      <p style="color:rgba(10,22,20,0.7);max-width:620px;margin-top:8px;">Guiding Niva Ecotech towards pioneering sustainable energy solutions and ecological revolution.</p>
    </div>

    <!-- Row 1: Principal Leadership (2 cards) -->
    <div class="team-grid">
      <!-- 1: Ajay Mundada -->
      <div class="team-card reveal">
        <div class="team-photo-wrap">
          <img src="{{ asset('images/team/ajay-mundada.jpeg') }}" alt="Ajay Mundada - Founder & Director" loading="eager" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info">
          <h4>Ajay Mundada</h4>
          <span class="role">Founder &amp; Director</span>
          <p>Steering corporate strategy, utility-scale solar park development, and high-impact clean energy partnerships across India.</p>
        </div>
      </div>

      <!-- 2: Ayush Agarwal -->
      <div class="team-card reveal">
        <div class="team-photo-wrap">
          <img src="{{ asset('images/team/ayush-agarwal.jpeg') }}" alt="Ayush Agarwal - Director and CEO" loading="eager" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info">
          <h4>Ayush Agarwal</h4>
          <span class="role">Director and CEO</span>
          <p>Overseeing corporate leadership, project engineering, supply chain resilience, and turnkey EPC execution standards.</p>
        </div>
      </div>
    </div>

    <!-- Row 2: Executive Leadership (3 cards: Deepak, Sudhir, Pandit) -->
    <div class="team-subgrid reveal">
      <!-- 1: Deepak Mundada -->
      <div class="team-card-sm">
        <div class="team-photo-wrap-sm">
          <img src="{{ asset('images/team/deepak-mundada.jpeg') }}" alt="Deepak Mundada - Director - Asset Management" loading="eager" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info-sm">
          <h4>Deepak Mundada</h4>
          <span class="role-sm">Director - Asset Management</span>
          <p>Leading solar asset lifecycle operations, plant uptime &amp; yield optimization, preventive maintenance infrastructure, and long-term asset management.</p>
        </div>
      </div>

      <!-- 2: Dr. Sudhir Muthyala -->
      <div class="team-card-sm">
        <div class="team-photo-wrap-sm">
          <img src="{{ asset('images/team/dr-sudhir-muthyala.jpeg') }}" alt="Dr. Sudhir Muthyala - VP - Business Development" loading="eager" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info-sm">
          <h4>Dr. Sudhir Muthyala</h4>
          <span class="role-sm">VP - Business Development</span>
          <p>Driving corporate business expansion, strategic utility &amp; C&amp;I client acquisition, IPP partnerships, and clean energy venture growth across India.</p>
        </div>
      </div>

      <!-- 3: Aniruddha Pandit -->
      <div class="team-card-sm">
        <div class="team-photo-wrap-sm">
          <img src="{{ asset('images/team/aniruddha-pandit.jpeg') }}" alt="Aniruddha Pandit - VP Administration" loading="eager" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
        </div>
        <div class="team-info-sm">
          <h4>Aniruddha Pandit</h4>
          <span class="role-sm">VP Administration</span>
          <p>Directing organizational governance, corporate liaisoning, administrative workflows, and strategic operational excellence.</p>
        </div>
      </div>
    </div>

    <!-- Row 3: Operational & Engineering Team (4 members per row, flex centered) -->
    <div class="team-microgrid reveal">
      @foreach($teamMembersRow3 as $member)
        <div class="team-card-micro">
          <div class="team-photo-wrap-micro">
            <img src="{{ asset('images/team/' . $member['photo']) }}" alt="{{ $member['name'] }} - {{ $member['role'] }}" loading="eager" decoding="async" onerror="this.onerror=null;this.src='{{ asset('images/team/placeholder-avatar.svg') }}';">
          </div>
          <div class="team-info-micro">
            <h4>{{ $member['name'] }}</h4>
            <span class="role-micro">{{ $member['role'] }}</span>
            <p>{{ $member['desc'] }}</p>
          </div>
        </div>
      @endforeach
    </div>
  </div>

  <!-- Component Preloader for Leadership & Team Photos -->
  <script>
    (function() {
      var teamImgs = [
        "{{ asset('images/team/ajay-mundada.jpeg') }}",
        "{{ asset('images/team/ayush-agarwal.jpeg') }}",
        "{{ asset('images/team/deepak-mundada.jpeg') }}",
        "{{ asset('images/team/dr-sudhir-muthyala.jpeg') }}",
        "{{ asset('images/team/aniruddha-pandit.jpeg') }}",
        @foreach($teamMembersRow3 as $member)
          "{{ asset('images/team/' . $member['photo']) }}",
        @endforeach
      ];
      teamImgs.forEach(function(src) {
        var img = new Image();
        img.decoding = 'async';
        img.src = src;
      });
    })();
  </script>
</section>
