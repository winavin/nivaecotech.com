<?php

use App\Enums\IndianState;
use App\Enums\UserRole;
use App\Enums\VerificationStatus;
use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Livewire\Livewire;

test('verification settings page can be rendered', function () {
    $user = User::factory()->create();

    $this->actingAs($user);

    $this->get(route('verification.edit'))->assertOk();
});

test('user can update address and verification details with 6 digit postal code and gst number', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test('pages::settings.verification')
        ->set('address_line_1', '123 Solar Park Way')
        ->set('address_line_2', 'Block B')
        ->set('city', 'Ahmedabad')
        ->set('state', IndianState::Gujarat->value)
        ->set('postal_code', '380001')
        ->set('country', 'India')
        ->set('bank_name', 'State Bank of India')
        ->set('account_holder_name', 'John Doe')
        ->set('account_number', '987654321098')
        ->set('ifsc_code', 'SBIN0001234')
        ->set('branch_name', 'Main Branch')
        ->set('pan_number', 'ABCDE1234F')
        ->set('gst_number', '22AAAAA0000A1Z5')
        ->set('aadhar_number', '123456789012')
        ->call('updateVerificationInformation')
        ->assertHasNoErrors();

    $detail = $user->refresh()->detail;

    expect($detail->address_line_1)->toBe('123 Solar Park Way');
    expect($detail->city)->toBe('Ahmedabad');
    expect($detail->state)->toBe('Gujarat');
    expect($detail->postal_code)->toBe('380001');
    expect($detail->bank_name)->toBe('State Bank of India');
    expect($detail->pan_number)->toBe('ABCDE1234F');
    expect($detail->gst_number)->toBe('22AAAAA0000A1Z5');
    expect($detail->aadhar_number)->toBe('123456789012');
    expect($detail->verification_status)->toBe(VerificationStatus::ToBeVerified);
});

test('postal code requires 6 digit number', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test('pages::settings.verification')
        ->set('postal_code', '1234')
        ->call('updateVerificationInformation')
        ->assertHasErrors(['postal_code' => 'digits']);

    Livewire::test('pages::settings.verification')
        ->set('postal_code', '1234567')
        ->call('updateVerificationInformation')
        ->assertHasErrors(['postal_code' => 'digits']);
});

test('aadhar number requires 12 digit number', function () {
    $user = User::factory()->create();
    $this->actingAs($user);

    Livewire::test('pages::settings.verification')
        ->set('aadhar_number', '12345')
        ->call('updateVerificationInformation')
        ->assertHasErrors(['aadhar_number' => 'digits']);
});

test('user can upload pan, gst, and aadhar card images', function () {
    Storage::fake('public');

    $user = User::factory()->create();
    $this->actingAs($user);

    $panFile = UploadedFile::fake()->image('pan_card.jpg');
    $gstFile = UploadedFile::fake()->image('gst_certificate.jpg');
    $aadharFile = UploadedFile::fake()->image('aadhar_card.jpg');

    Livewire::test('pages::settings.verification')
        ->set('pan_card_image', $panFile)
        ->set('gst_certificate_image', $gstFile)
        ->set('aadhar_card_image', $aadharFile)
        ->call('updateVerificationInformation')
        ->assertHasNoErrors();

    $detail = $user->refresh()->detail;

    expect($detail->getFirstMedia('pan_card'))->not->toBeNull();
    expect($detail->getFirstMedia('gst_certificate'))->not->toBeNull();
    expect($detail->getFirstMedia('aadhar_card'))->not->toBeNull();
});

test('super admin can access verifications page', function () {
    $superAdmin = User::factory()->create(['type' => UserRole::SuperAdmin]);
    $this->actingAs($superAdmin);

    $this->get(route('users.verifications'))->assertOk();
});

test('non super admin cannot access verifications page', function () {
    $employee = User::factory()->create(['type' => UserRole::Employee]);
    $this->actingAs($employee);

    $this->get(route('users.verifications'))->assertStatus(403);
});

test('super admin can approve user verification details', function () {
    $superAdmin = User::factory()->create(['type' => UserRole::SuperAdmin]);
    $user = User::factory()->create();
    $user->getOrCreateDetail()->update(['verification_status' => VerificationStatus::ToBeVerified]);

    $this->actingAs($superAdmin);

    Livewire::test('pages::super-admin.verifications.index')
        ->call('verifyUser', $user->id)
        ->assertHasNoErrors();

    $detail = $user->refresh()->detail;

    expect($detail->verification_status)->toBe(VerificationStatus::Verified);
    expect($detail->verified_at)->not->toBeNull();
    expect($detail->verified_by)->toBe($superAdmin->id);
});

test('super admin can reject user verification details with note', function () {
    $superAdmin = User::factory()->create(['type' => UserRole::SuperAdmin]);
    $user = User::factory()->create();
    $user->getOrCreateDetail()->update(['verification_status' => VerificationStatus::ToBeVerified]);

    $this->actingAs($superAdmin);

    Livewire::test('pages::super-admin.verifications.index')
        ->set('selectedUserId', $user->id)
        ->set('rejectionNote', 'PAN card image is unclear.')
        ->call('rejectUser')
        ->assertHasNoErrors();

    $detail = $user->refresh()->detail;

    expect($detail->verification_status)->toBe(VerificationStatus::Rejected);
    expect($detail->verification_note)->toBe('PAN card image is unclear.');
    expect($detail->verified_by)->toBe($superAdmin->id);
});
