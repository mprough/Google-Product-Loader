<?php
if (!defined('IS_ADMIN_FLAG')) {
    exit;
}

// Shared language packs sit outside the version folder. Load only known labels.
function mfb_translate(string $area, array $defaults): array
{
    $language = $_SESSION['language'] ?? '';
    if (!is_string($language) || !preg_match('/^[A-Za-z0-9_-]+$/D', $language)) {
        return $defaults;
    }
    $file = dirname(__DIR__) . '/languages/' . $language . '/' . $area . '.php';
    if (!is_file($file) || !is_readable($file)) {
        return $defaults;
    }
    try {
        $custom = (static function ($path) { return require $path; })($file);
    } catch (Throwable $error) {
        return $defaults;
    }
    if (!is_array($custom)) {
        return $defaults;
    }
    foreach ($defaults as $key => $label) {
        $text = $custom[$key] ?? null;
        if (!is_string($text) || trim($text) === '') {
            continue;
        }
        if (str_contains($label, '%')) {
            $pattern = '/%(?:[0-9]+\$)?(?:\.[0-9]+)?[sudf]|%/';
            preg_match_all($pattern, $label, $a);
            preg_match_all($pattern, str_replace('%%', '', $text), $b);
            if ($a[0] !== $b[0]) {
                continue;
            }
        }
        $defaults[$key] = $text;
    }
    return $defaults;
}
