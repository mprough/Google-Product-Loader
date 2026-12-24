<?php
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG || ($_GET['gpsf_run'] ?? '') !== '1') {
    exit;
}
require dirname(__DIR__, 2) . '/controller.php';
exit;
