<?php

use App\Models\Project;
use Illuminate\Database\Eloquent\Collection;
use Livewire\Attributes\Computed;
use Livewire\Component;

new class extends Component {
    /**
     * @return Collection<int, Project>
     */
    #[Computed]
    public function featuredProjects(): Collection
    {
        $featured = Project::with('media')->featured()->published()->ordered()->take(4)->get();
        if ($featured->count() < 4) {
            $needed = 4 - $featured->count();
            $more = Project::with('media')->published()
                ->whereNotIn('id', $featured->pluck('id'))
                ->ordered()
                ->take($needed)
                ->get();
            $featured = $featured->concat($more);
        }

        return $featured;
    }
}; ?>

<section id="portfolio" class="light">
  <div class="wrap">
    <div class="section-head reveal">
      <p class="eyebrow">Featured Portfolio</p>
      <h2>High-performance solar parks &amp; installations.</h2>
      <p>A glimpse of our landmark commissioned utility-scale and open access solar parks across Maharashtra and India.</p>
    </div>
    <div class="portfolio-grid">
      @foreach($this->featuredProjects as $project)
        <livewire:project-card :key="'feat-'.$project->id" :project="$project" class="reveal" />
      @endforeach
    </div>

    <!-- Portfolio Navigation CTAs -->
    <div class="reveal" style="margin-top:40px;display:flex;justify-content:center;gap:14px;flex-wrap:wrap;">
      <a href="{{ route('guest.portfolio.solar-parks') }}" wire:navigate class="btn btn-primary">View All Solar Parks</a>
      <a href="{{ route('guest.portfolio.rooftop') }}" wire:navigate class="btn btn-ghost" style="color:var(--deep);border-color:var(--line-light);">View Rooftop Portfolio</a>
    </div>
  </div>
</section>
