<?php

namespace App\Services\Auth;

use App\Models\User;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Symfony\Component\Mailer\Transport\Smtp\EsmtpTransport;
use Throwable;

class MailAuthService
{
    /**
     * Authenticate user credentials.
     *
     * Rules:
     * 1. User MUST already exist in the database (users table).
     * 2. If not found, returns null (invalid credentials).
     * 3. If found, attempts live SMTP / IMAP credential verification first.
     * 4. If SMTP/IMAP succeeds, syncs local password hash and returns User.
     * 5. If SMTP/IMAP fails, falls back to checking password against users table.
     * 6. If default auth also fails, returns null.
     */
    public function authenticate(string $email, string $password): ?User
    {
        $user = User::where('email', $email)->first();

        // User must already exist in database
        if (! $user) {
            return null;
        }

        if (! $user->canLogin()) {
            throw ValidationException::withMessages([
                'email' => __('Kindly contact administrator, your login is not active.'),
            ]);
        }

        // 1. Attempt Mail Server Authentication (SMTP / IMAP)
        $mailAuthSuccess = $this->attemptMailAuth($email, $password);

        if ($mailAuthSuccess) {
            // Keep local password hash in sync
            $user->password = Hash::make($password);
            if (! $user->email_verified_at) {
                $user->email_verified_at = Carbon::now();
            }
            $user->save();

            return $user;
        }

        // 2. Fallback to default auth (check password hash from users table)
        if ($user->password && Hash::check($password, $user->password)) {
            return $user;
        }

        return null;
    }

    /**
     * Attempt mail authentication based on configured driver.
     */
    public function attemptMailAuth(string $username, string $password): bool
    {
        // In automated testing environments, avoid socket stalls unless live connection is explicitly enabled
        if (app()->environment('testing') && ! config('mailauth.test_live_connection', false)) {
            return false;
        }

        $driver = strtolower((string) config('mailauth.driver', 'smtp'));

        return match ($driver) {
            'imap' => $this->attemptImap($username, $password),
            'both' => $this->attemptSmtp($username, $password) || $this->attemptImap($username, $password),
            default => $this->attemptSmtp($username, $password),
        };
    }

    /**
     * Test live SMTP credentials with an ESMTP handshake.
     */
    public function attemptSmtp(string $username, string $password): bool
    {
        $config = config('mailauth.smtp', []);
        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (int) ($config['port'] ?? 587);
        $encryption = strtolower((string) ($config['encryption'] ?? 'tls'));
        $timeout = (int) ($config['timeout'] ?? 5);

        // Quick connectivity check before invoking full transport to avoid long stalls
        $sslPrefix = in_array($encryption, ['ssl'], true) ? 'ssl://' : '';
        $context = stream_context_create([
            'ssl' => [
                'verify_peer' => false,
                'verify_peer_name' => false,
            ],
        ]);

        $socket = @stream_socket_client($sslPrefix.$host.':'.$port, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
        if (! $socket) {
            return false;
        }
        fclose($socket);

        $isSsl = $encryption === 'ssl';
        $transport = new EsmtpTransport($host, $port, $isSsl);

        if (in_array($encryption, ['tls', 'starttls'], true)) {
            $transport->setAutoTls(true);
            $transport->setRequireTls(true);
        } elseif ($encryption === 'none' || empty($encryption)) {
            $transport->setAutoTls(false);
        }

        $transport->setUsername($username);
        $transport->setPassword($password);

        try {
            $transport->start();
            $transport->stop();

            return true;
        } catch (Throwable $e) {
            Log::warning("SMTP login failed for {$username}: {$e->getMessage()}");

            return false;
        }
    }

    /**
     * Test live IMAP or POP3 credentials.
     */
    public function attemptImap(string $username, string $password): bool
    {
        $config = config('mailauth.imap', []);
        $protocol = strtolower((string) ($config['protocol'] ?? 'imap'));
        $host = (string) ($config['host'] ?? '127.0.0.1');
        $port = (int) ($config['port'] ?? 993);
        $encryption = strtolower((string) ($config['encryption'] ?? 'ssl'));
        $timeout = (int) ($config['timeout'] ?? 5);

        // Try PHP imap extension if available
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
                @imap_close($connection);

                return true;
            }
        }

        // Socket level IMAP/POP3 fallback
        try {
            $sslPrefix = ($encryption === 'ssl' || $encryption === 'tls') ? 'ssl://' : '';
            $context = stream_context_create([
                'ssl' => [
                    'verify_peer' => false,
                    'verify_peer_name' => false,
                ],
            ]);

            $fp = @stream_socket_client($sslPrefix.$host.':'.$port, $errno, $errstr, $timeout, STREAM_CLIENT_CONNECT, $context);
            if (! $fp) {
                return false;
            }

            stream_set_timeout($fp, $timeout);
            $greeting = fgets($fp, 512);

            if ($protocol === 'pop3') {
                if (str_starts_with((string) $greeting, '+OK')) {
                    fwrite($fp, "USER {$username}\r\n");
                    fgets($fp, 512);
                    fwrite($fp, "PASS {$password}\r\n");
                    $passResp = fgets($fp, 512);
                    fwrite($fp, "QUIT\r\n");
                    fclose($fp);

                    return str_starts_with((string) $passResp, '+OK');
                }
            } else {
                // IMAP
                if (str_starts_with((string) $greeting, '* OK')) {
                    fwrite($fp, "A001 LOGIN \"{$username}\" \"{$password}\"\r\n");
                    $loginResp = '';
                    while (! feof($fp)) {
                        $line = fgets($fp, 512);
                        $loginResp .= $line;
                        if (str_contains((string) $line, 'A001 OK') || str_contains((string) $line, 'A001 NO') || str_contains((string) $line, 'A001 BAD')) {
                            break;
                        }
                    }
                    fwrite($fp, "A002 LOGOUT\r\n");
                    fclose($fp);

                    return str_contains($loginResp, 'A001 OK');
                }
            }

            fclose($fp);
        } catch (Throwable $e) {
            Log::warning("IMAP login failed for {$username}: {$e->getMessage()}");
        }

        return false;
    }
}
