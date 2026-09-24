<?php

use App\Models\Blog;
use Database\Seeders\BlogSeeder;
use Illuminate\Support\Facades\File;

test('blog seeder seeds blogs with responsive cover images', function () {
    $this->seed(BlogSeeder::class);

    $marathiBlog = Blog::where('slug', 'myt-aadesh-2026-cha-audyogik-v-vyavasayik-grahakanvar-parinam')->first();
    expect($marathiBlog)->not->toBeNull()
        ->and($marathiBlog->title)->toBe('MYT आदेश २०२६ चा औद्योगिक व व्यावसायिक ग्राहकांवर परिणाम')
        ->and($marathiBlog->category)->toBe('धोरण आणि नियम')
        ->and($marathiBlog->hasMedia('cover'))->toBeTrue();

    $media = $marathiBlog->getFirstMedia('cover');
    expect($media->hasResponsiveImages())->toBeTrue()
        ->and($media->responsiveImages()->files)->not->toBeEmpty();

    $bessBlog = Blog::where('slug', 'maharashtras-new-bess-policy-what-solar-buyers-need-to-know-in-2026')->first();
    expect($bessBlog)->not->toBeNull()
        ->and($bessBlog->hasMedia('cover'))->toBeTrue()
        ->and($bessBlog->getFirstMedia('cover')->hasResponsiveImages())->toBeTrue();

    $moduleBlog = Blog::where('slug', 'types-of-solar-modules-available-in-the-indian-market')->first();
    expect($moduleBlog)->not->toBeNull()
        ->and($moduleBlog->hasMedia('cover'))->toBeTrue()
        ->and($moduleBlog->getFirstMedia('cover')->hasResponsiveImages())->toBeTrue();
});

test('guest blog page renders responsive image tag for seeded blogs', function () {
    $this->seed(BlogSeeder::class);

    $marathiResponse = $this->get(route('guest.blogs.show', 'myt-aadesh-2026-cha-audyogik-v-vyavasayik-grahakanvar-parinam'));
    $marathiResponse->assertOk()
        ->assertSee('srcset', false)
        ->assertSee('responsive-images', false)
        ->assertSee('MYT आदेश २०२६ चा औद्योगिक व व्यावसायिक ग्राहकांवर परिणाम', false);

    $bessResponse = $this->get(route('guest.blogs.show', 'maharashtras-new-bess-policy-what-solar-buyers-need-to-know-in-2026'));
    $bessResponse->assertOk()
        ->assertSee('srcset', false)
        ->assertSee('responsive-images', false);
});

test('guest blog page renders parsed markdown HTML in body section', function () {
    $this->seed(BlogSeeder::class);

    $bessResponse = $this->get(route('guest.blogs.show', 'maharashtras-new-bess-policy-what-solar-buyers-need-to-know-in-2026'));
    $bessResponse->assertOk()
        ->assertSee('<h2>Historic Storage Mandate for Maharashtra Solar</h2>', false)
        ->assertSee('<h3>The 50% / 2-Hour Storage Mandate</h3>', false)
        ->assertSee('<blockquote>', false)
        ->assertDontSee('## Historic Storage Mandate');

    $marathiResponse = $this->get(route('guest.blogs.show', 'myt-aadesh-2026-cha-audyogik-v-vyavasayik-grahakanvar-parinam'));
    $marathiResponse->assertOk()
        ->assertSee('<table>', false)
        ->assertSee('<thead>', false)
        ->assertSee('<th', false)
        ->assertSee('<td', false)
        ->assertDontSee('### परिचय');
});

test('temporary seed images exist in development environment', function () {
    $tempDir = resource_path('temp_images');
    expect(File::isDirectory($tempDir))->toBeTrue()
        ->and(File::isDirectory($tempDir.'/blogs'))->toBeTrue();

    $files = File::files($tempDir.'/blogs');
    $filenames = array_map(fn ($f) => $f->getFilename(), $files);

    expect($filenames)->toContain('solar-module-types.jpg')
        ->toContain('maharashtra-bess-policy.jpg')
        ->toContain('merc-myt-marathi.jpg');
});
