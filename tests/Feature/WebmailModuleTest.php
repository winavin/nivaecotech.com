<?php

use App\Models\User;
use Modules\Webmail\Models\EmailAccount;
use Modules\Webmail\Services\EmailParser;
use Modules\Webmail\Services\EmailService;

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

test('email service operates without database message persistence', function () {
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

    $service = new EmailService;
    $messages = $service->fetchEmails($account, 'inbox');

    expect($messages)->toBeArray();
    expect($account->last_synced_at)->not->toBeNull();
});

test('testSmtpConnection handles tls configuration without setAutoStartTls error', function () {
    $service = new EmailService;

    try {
        $service->testSmtpConnection([
            'smtp_host' => '127.0.0.1',
            'smtp_port' => 2525,
            'smtp_encryption' => 'tls',
            'smtp_username' => 'user',
            'smtp_password' => 'pass',
        ]);
    } catch (Exception $e) {
        expect($e->getMessage())->not->toContain('setAutoStartTls');
        expect($e->getMessage())->toContain('SMTP Connection Failed');
    }
});

test('email parser sanitizes script tags and secures links', function () {
    $rawHtml = '<div><h1>Title</h1><script>alert("hack")</script><a href="https://example.com">Link</a></div>';
    $clean = EmailParser::sanitizeHtml($rawHtml);

    expect($clean)->not->toContain('<script>');
    expect($clean)->toContain('target="_blank"');
    expect($clean)->toContain('rel="noopener noreferrer"');
    expect($clean)->toContain('background-color: transparent');
});

test('email parser splits quoted email trail from primary body', function () {
    $html = '<div>Thanks for the update!</div><div class="gmail_quote">On Mon, Jan 1, 2026 at 10:00 AM John wrote:<br>Hi team, here is the report.</div>';
    $plain = "Thanks for the update!\n\nOn Mon, Jan 1, 2026 at 10:00 AM John wrote:\nHi team, here is the report.";

    $parsed = EmailParser::parseTrail($html, $plain);

    expect($parsed['primary_html'])->toContain('Thanks for the update!');
    expect($parsed['primary_html'])->not->toContain('gmail_quote');
    expect($parsed['trail'])->toBeArray()->toHaveCount(1);
    expect($parsed['trail'][0]['plain'])->toContain('Hi team, here is the report.');
});

test('email parser strips HTML tags from extracted trail headers', function () {
    $html = '<div>Latest reply</div><div class="gmail_quote"><div class="gmail_attr">On Thu, Jul 30, 2026 at 4:08 PM <strong class="gmail_sendername" dir="auto">Suuhas Chinchwaaday</strong> &lt;suuhas@example.com&gt; wrote:<br></div>Previous email content</div>';

    $parsed = EmailParser::parseTrail($html, '');

    expect($parsed['trail'])->toHaveCount(1);
    expect($parsed['trail'][0]['header'])->not->toContain('<strong');
    expect($parsed['trail'][0]['header'])->toContain('Suuhas Chinchwaaday');
});

test('email parser cleans external security warnings and confidentiality disclaimers', function () {
    $rawText = "Sir, please share the bill copy.\n\n".
        "This email came from outside Litens. Do not click links, scan QR codes, or open attachments unless you recognize the sender and trust the content.\n\n".
        "------------------------------------ CONFIDENTIALITY NOTE ------------------------------------\n".
        "This message contains information which may be privileged or confidential.\n".
        '------------------------------------ CONFIDENTIALITY NOTE ------------------------------------';

    $clean = EmailParser::cleanNoise($rawText);

    expect($clean)->toBe('Sir, please share the bill copy.');
});

test('email parser decodes quoted printable artifacts and MIME boundaries', function () {
    $rawMime = "--_000_12345_\n".
        "Content-Type: text/plain; charset=\"Windows-1252\"\n".
        "Content-Transfer-Encoding: quoted-printable\n\n".
        "Please update project capacity for 160KW wit=\n".
        "h Sagar.\n".
        '--_000_12345_--';

    $parsed = EmailParser::parseRawMime($rawMime);

    expect($parsed['plain'])->toContain('160KW with Sagar.');
    expect($parsed['plain'])->not->toContain('--_000_12345_');
    expect($parsed['plain'])->not->toContain('Content-Type');
});

test('email parser ensures valid utf8 encoding for malformed strings and arrays', function () {
    $invalidUtf8String = "\xC3\x28"; // Invalid UTF-8 sequence
    $clean = EmailParser::ensureUtf8(['subject' => $invalidUtf8String, 'nested' => ['body' => $invalidUtf8String]]);

    expect(json_encode($clean))->not->toBeFalse();
});
