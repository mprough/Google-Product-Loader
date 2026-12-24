<?php
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG) {
    exit;
}
require dirname(__DIR__, 2) . '/controller.php';
exit;
