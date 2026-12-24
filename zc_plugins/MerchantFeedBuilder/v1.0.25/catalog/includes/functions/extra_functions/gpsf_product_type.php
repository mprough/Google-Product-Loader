<?php
if (!defined('IS_ADMIN_FLAG')) {
    http_response_code(403);
    exit;
}

/**
 * Normalize plain and legacy HTML-encoded Default Product Type values.
 */
function gpsf_decode_product_type(string $value): string
{
    do {
        $previous = $value;
        $value = html_entity_decode($previous, ENT_QUOTES | ENT_HTML5, 'UTF-8');
    } while ($value !== $previous);

    return $value;
}
