<?php
use Zencart\PluginSupport\ScriptedInstaller as InstallerBase;

if (!defined('IS_ADMIN_FLAG') || !IS_ADMIN_FLAG) {
    exit;
}

class ScriptedInstaller extends InstallerBase
{
    protected function executeInstall(): bool
    {
        global $db, $sniffer;
        foreach ([DIR_FS_ADMIN . 'includes/auto_loaders/config.gpsf_admin.php',
                  DIR_FS_ADMIN . 'includes/functions/extra_functions/gpsf_admin_functions.php',
                  DIR_FS_ADMIN . 'includes/classes/observers/auto.gpsfProductFields.php',
                  DIR_FS_ADMIN . 'gpsf_admin.php', DIR_FS_CATALOG . 'gpsf_main_controller.php',
                  DIR_FS_CATALOG . 'includes/functions/extra_functions/gpsf_product_type.php',
                  DIR_FS_CATALOG . 'includes/functions/extra_functions/gpsf_country_of_origin.php'] as $legacy) {
            if (is_file($legacy)) {
                $this->errorContainer->addError(0, 'Move the loose feeder files aside first. See README migration instructions.', true, PLUGIN_INSTALL_SQL_FAILURE);
                return false;
            }
        }
        require __DIR__ . '/migrate.php';
        require __DIR__ . '/../admin/includes/functions/extra_functions/gpsf_admin_bootstrap.php';
        // Only create the standard output directory. Never change custom paths or permissions.
        $directory = DIR_FS_CATALOG . 'feed/google';
        if (!is_dir($directory) && !is_link(DIR_FS_CATALOG . 'feed') && !is_link($directory)
            && is_writable(is_dir(dirname($directory)) ? dirname($directory) : DIR_FS_CATALOG)) {
            mkdir($directory, 0755, true);
        }
        return true;
    }

    protected function executeUpgrade(...$args): bool
    {
        return $this->executeInstall();
    }

    protected function executeUninstall(): bool
    {
        // Keep product columns and generated files. Remove only the feeder's own settings.
        $this->executeInstallerSql("DELETE FROM " . TABLE_ADMIN_PAGES_TO_PROFILES . " WHERE page_key IN ('toolGpsf','configGpsf')");
        $this->executeInstallerSql("DELETE FROM " . TABLE_ADMIN_PAGES . " WHERE page_key IN ('toolGpsf','configGpsf')");
        $this->executeInstallerSql("DELETE c FROM " . TABLE_CONFIGURATION . " c JOIN " . TABLE_CONFIGURATION_GROUP . " g USING (configuration_group_id)
            WHERE g.configuration_group_title = 'Google Product Search Feeder II'
            AND (LEFT(c.configuration_key,5)='GPSF_' OR c.configuration_key='RHS_GPSF_VERSION')");
        $this->executeInstallerSql("DELETE g FROM " . TABLE_CONFIGURATION_GROUP . " g LEFT JOIN " . TABLE_CONFIGURATION . " c USING (configuration_group_id)
            WHERE g.configuration_group_title='Google Product Search Feeder II' AND c.configuration_id IS NULL");
        return true;
    }
}
