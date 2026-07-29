<?php

namespace Modules\Webmail\Services;

use Exception;
use Illuminate\Support\Facades\Storage;
use Modules\Webmail\Models\EmailAccount;
use Modules\Webmail\Models\EmailAttachment;
use Modules\Webmail\Models\EmailMessage;
use Symfony\Component\Mailer\Mailer;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Symfony\Component\Mime\Address;
use Symfony\Component\Mime\Email;

class EmailService
{
    /**
     * Test SMTP Connection credentials live.
     */
    public function testSmtpConnection(array|EmailAccount $config): bool
    {
        $host = is_array($config) ? $config['smtp_host'] : $config->smtp_host;
        $port = is_array($config) ? (int) $config['smtp_port'] : (int) $config->smtp_port;
        $encryption = is_array($config) ? $config['smtp_encryption'] : $config->smtp_encryption;
        $username = is_array($config) ? $config['smtp_username'] : $config->smtp_username;
        $password = is_array($config) ? $config['smtp_password'] : $config->smtp_password;

        $useTls = strtolower($encryption) === 'ssl' || strtolower($encryption) === 'tls';
        $transport = new EsmtpTransport($host, $port, $useTls);
        if (strtolower($encryption) === 'tls') {
            $transport->setAutoStartTls(true);
        }

        $transport->setUsername($username);
        $transport->setPassword($password);

        try {
            $transport->start();
            $transport->stop();
            return true;
        } catch (Exception $e) {
            throw new Exception("SMTP Connection Failed: " . $e->getMessage());
        }
    }

    /**
     * Test IMAP or POP3 Incoming Connection credentials live.
     */
    public function testIncomingConnection(array|EmailAccount $config): bool
    {
        $protocol = is_array($config) ? strtolower($config['protocol'] ?? 'imap') : strtolower($config->protocol);
        $host = is_array($config) ? $config['incoming_host'] : $config->incoming_host;
        $port = is_array($config) ? (int) $config['incoming_port'] : (int) $config->incoming_port;
        $encryption = is_array($config) ? strtolower($config['incoming_encryption'] ?? 'ssl') : strtolower($config->incoming_encryption);
        $username = is_array($config) ? $config['incoming_username'] : $config->incoming_username;
        $password = is_array($config) ? $config['incoming_password'] : $config->incoming_password;

        // Try PHP imap_open if extension exists
        if (function_exists('imap_open')) {
            $flags = '/' . $protocol;
            if ($encryption === 'ssl') {
                $flags .= '/ssl';
            } elseif ($encryption === 'tls') {
                $flags .= '/tls';
            } else {
                $flags .= '/notls/novalidate-cert';
            }

            $mailbox = '{' . $host . ':' . $port . $flags . '}INBOX';
            $connection = @imap_open($mailbox, $username, $password, OP_HALFOPEN, 1);
            if ($connection) {
                imap_close($connection);
                return true;
            }
        }

        // Native Socket Fallback (Non-native socket-level IMAP/POP3 verification)
        $sslPrefix = ($encryption === 'ssl' || $encryption === 'tls') ? 'ssl://' : '';
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $fp = @stream_socket_client($sslPrefix . $host . ':' . $port, $errno, $errstr, 10, STREAM_CLIENT_CONNECT, $context);
        if (!$fp) {
            throw new Exception("Unable to connect to {$protocol} server at {$host}:{$port} ({$errstr})");
        }

        $greeting = fgets($fp, 512);
        if ($protocol === 'pop3') {
            if (str_starts_with($greeting, '+OK')) {
                fputs($fp, "USER {$username}\r\n");
                $userResp = fgets($fp, 512);
                fputs($fp, "PASS {$password}\r\n");
                $passResp = fgets($fp, 512);
                fputs($fp, "QUIT\r\n");
                fclose($fp);

                if (str_starts_with($passResp, '+OK')) {
                    return true;
                }
                throw new Exception("POP3 authentication failed: " . trim($passResp));
            }
        } else {
            // IMAP
            if (str_starts_with($greeting, '* OK')) {
                fputs($fp, "A001 LOGIN \"{$username}\" \"{$password}\"\r\n");
                $loginResp = '';
                while (!feof($fp)) {
                    $line = fgets($fp, 512);
                    $loginResp .= $line;
                    if (str_contains($line, 'A001 OK') || str_contains($line, 'A001 NO') || str_contains($line, 'A001 BAD')) {
                        break;
                    }
                }
                fputs($fp, "A002 LOGOUT\r\n");
                fclose($fp);

                if (str_contains($loginResp, 'A001 OK')) {
                    return true;
                }
                throw new Exception("IMAP authentication failed: " . trim($loginResp));
            }
        }

        fclose($fp);
        throw new Exception("Server response invalid: " . trim($greeting));
    }

