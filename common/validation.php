<?php
require_once __DIR__ . '/config.php';

function normalizeUnicode(string $text): string {
    if (class_exists('Normalizer')) {
        $normalized = Normalizer::normalize($text, Normalizer::FORM_C);
        return $normalized !== false ? $normalized : $text;
    }
    return $text;
}

function isUnicodeText(string $text): bool {
    return (bool) preg_match('/[^\x00-\x7F]/u', $text);
}

function detectScript(string $text): string {
    if (preg_match('/[\x{0900}-\x{097F}]/u', $text)) return 'Devanagari';
    if (preg_match('/[\x{0600}-\x{06FF}\x{0750}-\x{077F}]/u', $text)) return 'Arabic';
    if (preg_match('/[\x{4E00}-\x{9FFF}\x{3400}-\x{4DBF}]/u', $text)) return 'Chinese';
    if (preg_match('/[\x{0400}-\x{04FF}]/u', $text)) return 'Cyrillic';
    if (preg_match('/[\x{0B80}-\x{0BFF}]/u', $text)) return 'Tamil';
    if (preg_match('/[A-Za-z]/', $text)) return 'Latin';
    return 'Unknown';
}

function domainToPunycode(string $domain): string {
    $domain = normalizeUnicode($domain);
    $labels = explode('.', $domain);
    $encodedLabels = [];

    foreach ($labels as $label) {
        if (preg_match('/[^\x00-\x7F]/u', $label) && function_exists('idn_to_ascii')) {
            $encoded = idn_to_ascii($label, IDNA_DEFAULT, INTL_IDNA_VARIANT_UTS46);
            $encodedLabels[] = $encoded !== false ? $encoded : $label;
        } else {
            $encodedLabels[] = $label;
        }
    }

    return implode('.', $encodedLabels);
}

function validateDomain(string $domain): array {
    $domain = normalizeUnicode(trim($domain));

    if ($domain === '') {
        return ['valid' => false, 'message' => 'Domain is required.'];
    }

    if (str_contains($domain, '@')) {
        if (mb_substr_count($domain, '@') !== 1) {
            return ['valid' => false, 'message' => 'Domain can contain at most one @ when pasted from an email address.'];
        }
        $domain = mb_substr($domain, mb_strpos($domain, '@') + 1, null, 'UTF-8');
    }

    if ($domain === '') return ['valid' => false, 'message' => 'Domain part after @ cannot be empty.'];
    if (preg_match('/\s/u', $domain)) return ['valid' => false, 'message' => 'Domain cannot contain spaces.'];
    if (str_contains($domain, '..')) return ['valid' => false, 'message' => 'Domain cannot contain consecutive dots.'];
    if (mb_substr($domain, 0, 1, 'UTF-8') === '.' || mb_substr($domain, -1, 1, 'UTF-8') === '.') {
        return ['valid' => false, 'message' => 'Domain cannot start or end with a dot.'];
    }
    if (!str_contains($domain, '.')) return ['valid' => false, 'message' => 'Domain must contain at least one dot.'];

    foreach (explode('.', $domain) as $label) {
        if ($label === '') return ['valid' => false, 'message' => 'Domain has an empty label.'];
        if (mb_substr($label, 0, 1, 'UTF-8') === '-' || mb_substr($label, -1, 1, 'UTF-8') === '-') {
            return ['valid' => false, 'message' => "Label \"{$label}\" cannot start or end with a hyphen."];
        }
        if (!preg_match('/^[\p{L}\p{M}\p{N}-]+$/u', $label)) {
            return ['valid' => false, 'message' => "Label \"{$label}\" contains invalid characters."];
        }
    }

    $unicode = isUnicodeText($domain);
    $punycode = domainToPunycode($domain);
    $script = detectScript($domain);

    return [
        'valid' => true,
        'unicode' => $unicode,
        'script' => $script,
        'domain' => $domain,
        'punycode' => $punycode,
        'message' => $unicode ? "Valid IDN domain ({$script}) -> {$punycode}" : 'Valid domain name',
    ];
}

function validateEmail(string $email): array {
    $email = normalizeUnicode(trim($email));

    if ($email === '') return ['valid' => false, 'message' => 'Email is required.'];
    if (preg_match('/\s/u', $email)) return ['valid' => false, 'message' => 'Email cannot contain spaces.'];
    if (mb_substr_count($email, '@') !== 1) return ['valid' => false, 'message' => 'Email must contain exactly one @ symbol.'];

    [$local, $domain] = explode('@', $email, 2);
    if ($local === '') return ['valid' => false, 'message' => 'Local part (before @) cannot be empty.'];
    if ($domain === '') return ['valid' => false, 'message' => 'Domain part (after @) cannot be empty.'];
    if (str_starts_with($local, '.') || str_ends_with($local, '.')) return ['valid' => false, 'message' => 'Local part cannot start or end with a dot.'];
    if (str_contains($local, '..')) return ['valid' => false, 'message' => 'Local part cannot contain consecutive dots.'];

    $domainResult = validateDomain($domain);
    if (!$domainResult['valid']) {
        return ['valid' => false, 'message' => 'Domain: ' . $domainResult['message']];
    }

    $unicode = isUnicodeText($email);
    $script = detectScript($email);

    return [
        'valid' => true,
        'unicode' => $unicode,
        'script' => $script,
        'local' => $local,
        'domain' => $domainResult['domain'],
        'punycode' => $domainResult['punycode'],
        'message' => $unicode ? "Valid UA-ready email ({$script} script)" : 'Valid email address',
    ];
}
