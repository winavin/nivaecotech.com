<?php

use App\Enums\UserRole;
use App\Models\Testimonial;
use App\Models\User;
use Livewire\Livewire;

test('welcome page renders active published testimonials from database', function () {
    Testimonial::query()->delete();

    Testimonial::factory()->create([
        'author' => 'Rajesh Sharma',
        'company' => 'Solar Solutions Ltd.',
        'quote' => 'Great solar EPC execution by Niva Ecotech.',
        'is_active' => true,
        'status' => 'published',
        'row' => 1,
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Rajesh Sharma')
        ->assertSee('Solar Solutions Ltd.')
        ->assertSee('Great solar EPC execution by Niva Ecotech.');
});

test('welcome page does not render draft testimonials', function () {
    Testimonial::query()->delete();

    Testimonial::factory()->create([
        'author' => 'Draft Author',
        'company' => 'Draft Company',
        'quote' => 'This draft quote should never be visible on the public homepage.',
        'is_active' => true,
        'status' => 'draft',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Draft Author')
        ->assertDontSee('Draft Company')
        ->assertDontSee('This draft quote should never be visible on the public homepage.');
});

test('welcome page does not render inactive testimonials', function () {
    Testimonial::query()->delete();

    Testimonial::factory()->create([
        'author' => 'Hidden Reviewer',
        'company' => 'Secret Industries',
        'quote' => 'This review should not be visible anywhere on the public website.',
        'is_active' => false,
        'status' => 'published',
    ]);

    $this->get(route('home'))
        ->assertOk()
        ->assertDontSee('Hidden Reviewer')
        ->assertDontSee('Secret Industries');
});

test('unauthenticated guest cannot access admin testimonials page', function () {
    $this->get(route('testimonials.index'))
        ->assertRedirect(route('login'));
});

test('regular employee without admin rights cannot access admin testimonials page', function () {
    $employee = User::factory()->create([
        'type' => UserRole::Employee,
    ]);

    $this->actingAs($employee)
        ->get(route('testimonials.index'))
        ->assertForbidden();
});

test('admin user can access admin testimonials management page', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $this->actingAs($admin)
        ->get(route('testimonials.index'))
        ->assertOk()
        ->assertSee('Client Testimonials');
});

test('super admin can create a new testimonial via livewire', function () {
    $superAdmin = User::factory()->create([
        'type' => UserRole::SuperAdmin,
    ]);

    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.testimonials.index')
        ->set('author', 'Anil Mehta')
        ->set('role', 'Chief Executive Officer')
        ->set('company', 'Mehta Textiles')
        ->set('quote', 'Niva Ecotech reduced our annual power bills by 45% through open access solar.')
        ->set('tag', '3.5 MW Open Access')
        ->set('metric', '45% Cost Reduction')
        ->set('initials', 'AM')
        ->set('rating', 5)
        ->set('row', 1)
        ->set('sort_order', 10)
        ->set('is_active', true)
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('testimonials', [
        'author' => 'Anil Mehta',
        'company' => 'Mehta Textiles',
        'tag' => '3.5 MW Open Access',
        'row' => 1,
    ]);
});

test('admin can update an existing testimonial', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $testimonial = Testimonial::factory()->create([
        'author' => 'Original Author',
        'company' => 'Original Corp',
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.testimonials.index')
        ->call('openEditModal', $testimonial->id)
        ->set('author', 'Updated Author Name')
        ->set('company', 'Updated Corp Name')
        ->call('save')
        ->assertHasNoErrors();

    $this->assertDatabaseHas('testimonials', [
        'id' => $testimonial->id,
        'author' => 'Updated Author Name',
        'company' => 'Updated Corp Name',
    ]);
});

test('admin can toggle status between draft and published', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $testimonial = Testimonial::factory()->create([
        'status' => 'published',
        'is_active' => true,
    ]);

    Livewire::actingAs($admin)
        ->test('pages::super-admin.testimonials.index')
        ->call('toggleStatus', $testimonial->id);

    expect($testimonial->fresh()->status)->toBe('draft')
        ->and($testimonial->fresh()->is_active)->toBeFalse();

    Livewire::actingAs($admin)
        ->test('pages::super-admin.testimonials.index')
        ->call('toggleStatus', $testimonial->id);

    expect($testimonial->fresh()->status)->toBe('published')
        ->and($testimonial->fresh()->is_active)->toBeTrue();
});

test('admin can delete a testimonial', function () {
    $admin = User::factory()->create([
        'type' => UserRole::Admin,
    ]);

    $testimonial = Testimonial::factory()->create();

    Livewire::actingAs($admin)
        ->test('pages::super-admin.testimonials.index')
        ->call('confirmDelete', $testimonial->id)
        ->call('deleteTestimonial');

    $this->assertDatabaseMissing('testimonials', [
        'id' => $testimonial->id,
    ]);
});