    /**
     * Send email using SMTP account settings.
     */
    public function sendEmail(EmailAccount $account, array $data, array $attachments = []): EmailMessage
    {
        $useTls = strtolower($account->smtp_encryption) === 'ssl' || strtolower($account->smtp_encryption) === 'tls';
        $transport = new EsmtpTransport($account->smtp_host, (int) $account->smtp_port, $useTls);
        if (strtolower($account->smtp_encryption) === 'tls') {
            $transport->setAutoStartTls(true);
        }
        $transport->setUsername($account->smtp_username);
        $transport->setPassword($account->smtp_password);

        $mailer = new Mailer($transport);
        $email = (new Email())
            ->from(new Address($account->email, $account->name))
            ->subject($data['subject'] ?? '(No Subject)');

        // Recipients
        $to = is_array($data['to']) ? array_filter($data['to']) : array_filter(array_map('trim', explode(',', $data['to'])));
        foreach ($to as $toEmail) {
            $email->addTo($toEmail);
        }

        if (!empty($data['cc'])) {
            $cc = is_array($data['cc']) ? array_filter($data['cc']) : array_filter(array_map('trim', explode(',', $data['cc'])));
            foreach ($cc as $ccEmail) {
                $email->addCc($ccEmail);
            }
        }

        if (!empty($data['bcc'])) {
            $bcc = is_array($data['bcc']) ? array_filter($data['bcc']) : array_filter(array_map('trim', explode(',', $data['bcc'])));
            foreach ($bcc as $bccEmail) {
                $email->addBcc($bccEmail);
            }
        }

        $email->html($data['body_html'] ?? nl2br(e($data['body_plain'] ?? '')));
        if (!empty($data['body_plain'])) {
            $email->text($data['body_plain']);
        }

        // Attachments
        $attachmentRecords = [];
        foreach ($attachments as $uploadedFile) {
            if (is_object($uploadedFile) && method_exists($uploadedFile, 'getRealPath')) {
                $path = $uploadedFile->store('email_attachments', 'public');
                $filename = $uploadedFile->getClientOriginalName();
                $mimeType = $uploadedFile->getMimeType();
                $fileSize = $uploadedFile->getSize();

                $email->attachFromPath(Storage::disk('public')->path($path), $filename, $mimeType);
                $attachmentRecords[] = [
                    'filename' => $filename,
                    'mime_type' => $mimeType,
                    'file_size' => $fileSize,
                    'file_path' => $path,
                ];
            }
        }

        $mailer->send($email);

        // Save in Sent folder
        $message = EmailMessage::create([
            'email_account_id' => $account->id,
            'folder' => 'sent',
            'from_name' => $account->name,
            'from_email' => $account->email,
            'to' => $to,
            'cc' => $data['cc'] ?? [],
            'bcc' => $data['bcc'] ?? [],
            'subject' => $data['subject'] ?? '(No Subject)',
            'body_html' => $data['body_html'] ?? nl2br(e($data['body_plain'] ?? '')),
            'body_plain' => $data['body_plain'] ?? strip_tags($data['body_html'] ?? ''),
            'has_attachments' => count($attachmentRecords) > 0,
            'is_read' => true,
            'date' => now(),
        ]);

        foreach ($attachmentRecords as $rec) {
            $message->attachments()->create($rec);
        }

        return $message;
    }

    /**
     * Sync/Fetch latest emails from IMAP/POP3 server.
     */
    public function fetchEmails(EmailAccount $account): int
    {
        $fetchedCount = 0;

        // Try PHP imap_open if available
        if (function_exists('imap_open')) {
            $flags = '/' . strtolower($account->protocol);
            $encryption = strtolower($account->incoming_encryption);
            if ($encryption === 'ssl') {
                $flags .= '/ssl';
            } elseif ($encryption === 'tls') {
                $flags .= '/tls';
            } else {
                $flags .= '/notls/novalidate-cert';
            }

            $mailbox = '{' . $account->incoming_host . ':' . $account->incoming_port . $flags . '}INBOX';
            $inbox = @imap_open($mailbox, $account->incoming_username, $account->incoming_password);

            if ($inbox) {
                $emails = imap_search($inbox, 'UNSEEN');
                if ($emails) {
                    rsort($emails);
                    foreach (array_slice($emails, 0, 20) as $emailNumber) {
                        $overview = imap_fetch_overview($inbox, $emailNumber, 0);
                        $header = $overview[0] ?? null;
                        if (!$header) continue;

                        $uid = imap_uid($inbox, $emailNumber);
                        $messageId = $header->message_id ?? (string) $uid;

                        // Check if already fetched
                        if (EmailMessage::where('email_account_id', $account->id)->where('message_id', $messageId)->exists()) {
                            continue;
                        }

                        $structure = imap_fetchstructure($inbox, $emailNumber);
                        $body = imap_fetchbody($inbox, $emailNumber, 1);

                        EmailMessage::create([
                            'email_account_id' => $account->id,
                            'message_id' => $messageId,
                            'uid' => (string) $uid,
                            'folder' => 'inbox',
                            'from_name' => $header->from ?? '',
                            'from_email' => $header->from ?? $account->email,
                            'to' => [$account->email],
                            'subject' => $header->subject ?? '(No Subject)',
                            'body_html' => nl2br(e($body)),
                            'body_plain' => $body,
                            'has_attachments' => isset($structure->parts) && count($structure->parts) > 1,
                            'is_read' => false,
                            'date' => isset($header->date) ? date('Y-m-d H:i:s', strtotime($header->date)) : now(),
                        ]);

                        $fetchedCount++;
                    }
                }
                imap_close($inbox);
            }
        }

        $account->update(['last_synced_at' => now()]);
        return $fetchedCount;
    }
}
