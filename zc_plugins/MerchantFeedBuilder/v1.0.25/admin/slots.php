<?php
if (!defined('IS_ADMIN_FLAG') || !IS_ADMIN_FLAG) {
    exit;
}
require_once dirname(__DIR__) . '/translations.php';

// Compare the final state, allowing a move or swap in one Save All request.
// An old duplicate may be cleared without disturbing other slots or product data.
function mfb_slot_error(array $before, array $changes): string
{
    $after = array_replace($before, $changes);
    foreach ($changes as $slot => $name) {
        if ($name === '' || $name === ($before[$slot] ?? '')) {
            continue;
        }
        foreach ($after as $other => $value) {
            if ($slot !== $other && $name === $value) {
                $labels = mfb_translate('menu', [
                    'GPSF_DUPLICATE_SLOT' => 'Fields %1$d and %2$d use the same name. Clear one or choose another name. No changes saved.',
                ]);
                return sprintf($labels['GPSF_DUPLICATE_SLOT'], $slot, $other);
            }
        }
    }
    return '';
}

function mfb_current_slots(): array
{
    $slots = [];
    for ($i = 1; $i <= 5; ++$i) {
        $key = 'GPSF_CUSTOM_PRODUCT_FIELD_' . $i;
        $slots[$i] = defined($key) ? trim((string)constant($key)) : '';
    }
    return $slots;
}
