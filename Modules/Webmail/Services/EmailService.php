<?php

namespace Modules\Webmail\Services;

use Exception;
use Illuminate\Support\Facades\Storage;
use Modules\Webmail\Models\EmailAccount;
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

        $isSsl = strtolower($encryption) === 'ssl';
        $transport = new EsmtpTransport($host, $port, $isSsl);
        if (strtolower($encryption) === 'tls' || strtolower($encryption) === 'starttls') {
            $transport->setAutoTls(true);
            $transport->setRequireTls(true);
        } elseif (strtolower($encryption) === 'none' || empty($encryption)) {
            $transport->setAutoTls(false);
        }

        $transport->setUsername($username);
        $transport->setPassword($password);

        try {
            $transport->start();
            $transport->stop();

            return true;
        } catch (Exception $e) {
            throw new Exception('SMTP Connection Failed: '.$e->getMessage());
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
            $flags = '/'.$protocol;
            if ($encryption === 'ssl') {
                $flags .= '/ssl';
            } elseif ($encryption === 'tls') {
                $flags .= '/tls';
            } else {
                $flags .= '/notls/novalidate-cert';
            }

            $mailbox = '{'.$host.':'.$port.$flags.'}INBOX';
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

        $fp = @stream_socket_client($sslPrefix.$host.':'.$port, $errno, $errstr, 10, STREAM_CLIENT_CONNECT, $context);
        if (! $fp) {
            throw new Exception("Unable to connect to {$protocol} server at {$host}:{$port} ({$errstr})");
        }

        $greeting = fgets($fp, 512);
        if ($protocol === 'pop3') {
            if (str_starts_with($greeting, '+OK')) {
                fwrite($fp, "USER {$username}\r\n");
                $userResp = fgets($fp, 512);
                fwrite($fp, "PASS {$password}\r\n");
                $passResp = fgets($fp, 512);
                fwrite($fp, "QUIT\r\n");
                fclose($fp);

                if (str_starts_with($passResp, '+OK')) {
                    return true;
                }
                throw new Exception('POP3 authentication failed: '.trim($passResp));
            }
        } else {
            // IMAP
            if (str_starts_with($greeting, '* OK')) {
                fwrite($fp, "A001 LOGIN \"{$username}\" \"{$password}\"\r\n");
                $loginResp = '';
                while (! feof($fp)) {
                    $line = fgets($fp, 512);
                    $loginResp .= $line;
                    if (str_contains($line, 'A001 OK') || str_contains($line, 'A001 NO') || str_contains($line, 'A001 BAD')) {
                        break;
                    }
                }
                fwrite($fp, "A002 LOGOUT\r\n");
                fclose($fp);

                if (str_contains($loginResp, 'A001 OK')) {
                    return true;
                }
                throw new Exception('IMAP authentication failed: '.trim($loginResp));
            }
        }

        fclose($fp);
        throw new Exception('Server response invalid: '.trim($greeting));
    }

    /**
     * Send email directly via SMTP without database persistence.
     */
    public function sendEmail(EmailAccount $account, array $data, array $attachments = []): bool
    {
        $encryption = strtolower($account->smtp_encryption ?? '');
        $isSsl = $encryption === 'ssl';
        $transport = new EsmtpTransport($account->smtp_host, (int) $account->smtp_port, $isSsl);
        if ($encryption === 'tls' || $encryption === 'starttls') {
            $transport->setAutoTls(true);
            $transport->setRequireTls(true);
        } elseif ($encryption === 'none' || empty($encryption)) {
            $transport->setAutoTls(false);
        }
        $transport->setUsername($account->smtp_username);
        $transport->setPassword($account->smtp_password);

        $mailer = new Mailer($transport);
        $email = (new Email)
            ->from(new Address($account->email, $account->name))
            ->subject($data['subject'] ?? '(No Subject)');

        // Recipients
        $to = is_array($data['to']) ? array_filter($data['to']) : array_filter(array_map('trim', explode(',', $data['to'])));
        foreach ($to as $toEmail) {
            $email->addTo($toEmail);
        }

        if (! empty($data['cc'])) {
            $cc = is_array($data['cc']) ? array_filter($data['cc']) : array_filter(array_map('trim', explode(',', $data['cc'])));
            foreach ($cc as $ccEmail) {
                $email->addCc($ccEmail);
            }
        }

        if (! empty($data['bcc'])) {
            $bcc = is_array($data['bcc']) ? array_filter($data['bcc']) : array_filter(array_map('trim', explode(',', $data['bcc'])));
            foreach ($bcc as $bccEmail) {
                $email->addBcc($bccEmail);
            }
        }

        $email->html($data['body_html'] ?? nl2br(e($data['body_plain'] ?? '')));
        if (! empty($data['body_plain'])) {
            $email->text($data['body_plain']);
        }

        // Attachments
        foreach ($attachments as $uploadedFile) {
            if (is_object($uploadedFile) && method_exists($uploadedFile, 'getRealPath')) {
                $path = $uploadedFile->store('temp_email_attachments', 'public');
                $filename = $uploadedFile->getClientOriginalName();
                $mimeType = $uploadedFile->getMimeType();

                $email->attachFromPath(Storage::disk('public')->path($path), $filename, $mimeType);
            }
        }

        $mailer->send($email);

        $this->appendSentEmailToImap($account, $email);

        return true;
    }

    /**
     * Get list of possible server folder names for a given logical folder type.
     */
    private function getFolderCandidates(string $folder): array
    {
        return match (strtolower($folder)) {
            'sent' => ['INBOX.Sent', 'Sent', 'Sent Items', '[Gmail]/Sent Mail', 'Sent Messages', 'INBOX/Sent'],
            'trash' => ['INBOX.Trash', 'Trash', 'Deleted Items', '[Gmail]/Trash', 'Deleted Messages', 'INBOX/Trash'],
            'drafts' => ['INBOX.Drafts', 'Drafts', '[Gmail]/Drafts', 'INBOX/Drafts'],
            'spam', 'junk' => ['INBOX.Junk', 'INBOX.Spam', 'Junk', 'Spam', '[Gmail]/Spam', 'Junk E-mail', 'INBOX/Spam'],
            default => ['INBOX'],
        };
    }

    /**
     * Fetch list of emails directly from IMAP server without saving to database.
     */
    public function fetchEmails(EmailAccount $account, string $folder = 'inbox', int $limit = 20): array
    {
        $messages = [];

        if (function_exists('imap_open')) {
            $candidates = $this->getFolderCandidates($folder);
            $flags = '/'.strtolower($account->protocol);
            $encryption = strtolower($account->incoming_encryption);
            if ($encryption === 'ssl') {
                $flags .= '/ssl';
            } elseif ($encryption === 'tls') {
                $flags .= '/tls';
            } else {
                $flags .= '/notls/novalidate-cert';
            }

            foreach ($candidates as $mailboxFolder) {
                $mailbox = '{'.$account->incoming_host.':'.$account->incoming_port.$flags.'}'.$mailboxFolder;
                $inbox = @imap_open($mailbox, $account->incoming_username, $account->incoming_password);

                if ($inbox) {
                    $emails = imap_search($inbox, 'ALL');
                    if ($emails) {
                        rsort($emails);
                        foreach (array_slice($emails, 0, $limit) as $emailNumber) {
                            $overview = imap_fetch_overview($inbox, $emailNumber, 0);
                            $header = $overview[0] ?? null;
                            if (! $header) {
                                continue;
                            }

                            $uid = imap_uid($inbox, $emailNumber);
                            $messageId = $header->message_id ?? (string) $uid;
                            $structure = imap_fetchstructure($inbox, $emailNumber);
                            $toRaw = $header->to ?? '';
                            $toDecoded = $this->decodeMimeHeader($toRaw);
                            $toEmail = $toDecoded;
                            $toName = $toDecoded;
                            if (preg_match('/<([^>]+)>/', $toDecoded, $tem)) {
                                $toEmail = trim($tem[1]);
                                $toName = trim(str_replace('<'.$toEmail.'>', '', $toDecoded), ' "');
                            }

                            $messages[] = [
                                'id' => (string) $uid,
                                'uid' => (string) $uid,
                                'message_id' => $messageId,
                                'folder' => strtolower($folder),
                                'from_name' => $header->from ?? '',
                                'from_email' => $header->from ?? $account->email,
                                'to' => [$toEmail ?: $account->email],
                                'to_name' => $toName ?: $toEmail,
                                'to_email' => $toEmail,
                                'to_display' => $toName ?: ($toEmail ?: $toRaw),
                                'subject' => $header->subject ?? '(No Subject)',
                                'has_attachments' => isset($structure->parts) && count($structure->parts) > 1,
                                'is_read' => (bool) ($header->seen ?? false),
                                'is_starred' => (bool) ($header->flagged ?? false),
                                'date' => isset($header->date) ? date('Y-m-d H:i:s', strtotime($header->date)) : now()->toDateTimeString(),
                            ];
                        }
                    }
                    imap_close($inbox);

                    $account->update(['last_synced_at' => now()]);

                    return EmailParser::ensureUtf8($messages);
                }
            }
        }

        // Native socket fallback when imap_open is missing or failed
        $messages = $this->fetchEmailsViaSocket($account, $folder, $limit);

        $account->update(['last_synced_at' => now()]);

        return EmailParser::ensureUtf8($messages);
    }

    /**
     * Fetch single email content on demand directly from IMAP server without saving to DB.
     */
    public function fetchSingleEmail(EmailAccount $account, string $uid, string $folder = 'inbox'): ?array
    {
        if (function_exists('imap_open')) {
            $candidates = $this->getFolderCandidates($folder);
            $flags = '/'.strtolower($account->protocol);
            $encryption = strtolower($account->incoming_encryption);
            if ($encryption === 'ssl') {
                $flags .= '/ssl';
            } elseif ($encryption === 'tls') {
                $flags .= '/tls';
            } else {
                $flags .= '/notls/novalidate-cert';
            }

            foreach ($candidates as $mailboxFolder) {
                $mailbox = '{'.$account->incoming_host.':'.$account->incoming_port.$flags.'}'.$mailboxFolder;
                $inbox = @imap_open($mailbox, $account->incoming_username, $account->incoming_password);

                if ($inbox) {
                    $emailNumber = imap_msgno($inbox, (int) $uid);
                    if ($emailNumber) {
                        $overview = imap_fetch_overview($inbox, $emailNumber, 0);
                        $header = $overview[0] ?? null;
                        $structure = imap_fetchstructure($inbox, $emailNumber);

                        $content = $this->extractImapContent($inbox, $emailNumber);
                        $parsed = EmailParser::parseTrail($content['html'], $content['plain']);

                        imap_close($inbox);

                        return EmailParser::ensureUtf8([
                            'id' => (string) $uid,
                            'uid' => (string) $uid,
                            'message_id' => $header->message_id ?? (string) $uid,
                            'folder' => strtolower($folder),
                            'from_name' => $header->from ?? '',
                            'from_email' => $header->from ?? $account->email,
                            'to' => [$account->email],
                            'cc' => [],
                            'bcc' => [],
                            'subject' => $header->subject ?? '(No Subject)',
                            'body_html' => $parsed['primary_html'],
                            'body_plain' => $parsed['primary_plain'],
                            'trail' => $parsed['trail'],
                            'has_attachments' => isset($structure->parts) && count($structure->parts) > 1,
                            'is_read' => true,
                            'is_starred' => (bool) ($header->flagged ?? false),
                            'date' => isset($header->date) ? date('Y-m-d H:i:s', strtotime($header->date)) : now()->toDateTimeString(),
                            'attachments' => [],
                        ]);
                    }
                    imap_close($inbox);
                }
            }
        }

        // Native socket fallback
        return EmailParser::ensureUtf8($this->fetchSingleEmailViaSocket($account, $uid, $folder));
    }

    /**
     * Fallback IMAP fetch via raw sockets when ext-imap is not enabled in PHP environment.
     */
    private function fetchEmailsViaSocket(EmailAccount $account, string $folder = 'inbox', int $limit = 20): array
    {
        $host = $account->incoming_host;
        $port = (int) $account->incoming_port;
        $encryption = strtolower($account->incoming_encryption ?? '');
        $username = $account->incoming_username;
        $password = $account->incoming_password;

        $sslPrefix = ($encryption === 'ssl' || $encryption === 'tls') ? 'ssl://' : '';
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $fp = @stream_socket_client($sslPrefix.$host.':'.$port, $errno, $errstr, 12, STREAM_CLIENT_CONNECT, $context);
        if (! $fp) {
            return [];
        }

        stream_set_timeout($fp, 10);

        $greeting = fgets($fp, 1024);
        if (! $greeting || ! str_starts_with($greeting, '* OK')) {
            fclose($fp);

            return [];
        }

        $userStr = str_replace(['\\', '"'], ['\\\\', '\"'], $username);
        $passStr = str_replace(['\\', '"'], ['\\\\', '\"'], $password);

        fwrite($fp, "A001 LOGIN \"{$userStr}\" \"{$passStr}\"\r\n");
        $loginOk = false;
        while (! feof($fp)) {
            $line = fgets($fp, 2048);
            if ($line === false) {
                break;
            }
            if (str_starts_with($line, 'A001 OK')) {
                $loginOk = true;
                break;
            } elseif (str_starts_with($line, 'A001 NO') || str_starts_with($line, 'A001 BAD')) {
                break;
            }
        }

        if (! $loginOk) {
            fclose($fp);

            return [];
        }

        $candidates = $this->getFolderCandidates($folder);
        $selectOk = false;
        $exists = 0;
        $tagCount = 2;

        foreach ($candidates as $candidate) {
            $tag = 'A'.sprintf('%03d', $tagCount++);
            fwrite($fp, "{$tag} SELECT \"{$candidate}\"\r\n");
            $currOk = false;
            $currExists = 0;

            while (! feof($fp)) {
                $line = fgets($fp, 2048);
                if ($line === false) {
                    break;
                }
                if (preg_match('/^\*\s+(\d+)\s+EXISTS/i', $line, $m)) {
                    $currExists = (int) $m[1];
                }
                if (str_starts_with($line, "{$tag} OK")) {
                    $currOk = true;
                    break;
                } elseif (str_starts_with($line, "{$tag} NO") || str_starts_with($line, "{$tag} BAD")) {
                    break;
                }
            }

            if ($currOk) {
                $selectOk = true;
                $exists = $currExists;
                break;
            }
        }

        if (! $selectOk || $exists === 0) {
            fwrite($fp, "A999 LOGOUT\r\n");
            fclose($fp);

            return [];
        }

        $startSeq = max(1, $exists - $limit + 1);
        $endSeq = $exists;

        fwrite($fp, "A500 FETCH {$startSeq}:{$endSeq} (UID FLAGS INTERNALDATE BODY.PEEK[HEADER.FIELDS (FROM TO SUBJECT DATE MESSAGE-ID)])\r\n");

        $rawResponse = '';
        while (! feof($fp)) {
            $line = fgets($fp, 4096);
            if ($line === false) {
                break;
            }
            $rawResponse .= $line;
            if (str_starts_with($line, 'A500 OK') || str_starts_with($line, 'A500 NO') || str_starts_with($line, 'A500 BAD')) {
                break;
            }
        }

        fwrite($fp, "A999 LOGOUT\r\n");
        fclose($fp);

        return $this->parseSocketFetchMessages($rawResponse, $account, $folder);
    }

    private function parseSocketFetchMessages(string $rawResponse, EmailAccount $account, string $folder): array
    {
        $messages = [];
        $blocks = preg_split('/(?=^\*\s+\d+\s+FETCH)/m', $rawResponse);

        foreach ($blocks as $block) {
            if (! preg_match('/^\*\s+\d+\s+FETCH/i', trim($block))) {
                continue;
            }

            preg_match('/UID\s+(\d+)/i', $block, $uidMatch);
            $uid = $uidMatch[1] ?? (string) rand(1000, 9999);

            preg_match('/FLAGS\s*\(([^)]*)\)/i', $block, $flagsMatch);
            $flagsStr = $flagsMatch[1] ?? '';
            $isRead = str_contains(strtolower($flagsStr), '\seen');
            $isStarred = str_contains(strtolower($flagsStr), '\flagged');

            preg_match('/INTERNALDATE\s+"([^"]+)"/i', $block, $dateMatch);
            $rawDate = $dateMatch[1] ?? null;

            preg_match('/^From:\s*(.+)$/mi', $block, $fromMatch);
            preg_match('/^To:\s*(.+)$/mi', $block, $toMatch);
            preg_match('/^Subject:\s*(.+)$/mi', $block, $subjectMatch);
            preg_match('/^Message-ID:\s*(.+)$/mi', $block, $msgIdMatch);
            preg_match('/^Date:\s*(.+)$/mi', $block, $headerDateMatch);

            $fromRaw = trim($fromMatch[1] ?? '');
            $fromDecoded = $this->decodeMimeHeader($fromRaw);
            $fromEmail = $account->email;
            $fromName = $fromDecoded;

            if (preg_match('/<([^>]+)>/', $fromDecoded, $em)) {
                $fromEmail = trim($em[1]);
                $fromName = trim(str_replace('<'.$fromEmail.'>', '', $fromDecoded), ' "');
            } elseif (filter_var($fromDecoded, FILTER_VALIDATE_EMAIL)) {
                $fromEmail = $fromDecoded;
                $fromName = explode('@', $fromDecoded)[0];
            }

            if (empty($fromName)) {
                $fromName = $fromEmail;
            }

            $toRaw = trim($toMatch[1] ?? '');
            $toDecoded = $this->decodeMimeHeader($toRaw);
            $toEmail = '';
            $toName = $toDecoded;

            if (preg_match('/<([^>]+)>/', $toDecoded, $tem)) {
                $toEmail = trim($tem[1]);
                $toName = trim(str_replace('<'.$toEmail.'>', '', $toDecoded), ' "');
            } elseif (filter_var($toDecoded, FILTER_VALIDATE_EMAIL)) {
                $toEmail = $toDecoded;
                $toName = explode('@', $toDecoded)[0];
            }

            if (empty($toName)) {
                $toName = $toEmail ?: $toRaw;
            }

            $subjectRaw = trim($subjectMatch[1] ?? '(No Subject)');
            $subject = $this->decodeMimeHeader($subjectRaw);

            $dateStr = $headerDateMatch[1] ?? $rawDate;
            $formattedDate = $dateStr ? date('Y-m-d H:i:s', strtotime($dateStr)) : now()->toDateTimeString();

            $messages[] = [
                'id' => (string) $uid,
                'uid' => (string) $uid,
                'message_id' => trim($msgIdMatch[1] ?? (string) $uid),
                'folder' => strtolower($folder),
                'from_name' => $fromName,
                'from_email' => $fromEmail,
                'to' => [trim($toMatch[1] ?? $account->email)],
                'to_name' => $toName,
                'to_email' => $toEmail,
                'to_display' => $toName ?: ($toEmail ?: $toRaw),
                'subject' => $subject,
                'has_attachments' => str_contains(strtolower($block), 'multipart/mixed') || str_contains(strtolower($block), 'attachment'),
                'is_read' => $isRead,
                'is_starred' => $isStarred,
                'date' => $formattedDate,
            ];
        }

        return array_reverse($messages);
    }

    private function fetchSingleEmailViaSocket(EmailAccount $account, string $uid, string $folder): ?array
    {
        $host = $account->incoming_host;
        $port = (int) $account->incoming_port;
        $encryption = strtolower($account->incoming_encryption ?? '');
        $username = $account->incoming_username;
        $password = $account->incoming_password;

        $sslPrefix = ($encryption === 'ssl' || $encryption === 'tls') ? 'ssl://' : '';
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $fp = @stream_socket_client($sslPrefix.$host.':'.$port, $errno, $errstr, 12, STREAM_CLIENT_CONNECT, $context);
        if (! $fp) {
            return null;
        }

        stream_set_timeout($fp, 10);

        $greeting = fgets($fp, 1024);
        if (! $greeting || ! str_starts_with($greeting, '* OK')) {
            fclose($fp);

            return null;
        }

        $userStr = str_replace(['\\', '"'], ['\\\\', '\"'], $username);
        $passStr = str_replace(['\\', '"'], ['\\\\', '\"'], $password);

        fwrite($fp, "A001 LOGIN \"{$userStr}\" \"{$passStr}\"\r\n");
        $loginOk = false;
        while (! feof($fp)) {
            $line = fgets($fp, 2048);
            if ($line === false) {
                break;
            }
            if (str_starts_with($line, 'A001 OK')) {
                $loginOk = true;
                break;
            } elseif (str_starts_with($line, 'A001 NO') || str_starts_with($line, 'A001 BAD')) {
                break;
            }
        }

        if (! $loginOk) {
            fclose($fp);

            return null;
        }

        $candidates = $this->getFolderCandidates($folder);
        $selectOk = false;
        $tagCount = 2;

        foreach ($candidates as $candidate) {
            $tag = 'A'.sprintf('%03d', $tagCount++);
            fwrite($fp, "{$tag} SELECT \"{$candidate}\"\r\n");
            $currOk = false;

            while (! feof($fp)) {
                $line = fgets($fp, 2048);
                if ($line === false) {
                    break;
                }
                if (str_starts_with($line, "{$tag} OK")) {
                    $currOk = true;
                    break;
                } elseif (str_starts_with($line, "{$tag} NO") || str_starts_with($line, "{$tag} BAD")) {
                    break;
                }
            }

            if ($currOk) {
                $selectOk = true;
                break;
            }
        }

        if (! $selectOk) {
            fwrite($fp, "A999 LOGOUT\r\n");
            fclose($fp);

            return null;
        }

        fwrite($fp, "A500 UID FETCH {$uid} (UID FLAGS INTERNALDATE BODY.PEEK[])\r\n");

        $rawBody = '';
        while (! feof($fp)) {
            $line = fgets($fp, 4096);
            if ($line === false) {
                break;
            }
            $rawBody .= $line;
            if (str_starts_with($line, 'A500 OK') || str_starts_with($line, 'A500 NO') || str_starts_with($line, 'A500 BAD')) {
                break;
            }
        }

        fwrite($fp, "A999 LOGOUT\r\n");
        fclose($fp);

        return $this->parseSingleSocketEmail($rawBody, $account, $uid, $folder);
    }

    private function parseSingleSocketEmail(string $rawBody, EmailAccount $account, string $uid, string $folder): ?array
    {
        if (empty($rawBody)) {
            return null;
        }

        preg_match('/^From:\s*(.+)$/mi', $rawBody, $fromMatch);
        preg_match('/^Subject:\s*(.+)$/mi', $rawBody, $subjectMatch);
        preg_match('/^Date:\s*(.+)$/mi', $rawBody, $dateMatch);
        preg_match('/^Message-ID:\s*(.+)$/mi', $rawBody, $msgIdMatch);

        $fromRaw = trim($fromMatch[1] ?? '');
        $fromDecoded = $this->decodeMimeHeader($fromRaw);
        $fromEmail = $account->email;
        $fromName = $fromDecoded;

        if (preg_match('/<([^>]+)>/', $fromDecoded, $em)) {
            $fromEmail = trim($em[1]);
            $fromName = trim(str_replace('<'.$fromEmail.'>', '', $fromDecoded), ' "');
        } elseif (filter_var($fromDecoded, FILTER_VALIDATE_EMAIL)) {
            $fromEmail = $fromDecoded;
            $fromName = explode('@', $fromDecoded)[0];
        }

        if (empty($fromName)) {
            $fromName = $fromEmail;
        }

        $subjectRaw = trim($subjectMatch[1] ?? '(No Subject)');
        $subject = $this->decodeMimeHeader($subjectRaw);
        $formattedDate = isset($dateMatch[1]) ? date('Y-m-d H:i:s', strtotime($dateMatch[1])) : now()->toDateTimeString();

        $parsedMime = EmailParser::parseRawMime($rawBody);
        $parsedTrail = EmailParser::parseTrail($parsedMime['html'], $parsedMime['plain']);

        return [
            'id' => (string) $uid,
            'uid' => (string) $uid,
            'message_id' => trim($msgIdMatch[1] ?? (string) $uid),
            'folder' => strtolower($folder),
            'from_name' => $fromName,
            'from_email' => $fromEmail,
            'to' => [$account->email],
            'cc' => [],
            'bcc' => [],
            'subject' => $subject,
            'body_html' => $parsedTrail['primary_html'],
            'body_plain' => $parsedTrail['primary_plain'],
            'trail' => $parsedTrail['trail'],
            'has_attachments' => str_contains(strtolower($rawBody), 'multipart/mixed') || ! empty($parsedMime['attachments']),
            'is_read' => true,
            'is_starred' => false,
            'date' => $formattedDate,
            'attachments' => $parsedMime['attachments'] ?? [],
        ];
    }

    private function extractImapContent($inbox, int $emailNumber): array
    {
        $structure = imap_fetchstructure($inbox, $emailNumber);
        $html = '';
        $plain = '';

        if (empty($structure->parts)) {
            $body = imap_fetchbody($inbox, $emailNumber, '1') ?: imap_body($inbox, $emailNumber);
            $encoding = $structure->encoding ?? 0;
            $body = $this->decodeImapPart($body ?: '', $encoding);

            if (strtoupper($structure->subtype ?? '') === 'HTML') {
                $html = $body;
            } else {
                $plain = $body;
            }
        } else {
            $this->parseImapParts($inbox, $emailNumber, $structure->parts, '', $html, $plain);
        }

        if (empty($html) && ! empty($plain)) {
            $html = nl2br(e($plain));
        }

        return [
            'html' => EmailParser::sanitizeHtml($html),
            'plain' => trim($plain),
        ];
    }

    private function parseImapParts($inbox, int $emailNumber, array $parts, string $prefix, string &$html, string &$plain): void
    {
        foreach ($parts as $index => $part) {
            $partNum = $prefix ? $prefix.'.'.($index + 1) : (string) ($index + 1);

            if (! empty($part->parts)) {
                $this->parseImapParts($inbox, $emailNumber, $part->parts, $partNum, $html, $plain);
            } else {
                $subtype = strtoupper($part->subtype ?? '');
                if ($subtype === 'HTML' && empty($html)) {
                    $body = imap_fetchbody($inbox, $emailNumber, $partNum);
                    $html = $this->decodeImapPart($body ?: '', $part->encoding ?? 0);
                } elseif ($subtype === 'PLAIN' && empty($plain)) {
                    $body = imap_fetchbody($inbox, $emailNumber, $partNum);
                    $plain = $this->decodeImapPart($body ?: '', $part->encoding ?? 0);
                }
            }
        }
    }

    private function decodeImapPart(string $body, int $encoding): string
    {
        if ($encoding === 3) {
            return base64_decode($body);
        } elseif ($encoding === 4) {
            return quoted_printable_decode($body);
        }

        return $body;
    }

    private function appendSentEmailToImap(EmailAccount $account, Email $email): void
    {
        try {
            $rawMime = $email->toString();
            $candidates = $this->getFolderCandidates('sent');

            $host = $account->incoming_host;
            $port = (int) $account->incoming_port;
            $encryption = strtolower($account->incoming_encryption ?? '');
            $username = $account->incoming_username;
            $password = $account->incoming_password;

            $sslPrefix = ($encryption === 'ssl' || $encryption === 'tls') ? 'ssl://' : '';
            $context = stream_context_create([
                'ssl' => ['verify_peer' => false, 'verify_peer_name' => false],
            ]);

            $fp = @stream_socket_client($sslPrefix.$host.':'.$port, $errno, $errstr, 8, STREAM_CLIENT_CONNECT, $context);
            if (! $fp) {
                return;
            }
            stream_set_timeout($fp, 5);
            fgets($fp, 1024);

            $userStr = str_replace(['\\', '"'], ['\\\\', '\"'], $username);
            $passStr = str_replace(['\\', '"'], ['\\\\', '\"'], $password);
            fwrite($fp, "A001 LOGIN \"{$userStr}\" \"{$passStr}\"\r\n");

            $loginOk = false;
            while (! feof($fp)) {
                $line = fgets($fp, 2048);
                if ($line === false || str_starts_with($line, 'A001 OK')) {
                    $loginOk = str_starts_with($line ?? '', 'A001 OK');
                    break;
                } elseif (str_starts_with($line, 'A001 NO') || str_starts_with($line, 'A001 BAD')) {
                    break;
                }
            }

            if (! $loginOk) {
                fclose($fp);

                return;
            }

            $length = strlen($rawMime);
            foreach ($candidates as $candidate) {
                $tag = 'A'.rand(100, 999);
                fwrite($fp, "{$tag} APPEND \"{$candidate}\" (\\Seen) {{$length}}\r\n");
                $resp = fgets($fp, 1024);
                if ($resp && str_starts_with($resp, '+')) {
                    fwrite($fp, $rawMime."\r\n");
                    while (! feof($fp)) {
                        $line = fgets($fp, 2048);
                        if ($line === false || str_starts_with($line, "{$tag} OK")) {
                            break 2;
                        } elseif (str_starts_with($line, "{$tag} NO") || str_starts_with($line, "{$tag} BAD")) {
                            break;
                        }
                    }
                }
            }

            fwrite($fp, "A999 LOGOUT\r\n");
            fclose($fp);
        } catch (Exception $e) {
            // Ignore append error gracefully
        }
    }

    private function decodeMimeHeader(string $string): string
    {
        if (empty($string)) {
            return '';
        }
        if (function_exists('mb_decode_mimeheader')) {
            $string = mb_decode_mimeheader($string);
        }

        return EmailParser::ensureUtf8($string);
    }
}
