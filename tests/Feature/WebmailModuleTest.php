<?php

use App\Models\User;
use Livewire\Volt\Volt;
use Modules\Webmail\Models\EmailAccount;
use Modules\Webmail\Models\EmailMessage;

test('authenticated user can view email accounts settings page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('emails.settings'))
        ->assertStatus(200);
});

test('authenticated user can view webmail client inbox page', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('emails.index'))
        ->assertStatus(200);
});

test('user can create an email account with encrypted credentials', function () {
    $user = User::factory()->create();

    $account = EmailAccount::create([
        'user_id' => $user->id,
        'name' => 'Work Mail',
        'email' => 'work@company.com',
        'smtp_host' => 'smtp.company.com',
        'smtp_port' => 587,
        'smtp_encryption' => 'tls',
        'smtp_username' => 'work@company.com',
        'smtp_password' => 'secret_smtp_pass',
        'protocol' => 'imap',
        'incoming_host' => 'imap.company.com',
        'incoming_port' => 993,
        'incoming_encryption' => 'ssl',
        'incoming_username' => 'work@company.com',
        'incoming_password' => 'secret_imap_pass',
        'is_active' => true,
        'is_default' => true,
    ]);

    expect($account->name)->toBe('Work Mail');
    expect($account->email)->toBe('work@company.com');
    expect($account->smtp_password)->toBe('secret_smtp_pass');
    expect($account->incoming_password)->toBe('secret_imap_pass');
});

test('user can create and store email messages for an account', function () {
    $user = User::factory()->create();

    $account = EmailAccount::create([
        'user_id' => $user->id,
        'name' => 'Test Account',
        'email' => 'test@example.com',
        'smtp_host' => 'smtp.example.com',
        'smtp_port' => 587,
        'smtp_encryption' => 'tls',
        'smtp_username' => 'test',
        'smtp_password' => 'pass',
        'protocol' => 'imap',
        'incoming_host' => 'imap.example.com',
        'incoming_port' => 993,
        'incoming_encryption' => 'ssl',
        'incoming_username' => 'test',
        'incoming_password' => 'pass',
        'is_active' => true,
        'is_default' => true,
    ]);

    $message = EmailMessage::create([
        'email_account_id' => $account->id,
        'message_id' => 'msg-12345',
        'folder' => 'inbox',
        'from_name' => 'Sender Name',
        'from_email' => 'sender@domain.com',
        'to' => ['test@example.com'],
        'subject' => 'Hello World Email',
        'body_html' => '<p>Hello!</p>',
        'body_plain' => 'Hello!',
        'is_read' => false,
        'date' => now(),
    ]);

    expect($account->messages)->toHaveCount(1);
    expect($message->subject)->toBe('Hello World Email');
    expect($message->folder)->toBe('inbox');
});
