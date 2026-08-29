<?php

use App\Models\Blog;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;

uses(RefreshDatabase::class);

test('guest can view published blogs on blogs index page', function () {
    $publishedBlog = Blog::factory()->create([
        'title' => 'Solar Energy Future in India',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    $draftBlog = Blog::factory()->draft()->create([
        'title' => 'Unpublished Secret Solar Tech',
    ]);

    $response = $this->get(route('guest.blogs.index'));

    $response->assertStatus(200)
        ->assertSee('Solar Energy Future in India')
        ->assertDontSee('Unpublished Secret Solar Tech');
});

test('guest can search blogs by keyword', function () {
    Blog::factory()->create([
        'title' => 'Bifacial Solar Panels Guide',
        'category' => 'Rooftop EPC',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    Blog::factory()->create([
        'title' => 'Hydroelectric Systems',
        'category' => 'Other',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('guest.blogs.index', ['search' => 'Bifacial']));

    $response->assertStatus(200)
        ->assertSee('Bifacial Solar Panels Guide')
        ->assertDontSee('Hydroelectric Systems');
});

test('guest can filter blogs by category', function () {
    Blog::factory()->create([
        'title' => 'Large Scale Solar Parks',
        'category' => 'Solar Parks',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    Blog::factory()->create([
        'title' => 'Factory Rooftop Solutions',
        'category' => 'Rooftop EPC',
        'status' => 'published',
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('guest.blogs.index', ['category' => 'Solar Parks']));

    $response->assertStatus(200)
        ->assertSee('Large Scale Solar Parks')
        ->assertDontSee('Factory Rooftop Solutions');
});

test('guest can view published blog post and views count increments', function () {
    $blog = Blog::factory()->create([
        'title' => 'Preventive Maintenance Protocol',
        'slug' => 'preventive-maintenance-protocol',
        'status' => 'published',
        'published_at' => now()->subDay(),
        'views_count' => 10,
    ]);

    $response = $this->get(route('guest.blogs.show', $blog->slug));

    $response->assertStatus(200)
        ->assertSee('Preventive Maintenance Protocol');

    expect($blog->fresh()->views_count)->toBe(11);
});

test('guest cannot view draft blog post', function () {
    $draftBlog = Blog::factory()->draft()->create([
        'title' => 'Unreleased Draft Article',
        'slug' => 'unreleased-draft-article',
    ]);

    $response = $this->get(route('guest.blogs.show', $draftBlog->slug));

    $response->assertStatus(404);
});

test('home page displays blogs marked with show_on_home', function () {
    $homeBlog = Blog::factory()->onHome()->create([
        'title' => 'Featured Homepage Solar Story',
    ]);

    $hiddenBlog = Blog::factory()->create([
        'title' => 'Hidden From Home Page Story',
        'status' => 'published',
        'show_on_home' => false,
        'published_at' => now()->subDay(),
    ]);

    $response = $this->get(route('home'));

    $response->assertStatus(200)
        ->assertSee('Featured Homepage Solar Story')
        ->assertDontSee('Hidden From Home Page Story');
});

test('unauthenticated user is redirected from admin blogs index', function () {
    $response = $this->get(route('blogs.index'));

    $response->assertRedirect('/login');
});

test('authenticated user can view livewire blogs management component', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    Livewire::test('pages::super-admin.blogs.index')
        ->assertStatus(200);
});

test('authenticated user can create a blog post', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::super-admin.blogs.edit')
        ->set('title', 'Engineering High Performance Inverters')
        ->set('category', 'Solar Parks')
        ->set('excerpt', 'Deep dive into solar inverters.')
        ->set('content', 'Full comprehensive article on string and central inverter engineering in solar plants.')
        ->set('status', 'published')
        ->set('show_on_home', true)
        ->set('tagsInput', 'Inverters, Engineering, Solar')
        ->call('saveBlog')
        ->assertHasNoErrors()
        ->assertRedirect(route('blogs.index'));

    $this->assertDatabaseHas('blogs', [
        'title' => 'Engineering High Performance Inverters',
        'category' => 'Solar Parks',
        'user_id' => $user->id,
        'status' => 'published',
        'show_on_home' => true,
    ]);
});

test('author can edit their own blog post', function () {
    $author = User::factory()->create();
    $blog = Blog::factory()->create([
        'user_id' => $author->id,
        'title' => 'Original Title',
        'content' => 'Original content body with sufficient words.',
    ]);

    Livewire::actingAs($author)
        ->test('pages::super-admin.blogs.edit', ['blog' => $blog->id])
        ->set('title', 'Updated Article Title')
        ->call('saveBlog')
        ->assertHasNoErrors()
        ->assertRedirect(route('blogs.index'));

    expect($blog->fresh()->title)->toBe('Updated Article Title');
});

test('user cannot edit another users blog post unless super admin', function () {
    $author = User::factory()->create();
    $otherUser = User::factory()->create();
    $blog = Blog::factory()->create([
        'user_id' => $author->id,
        'title' => 'Authors Private Article',
    ]);

    Livewire::actingAs($otherUser)
        ->test('pages::super-admin.blogs.edit', ['blog' => $blog->id])
        ->assertForbidden();
});

test('super admin can edit and delete any users blog post', function () {
    $superAdminRole = Role::create(['name' => 'Super Admin', 'slug' => 'super-admin']);
    $superAdmin = User::factory()->create();
    $superAdmin->assignRole($superAdminRole);

    $author = User::factory()->create();
    $blog = Blog::factory()->create([
        'user_id' => $author->id,
        'title' => 'Author Article',
        'content' => 'Content for testing super admin moderation powers.',
    ]);

    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.blogs.edit', ['blog' => $blog->id])
        ->set('title', 'Super Admin Moderated Title')
        ->call('saveBlog')
        ->assertHasNoErrors()
        ->assertRedirect(route('blogs.index'));

    expect($blog->fresh()->title)->toBe('Super Admin Moderated Title');

    Livewire::actingAs($superAdmin)
        ->test('pages::super-admin.blogs.index')
        ->call('deleteBlog', $blog->id);

    $this->assertDatabaseMissing('blogs', ['id' => $blog->id]);
});

test('author can toggle show_on_home status', function () {
    $author = User::factory()->create();
    $blog = Blog::factory()->create([
        'user_id' => $author->id,
        'show_on_home' => false,
    ]);

    Livewire::actingAs($author)
        ->test('pages::super-admin.blogs.index')
        ->call('toggleHomeStatus', $blog->id);

    expect($blog->fresh()->show_on_home)->toBeTrue();
});

test('user can create blog using wysiwyg editor', function () {
    $user = User::factory()->create();

    Livewire::actingAs($user)
        ->test('pages::super-admin.blogs.edit')
        ->set('title', 'WYSIWYG Built Solar Article')
        ->set('category', 'Rooftop EPC')
        ->set('excerpt', 'Constructed with WordPress style WYSIWYG editor.')
        ->set('content', '<h2>Comprehensive Solar Engineering</h2><p>High quality rooftop solar installations.</p>')
        ->call('saveBlog', true)
        ->assertHasNoErrors()
        ->assertRedirect(route('blogs.index'));

    $this->assertDatabaseHas('blogs', [
        'title' => 'WYSIWYG Built Solar Article',
        'category' => 'Rooftop EPC',
        'user_id' => $user->id,
        'status' => 'published',
    ]);
});

test('author can edit content in wysiwyg editor', function () {
    $author = User::factory()->create();
    $blog = Blog::factory()->create([
        'user_id' => $author->id,
        'title' => 'Initial Article',
        'content' => '<p>Original paragraph.</p>',
    ]);

    Livewire::actingAs($author)
        ->test('pages::super-admin.blogs.edit', ['blog' => $blog->id])
        ->set('content', '<p>Updated paragraph with <strong>bold</strong> technical specs.</p>')
        ->call('saveBlog', false)
        ->assertHasNoErrors();

    expect($blog->fresh()->content)->toContain('Updated paragraph with');
});
