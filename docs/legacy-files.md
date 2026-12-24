# Loose feeder migration inventory

**Keep the catalog-root gpsf_main_controller.php for existing HTTP jobs.** The similarly named language files below are separate.

Replace YOUR_ADMIN with your admin folder. Compare with the release you installed. Move only matching feeder files to a backup outside the store. Keep shared helpers such as zen_config.php or zen_cfg_read_only.php if required elsewhere. Never delete whole directories. Keep the feed output and any third-party files. Review customized files separately.

- `YOUR_ADMIN/copy_google_search_configuration.php`
- `YOUR_ADMIN/gpsf_admin.php`
- `YOUR_ADMIN/images/gpsf-pro-webs.webp`
- `YOUR_ADMIN/includes/auto_loaders/config.gpsf_admin.php`
- `YOUR_ADMIN/includes/classes/observers/auto.gpsfProductFields.php`
- `YOUR_ADMIN/includes/extra_datafiles/gpsf_admin_filenames.php`
- `YOUR_ADMIN/includes/functions/extra_functions/gpsf_admin_bootstrap.php`
- `YOUR_ADMIN/includes/functions/extra_functions/gpsf_admin_functions.php`
- `YOUR_ADMIN/includes/functions/extra_functions/zen_cfg_read_only.php`
- `YOUR_ADMIN/includes/functions/extra_functions/zen_config.php`
- `YOUR_ADMIN/includes/init_includes/init_gpsf_admin.php`
- `YOUR_ADMIN/includes/javascript/configuration_gpsf.php`
- `YOUR_ADMIN/includes/languages/english/extra_definitions/gpsf_admin_extra_definitions.php`
- `YOUR_ADMIN/includes/languages/english/extra_definitions/lang.gpsf_admin_extra_definitions.php`
- `YOUR_ADMIN/includes/languages/english/gpsf_admin.php`
- `YOUR_ADMIN/includes/languages/english/lang.gpsf_admin.php`
- `includes/classes/gpsf/gpsfBase.php`
- `includes/classes/gpsfFeedGenerator.php`
- `includes/functions/extra_functions/gpsf_country_of_origin.php`
- `includes/functions/extra_functions/gpsf_product_type.php`
- `includes/functions/extra_functions/zen_config.php`
- `includes/languages/english/gpsf_main_controller.php`
- `includes/languages/english/lang.gpsf_main_controller.php`
- `includes/modules/pages/product_info/jscript_gpsf_country_of_origin.php`
