<?php
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG) {
    exit;
}
class zcObserverMerchantFeedOrigin extends base
{
    public function __construct()
    {
        $this->attach($this, ['NOTIFY_HTML_HEAD_END']);
    }

    public function updateNotifyHtmlHeadEnd(&$callingClass, $eventID, $page)
    {
        if ($page === 'product_info') {
            require dirname(__DIR__, 2) . '/merchant_origin.php';
        }
    }
}
