<?php

namespace Modules\Webmail\Services;

class EmailParser
{
    /**
     * Recursively convert values to valid UTF-8 to prevent JsonException malformed UTF-8 error in Livewire.
     */
    public static function ensureUtf8(mixed $value): mixed
    {
        if (is_string($value)) {
            if (! mb_check_encoding($value, 'UTF-8')) {
                return mb_convert_encoding($value, 'UTF-8', 'UTF-8, ISO-8859-1, Windows-1252, ASCII');
            }

            return $value;
        }

        if (is_array($value)) {
            $clean = [];
            foreach ($value as $k => $v) {
                $cleanKey = static::ensureUtf8($k);
                $clean[$cleanKey] = static::ensureUtf8($v);
            }

            return $clean;
        }

        return $value;
    }

    /**
     * Clean system/security warnings, legal disclaimers, and MIME artifacts.
     */
    public static function cleanNoise(?string $text): string
    {
        if (empty($text)) {
            return '';
        }

        // Remove Outlook / Exchange external sender warnings
        $text = preg_replace('/You don\'t often get email from\s+[^.]+\.\s*Learn why this is important/i', '', $text);
        $text = preg_replace('/This email came from outside\s+[^.]+\.\s*Do not click links,\s*scan QR codes,\s*or open attachments unless you recognize the sender and trust the content\./i', '', $text);

        // Remove confidentiality headers & disclaimers
        $text = preg_replace('/[\-\_]{10,}\s*CONFIDENTIALITY NOTE\s*[\-\_]{10,}.*?(?:[\-\_]{10,}\s*CONFIDENTIALITY NOTE\s*[\-\_]{10,}|$)/is', '', $text);
        $text = preg_replace('/CONFIDENTIALITY NOTE:?.*$/is', '', $text);

        // Remove internal label artifacts
        $text = preg_replace('/^\s*INTERNAL\s*$/m', '', $text);

        // Remove raw MIME header leftover lines
        $text = preg_replace('/^\s*--_[a-zA-Z0-9_\-\.]+\s*$/m', '', $text);
        $text = preg_replace('/^\s*Content-Type:\s*[^\n]+\s*$/mi', '', $text);
        $text = preg_replace('/^\s*Content-Transfer-Encoding:\s*[^\n]+\s*$/mi', '', $text);
        $text = preg_replace('/^\s*Content-Disposition:\s*[^\n]+\s*$/mi', '', $text);

        // Normalize multiple empty lines
        $text = preg_replace("/\n{3,}/", "\n\n", $text);

        return trim($text);
    }

