<?php
require_once __DIR__ . '/validation.php';

function sendSMTPUTF8Mail(string $to, string $subject, string $message, array $smtp = []): array {
    $to = normalizeUnicode(trim($to));
    $subject = normalizeUnicode(trim($subject));
    $message = normalizeUnicode($message);

    $validation = validateEmail($to);
    if (!$validation['valid']) {
        return ['success' => false, 'message' => $validation['message'], 'validation' => $validation];
    }

    $host = trim((string) ($smtp['host'] ?? SMTP_HOST));
    $port = (int) ($smtp['port'] ?? SMTP_PORT);
    $username = trim((string) ($smtp['username'] ?? SMTP_USERNAME));
    $password = (string) ($smtp['password'] ?? SMTP_PASSWORD);
    $fromEmail = trim((string) ($smtp['from_email'] ?? SMTP_FROM_EMAIL));
    $fromName = trim((string) ($smtp['from_name'] ?? SMTP_FROM_NAME));
    $useTls = filter_var($smtp['use_tls'] ?? SMTP_USE_TLS, FILTER_VALIDATE_BOOLEAN);

    if ($host === '') {
        $mx = smtpResolveMx($validation['domain'], $validation['punycode']);
        $host = $mx['host'];
        $port = 25;
        $username = '';
        $password = '';
        $useTls = false;
    }

    $fromValidation = validateEmail($fromEmail);
    if (!$fromValidation['valid']) {
        return ['success' => false, 'message' => 'SMTP_FROM_EMAIL is invalid: ' . $fromValidation['message'], 'validation' => $validation];
    }

    $socket = null;
    try {
        $socket = smtpOpenSocket($host, $port);
        smtpExpect($socket, [220]);

        $ehloLines = smtpCommand($socket, 'EHLO localhost', [250]);
        $caps = smtpCapabilities($ehloLines);

        if ($useTls && $port !== 465 && isset($caps['STARTTLS'])) {
            smtpCommand($socket, 'STARTTLS', [220]);
            if (!stream_socket_enable_crypto($socket, true, STREAM_CRYPTO_METHOD_TLS_CLIENT)) {
                throw new RuntimeException('Could not start TLS with SMTP server.');
            }
            $ehloLines = smtpCommand($socket, 'EHLO localhost', [250]);
            $caps = smtpCapabilities($ehloLines);
        }

        if (!isset($caps['SMTPUTF8'])) {
            throw new RuntimeException('SMTP server does not advertise SMTPUTF8, so it cannot safely send internationalised email addresses.');
        }

        if ($username !== '') {
            smtpAuthenticate($socket, $caps, $username, $password);
        }

        smtpCommand($socket, 'MAIL FROM:<' . $fromEmail . '> SMTPUTF8 BODY=8BITMIME', [250]);
        smtpCommand($socket, 'RCPT TO:<' . $to . '>', [250, 251]);
        smtpCommand($socket, 'DATA', [354]);

        $headers = [
            'From: ' . smtpMailboxHeader($fromName, $fromEmail),
            'To: <' . $to . '>',
            'Subject: ' . smtpHeaderText($subject),
            'MIME-Version: 1.0',
            'Content-Type: text/plain; charset=UTF-8',
            'Content-Transfer-Encoding: 8bit',
            'Date: ' . date(DATE_RFC2822),
        ];

        smtpCommand($socket, implode("\r\n", $headers) . "\r\n\r\n" . smtpNormalizeBody($message) . "\r\n.", [250]);
        smtpCommand($socket, 'QUIT', [221]);
        fclose($socket);

        return [
            'success' => true,
            'message' => 'Email accepted by SMTP server and sent using SMTPUTF8.',
            'validation' => $validation,
            'punycode_domain' => $validation['punycode'],
            'smtp_host' => $host,
        ];
    } catch (Throwable $error) {
        if (is_resource($socket)) {
            @fwrite($socket, "QUIT\r\n");
            @fclose($socket);
        }
        return [
            'success' => false,
            'message' => $error->getMessage(),
            'validation' => $validation,
            'punycode_domain' => $validation['punycode'],
            'smtp_host' => $host,
        ];
    }
}

