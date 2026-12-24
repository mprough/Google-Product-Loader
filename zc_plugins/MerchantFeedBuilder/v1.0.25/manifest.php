<?php
if (!defined('IS_ADMIN_FLAG')) {
    exit;
}
return [
    'pluginVersion' => 'v1.0.25',
    'pluginName' => 'PRO-Webs Merchant Feed Builder',
    'pluginDescription' => 'Generate Google Merchant Center XML and TXT feeds from Zen Cart.',
    'pluginAuthor' => 'PRO-Webs, Inc.',
    'pluginId' => 3093,
    'zcVersions' => ['v200', 'v201', 'v202', 'v210', 'v211', 'v221', 'v222', 'v223'],
    'changelog' => 'https://github.com/mprough/Google-Product-Loader/blob/main/README.md',
    'github_repo' => 'https://github.com/mprough/Google-Product-Loader',
    'pluginGroups' => [],
];