    /**
     * Sanitize HTML email content to isolate styles, match theme, and prevent unsafe scripts/events.
     */
    public static function sanitizeHtml(?string $html): string
    {
        if (empty($html)) {
            return '';
        }

        // Remove script tags and contents
        $html = preg_replace('/<script\b[^>]*>(.*?)<\/script>/is', '', $html);

        // Remove inline event handlers (e.g. onclick, onload, onerror)
        $html = preg_replace('/on[a-z]+\s*=\s*(["\']).*?\1/i', '', $html);
        $html = preg_replace('/on[a-z]+\s*=\s*[^ >]+/i', '', $html);

        // Inject responsive theme stylesheet into HTML head or container
        $themeStyle = '<style>
            :root { color-scheme: light dark; }
            html, body {
                margin: 0;
                padding: 12px;
                background-color: transparent !important;
                font-family: ui-sans-serif, system-ui, -apple-system, BlinkMacSystemFont, "Segoe UI", Roboto, "Helvetica Neue", Arial, sans-serif;
                font-size: 14px;
                line-height: 1.6;
                word-break: break-word;
                overflow-wrap: break-word;
            }
            img { max-width: 100% !important; height: auto !important; }
            blockquote { border-left: 3px solid rgba(156, 163, 175, 0.4); margin: 8px 0; padding-left: 12px; }
            table { max-width: 100% !important; }

            /* Dark mode via media query */
            @media (prefers-color-scheme: dark) {
                html, body { background-color: transparent !important; color: #d1d5db !important; }
                a { color: #60a5fa !important; }
                * { color: inherit; }
                [style*="color: #000"], [style*="color:#000"],
                [style*="color: black"], [style*="color:black"],
                [style*="color: rgb(0"],
                [color="black"], [color="#000000"] {
                    color: #d1d5db !important;
                }
                table, td, th { border-color: rgba(156, 163, 175, 0.2) !important; }
                font { color: inherit !important; }
            }

            /* Dark mode via injected class from parent theme */
            body.dark-mode { background-color: transparent !important; color: #d1d5db !important; }
            body.dark-mode * { color: inherit; }
            body.dark-mode font,
            body.dark-mode span,
            body.dark-mode p,
            body.dark-mode div,
            body.dark-mode td,
            body.dark-mode th,
            body.dark-mode li { color: inherit !important; }
            body.dark-mode a { color: #60a5fa !important; }
            body.dark-mode table, body.dark-mode td, body.dark-mode th {
                border-color: rgba(156, 163, 175, 0.2) !important;
            }
            body.dark-mode [style*="color: #000000"],
            body.dark-mode [style*="color:#000000"],
            body.dark-mode [style*="color: #000"],
            body.dark-mode [style*="color:#000"],
            body.dark-mode [style*="color: black"],
            body.dark-mode [style*="color:black"],
            body.dark-mode [style*="color: rgb(0, 0, 0)"],
            body.dark-mode [color="black"],
            body.dark-mode [color="#000000"],
            body.dark-mode [color="#333"],
            body.dark-mode [color="#333333"] {
                color: #d1d5db !important;
            }
            body.dark-mode [style*="background-color: #fff"],
            body.dark-mode [style*="background-color:#fff"],
            body.dark-mode [style*="background-color: white"],
            body.dark-mode [style*="background-color:white"],
            body.dark-mode [style*="background: white"],
            body.dark-mode [style*="background: #fff"],
            body.dark-mode [bgcolor="white"],
            body.dark-mode [bgcolor="#ffffff"],
            body.dark-mode [bgcolor="#FFFFFF"] {
                background-color: transparent !important;
            }
        </style>';

        if (str_contains(strtolower($html), '<head>')) {
            $html = preg_replace('/<head>/i', '<head>'.$themeStyle, $html, 1);
        } else {
            $html = $themeStyle.$html;
        }

        // Clean noise/disclaimers from HTML text content where applicable
        $html = static::cleanNoise($html);

        // Ensure links open in a new tab safely
        $html = preg_replace_callback('/<a\b([^>]*)/i', function ($matches) {
            $attrs = $matches[1];
            if (! str_contains(strtolower($attrs), 'target=')) {
                $attrs .= ' target="_blank" rel="noopener noreferrer"';
            }

            return '<a'.$attrs;
        }, $html);

        return trim($html);
    }

    /**
     * Parse raw MIME body string into structured parts.
     */
    public static function parseRawMime(string $rawMime): array
    {
        $html = '';
        $plain = '';
        $attachments = [];

        // Unfold line-wrapped MIME headers
        $rawMime = preg_replace('/\r?\n[ \t]+/', ' ', $rawMime);

        // Clean soft breaks in quoted-printable BEFORE splitting lines
        $rawMime = preg_replace('/=[ \t]*\r?\n[ \t]*/', '', $rawMime);
        $rawMime = str_replace("\r\n", "\n", $rawMime);

        // Decode quoted printable if full body is quoted printable encoded
        if (str_contains(strtolower($rawMime), 'content-transfer-encoding: quoted-printable') && ! str_contains($rawMime, 'boundary=')) {
            $rawMime = quoted_printable_decode($rawMime);
        }

        // Extract boundary if present
        if (preg_match('/Content-Type:.*boundary=(?:["\']?)([^"\';\n\r]+)(?:["\']?)/is', $rawMime, $bMatch)) {
            $boundary = trim($bMatch[1]);
            $parts = explode('--'.$boundary, $rawMime);

            foreach ($parts as $part) {
                $trimmedPart = trim($part);
                if (empty($trimmedPart) || $trimmedPart === '--') {
                    continue;
                }

                $parsedPart = static::parseSinglePart($part);
                if (! empty($parsedPart['html']) && empty($html)) {
                    $html = $parsedPart['html'];
                }
                if (! empty($parsedPart['plain']) && empty($plain)) {
                    $plain = $parsedPart['plain'];
                }
                if (! empty($parsedPart['attachment'])) {
                    $attachments[] = $parsedPart['attachment'];
                }
            }
        } else {
            // Single part email
            $parsedPart = static::parseSinglePart($rawMime);
            $html = $parsedPart['html'] ?? '';
            $plain = $parsedPart['plain'] ?? '';
        }

        // Decode any lingering quoted printable in plain/html bodies
        if (str_contains($plain, '=3D') || str_contains($plain, "=\n")) {
            $plain = quoted_printable_decode($plain);
        }
        if (str_contains($html, '=3D') || str_contains($html, "=\n")) {
            $html = quoted_printable_decode($html);
        }

        // Clean noise from bodies
        $plain = static::cleanNoise($plain);

        // Fallbacks
        if (empty($html) && ! empty($plain)) {
            $html = nl2br(e($plain));
        }

        return [
            'html' => static::sanitizeHtml($html),
            'plain' => trim($plain),
            'attachments' => $attachments,
        ];
    }

    /**
     * Parse a single MIME part (headers + content).
     */
    protected static function parseSinglePart(string $part): array
    {
        $split = explode("\n\n", trim($part), 2);
        if (count($split) < 2) {
            $body = trim($part);
            $headers = '';
        } else {
            $headers = $split[0];
            $body = $split[1];
        }

        // Check transfer encoding
        $encoding = '';
        if (preg_match('/Content-Transfer-Encoding:\s*([a-z0-9\-]+)/i', $headers, $encMatch)) {
            $encoding = strtolower(trim($encMatch[1]));
        }

        if ($encoding === 'base64') {
            $body = base64_decode(preg_replace('/\s+/', '', $body));
        } elseif ($encoding === 'quoted-printable' || str_contains($body, '=3D') || str_contains($body, "=\n")) {
            $body = preg_replace('/=[ \t]*\r?\n[ \t]*/', '', $body);
            $body = quoted_printable_decode($body);
        }

        // Check content disposition for attachments
        if (preg_match('/Content-Disposition:\s*attachment;\s*filename=(?:["\']?)([^"\';\n\r]+)(?:["\']?)/i', $headers, $attMatch)) {
            return [
                'attachment' => [
                    'filename' => trim($attMatch[1]),
                    'content' => $body,
                ],
            ];
        }

        // Check content type
        if (preg_match('/Content-Type:\s*text\/html/i', $headers)) {
            return ['html' => $body];
        } elseif (preg_match('/Content-Type:\s*text\/plain/i', $headers)) {
            return ['plain' => $body];
        }

        // Fallback check if body looks like HTML
        if (str_contains(strtolower($body), '<html') || str_contains(strtolower($body), '<div') || str_contains(strtolower($body), '<p>')) {
            return ['html' => $body];
        }

        return ['plain' => $body];
    }

    /**
     * Parse an email content into primary (latest) message and structured thread trail.
     */
    public static function parseTrail(string $htmlBody, string $plainBody): array
    {
        $trail = [];
        $primaryHtml = $htmlBody;
        $primaryPlain = $plainBody;

        // 1. Check HTML quotes & trail markers
        if (! empty($htmlBody)) {
            $htmlTrailData = static::splitHtmlTrail($htmlBody);
            if (! empty($htmlTrailData['trail'])) {
                $primaryHtml = $htmlTrailData['primary'];
                $trail = $htmlTrailData['trail'];
            }
        }

        // 2. If no HTML trail found, check plain text trail markers
        if (empty($trail) && ! empty($plainBody)) {
            $plainTrailData = static::splitPlainTrail($plainBody);
            if (! empty($plainTrailData['trail'])) {
                $primaryPlain = $plainTrailData['primary'];
                $trail = array_map(function ($item) {
                    return [
                        'header' => $item['header'],
                        'from' => $item['from'],
                        'date' => $item['date'],
                        'html' => nl2br(e($item['plain'])),
                        'plain' => $item['plain'],
                    ];
                }, $plainTrailData['trail']);
            }
        }

        // Ensure primary HTML fallback
        if (empty($primaryHtml) && ! empty($primaryPlain)) {
            $primaryHtml = nl2br(e($primaryPlain));
        }

        return [
            'primary_html' => static::sanitizeHtml($primaryHtml),
            'primary_plain' => static::cleanNoise($primaryPlain),
            'trail' => $trail,
        ];
    }

    /**
     * Split HTML body into primary content and trail blocks.
     */
    protected static function splitHtmlTrail(string $html): array
    {
        $trail = [];
        $primary = $html;

        // Specific patterns matching genuine quoted containers or reply dividers in HTML emails
        $quotePatterns = [
            '/<div\b[^>]*class=["\'][^"\']*(?:gmail_quote|yahoo_quoted|ms-Outlook-Client-Quote)[^"\']*["\'][^>]*>(.*)$/is',
            '/<div\b[^>]*id=["\'](?:divRplyFwdMsg|appendonsend)["\'][^>]*>(.*)$/is',
            '/<hr\b[^>]*id=["\']stopSpelling["\'][^>]*>(.*)$/is',
            '/<div\b[^>]*class=["\']gmail_attr["\'][^>]*>(.*)$/is',
            '/<blockquote\b[^>]*type=["\']cite["\'][^>]*>(.*)$/is',
        ];

        foreach ($quotePatterns as $pattern) {
            if (preg_match($pattern, $html, $matches, PREG_OFFSET_CAPTURE)) {
                $offset = $matches[0][1];
                $primary = trim(substr($html, 0, $offset));
                $quotedContent = trim(substr($html, $offset));

                // Clean plain text version of quoted header to prevent raw HTML leaking into header
                $plainQuotedHeader = trim(preg_replace('/\s+/', ' ', strip_tags(html_entity_decode($quotedContent))));

                $headerText = '';
                $from = '';
                $date = '';

                if (preg_match('/On\s+(.*?)\s+wrote:/i', $plainQuotedHeader, $hm)) {
                    $headerText = 'On '.trim($hm[1]).' wrote:';
                    $date = trim($hm[1]);
                } elseif (preg_match('/From:\s*([^\n]+)/i', $plainQuotedHeader, $fm)) {
                    $from = trim($fm[1]);
                    $headerText = 'From: '.$from;
                }

                $cleanHeader = preg_replace('/\s+/', ' ', trim(strip_tags(html_entity_decode($headerText))));

                $trail[] = [
                    'header' => $cleanHeader ?: 'Quoted Email / Reply Trail',
                    'from' => preg_replace('/\s+/', ' ', trim(strip_tags(html_entity_decode($from)))),
                    'date' => preg_replace('/\s+/', ' ', trim(strip_tags(html_entity_decode($date)))),
                    'html' => static::sanitizeHtml($quotedContent),
                    'plain' => static::cleanNoise(strip_tags($quotedContent)),
                ];

                break;
            }
        }

        return [
            'primary' => static::cleanNoise($primary),
            'trail' => $trail,
        ];
    }

    /**
     * Split Plain text body into primary content and trail blocks.
     */
    protected static function splitPlainTrail(string $plain): array
    {
        $trail = [];
        $primary = $plain;

        $dividerPattern = '/(?:\n\s*________________________________\s*\n|\n(?=\s*From:\s+[^\n]+\n\s*Sent:\s+)|(?:\n|^)(?=On\s+.*?\s+wrote:)|\n(?=\s*\-{3,}\s*(?:Original Message|Forwarded message)\s*\-{3,}))/i';

        $parts = preg_split($dividerPattern, $plain);
        if ($parts && count($parts) > 1) {
            $primary = static::cleanNoise(trim($parts[0]));

            for ($i = 1; $i < count($parts); $i++) {
                $partContent = static::cleanNoise(trim($parts[$i]));
                if (empty($partContent)) {
                    continue;
                }

                $header = '';
                $from = '';
                $date = '';

                if (preg_match('/From:\s*([^\n]+)/i', $partContent, $fm)) {
                    $from = trim(strip_tags(html_entity_decode($fm[1])));
                }
                if (preg_match('/Sent:\s*([^\n]+)/i', $partContent, $dm)) {
                    $date = trim(strip_tags(html_entity_decode($dm[1])));
                } elseif (preg_match('/On\s+(.*?)\s+wrote:/i', $partContent, $dm)) {
                    $date = trim(strip_tags(html_entity_decode($dm[1])));
                }

                if ($from && $date) {
                    $header = "From: {$from} ({$date})";
                } elseif ($from) {
                    $header = "From: {$from}";
                } elseif ($date) {
                    $header = "On {$date}";
                } else {
                    $header = 'Quoted Email Trail #'.$i;
                }

                $header = preg_replace('/\s+/', ' ', trim(strip_tags(html_entity_decode($header))));

                $trail[] = [
                    'header' => $header,
                    'from' => $from,
                    'date' => $date,
                    'plain' => $partContent,
                    'html' => nl2br(e($partContent)),
                ];
            }
        } else {
            $primary = static::cleanNoise($plain);
        }

        return [
            'primary' => $primary,
            'trail' => $trail,
        ];
    }
}