function smtpResolveMx(string $unicodeDomain, string $punycodeDomain): array {
    $records = dns_get_record($punycodeDomain, DNS_MX);
    if (!$records) {
        throw new RuntimeException("No MX record found for {$unicodeDomain} ({$punycodeDomain}).");
    }

    usort($records, fn (array $a, array $b): int => ($a['pri'] ?? 0) <=> ($b['pri'] ?? 0));
    $target = rtrim((string) ($records[0]['target'] ?? ''), '.');

    if ($target === '') {
        throw new RuntimeException("MX record for {$unicodeDomain} has no target host.");
    }

    return ['host' => $target, 'priority' => $records[0]['pri'] ?? null];
}

function smtpOpenSocket(string $host, int $port) {
    $target = ($port === 465 ? 'ssl://' : '') . $host . ':' . $port;
    $socket = @stream_socket_client($target, $errno, $errstr, 25, STREAM_CLIENT_CONNECT);
    if (!$socket) {
        throw new RuntimeException("SMTP connection failed: {$errstr} ({$errno})");
    }
    stream_set_timeout($socket, 25);
    return $socket;
}

function smtpCommand($socket, string $command, array $expectedCodes): array {
    fwrite($socket, $command . "\r\n");
    return smtpExpect($socket, $expectedCodes);
}

function smtpExpect($socket, array $expectedCodes): array {
    $lines = [];
    while (($line = fgets($socket, 2048)) !== false) {
        $line = rtrim($line, "\r\n");
        $lines[] = $line;
        if (preg_match('/^(\d{3})([\s-])/', $line, $matches) && $matches[2] === ' ') {
            $code = (int) $matches[1];
            if (!in_array($code, $expectedCodes, true)) {
                throw new RuntimeException('Unexpected SMTP response: ' . implode(' | ', $lines));
            }
            return $lines;
        }
    }
    throw new RuntimeException('SMTP server closed the connection unexpectedly.');
}

function smtpCapabilities(array $ehloLines): array {
    $caps = [];
    foreach ($ehloLines as $line) {
        $text = trim(preg_replace('/^250[\s-]/', '', $line));
        if ($text === '') continue;
        $parts = preg_split('/\s+/', $text, 2);
        $caps[strtoupper($parts[0])] = $parts[1] ?? true;
    }
    return $caps;
}

function smtpAuthenticate($socket, array $caps, string $username, string $password): void {
    $auth = strtoupper((string) ($caps['AUTH'] ?? ''));
    if (str_contains($auth, 'PLAIN')) {
        smtpCommand($socket, 'AUTH PLAIN ' . base64_encode("\0" . $username . "\0" . $password), [235]);
        return;
    }
    if (str_contains($auth, 'LOGIN') || $auth === '') {
        smtpCommand($socket, 'AUTH LOGIN', [334]);
        smtpCommand($socket, base64_encode($username), [334]);
        smtpCommand($socket, base64_encode($password), [235]);
        return;
    }
    throw new RuntimeException('SMTP server does not support AUTH PLAIN or AUTH LOGIN.');
}

function smtpMailboxHeader(string $name, string $email): string {
    $name = trim($name);
    return $name === '' ? '<' . $email . '>' : smtpHeaderText($name) . ' <' . $email . '>';
}

function smtpHeaderText(string $text): string {
    if (preg_match('/[^\x20-\x7E]/', $text)) {
        return '=?UTF-8?B?' . base64_encode($text) . '?=';
    }
    return '"' . addcslashes($text, "\\\"") . '"';
}

function smtpNormalizeBody(string $body): string {
    $body = str_replace(["\r\n", "\r"], "\n", $body);
    $lines = explode("\n", $body);
    $lines = array_map(fn (string $line): string => str_starts_with($line, '.') ? '.' . $line : $line, $lines);
    return implode("\r\n", $lines);
}
