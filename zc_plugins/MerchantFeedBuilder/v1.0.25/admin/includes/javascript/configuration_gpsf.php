<?php
// PRO-Webs Merchant Feed Builder. Load only for the existing feeder group.
if (!defined('IS_ADMIN_FLAG') || IS_ADMIN_FLAG !== true || empty($_GET['gID']) || !defined('RHS_GPSF_VERSION')) return;
$gpsfNavRows = $db->Execute("SELECT configuration_id, configuration_key FROM " . TABLE_CONFIGURATION .
    " WHERE configuration_group_id = " . (int)$_GET['gID']);
$gpsfNavKeys = [];
foreach ($gpsfNavRows as $gpsfNavRow) {
    $gpsfNavKeys[(int)$gpsfNavRow['configuration_id']] = $gpsfNavRow['configuration_key'];
}
if (!in_array('RHS_GPSF_VERSION', $gpsfNavKeys, true)) return;
?>
<style>
#mfb-tools{margin:16px 0 20px;background:#f3f7fb;border:1px solid #c6d6e4;border-radius:8px;padding:16px;color:#193955}
#mfb-tools .mfb-search{display:flex;align-items:center;gap:10px;flex-wrap:wrap;margin-bottom:14px}
#mfb-tools input{flex:1 1 240px;max-width:480px;min-width:0}
#mfb-tools button{font:inherit;padding:6px 11px;border:1px solid #b5c9d9;border-radius:5px;background:white;color:#174766}
#mfb-tools button:hover,#mfb-tools button:focus{border-color:#145880;background:#e2eff9}
#mfb-tools button[aria-pressed=true]{background:#145880;color:white;border-color:#145880}
#mfb-tools nav{display:flex;gap:6px;flex-wrap:wrap}
#mfb-tools .mfb-count{margin-left:auto;font-weight:600}
.mfb-hidden{display:none!important}
form.mfb-settings>.row-hover{display:grid;grid-template-columns:minmax(170px,1fr) minmax(230px,1.3fr) minmax(175px,1fr);align-items:start;gap:16px;padding:15px 12px;margin:0;border-bottom:1px solid #dae3eb}
form.mfb-settings>.row-hover:before,form.mfb-settings>.row-hover:after{display:none}
form.mfb-settings>.row-hover>div{width:auto;min-width:0;float:none;padding:0;overflow-wrap:anywhere}
form.mfb-settings>.row-hover>.bg-info{background:transparent}
form.mfb-settings summary{cursor:pointer;color:#155985;font-weight:600;display:list-item}
form.mfb-settings details[open] summary{margin-bottom:8px}
form.mfb-settings .save-button{z-index:5}
@media(max-width:850px){form.mfb-settings>.row-hover{grid-template-columns:minmax(0,1fr);gap:9px}#mfb-tools .mfb-count{margin-left:0}}
.gpsf-support{border-top:1px solid #d8e2ef;margin-top:32px;padding:18px 0;display:flex;align-items:center;justify-content:space-between;gap:14px;flex-wrap:wrap}
.gpsf-support a{border:1px solid #22469b;border-radius:7px;color:#22469b;padding:10px 18px;font-weight:600;text-decoration:none}
.gpsf-support a:hover,.gpsf-support a:focus{background:#22469b;color:white}
.gpsf-support img{max-width:100%;height:auto}
@media(max-width:760px){.gpsf-support{justify-content:center}}
</style>
<script>
document.addEventListener('DOMContentLoaded', function () {
    const keys = <?= json_encode($gpsfNavKeys, JSON_HEX_TAG | JSON_HEX_AMP | JSON_HEX_APOS | JSON_HEX_QUOT) ?>;
    const groups = {
    "Essentials": [
        "RHS_GPSF_VERSION",
        "GPSF_ENABLED",
        "GPSF_ACCESS_KEY"
    ],
    "Server limits": [
        "GPSF_MAX_EXECUTION_TIME",
        "GPSF_MEMORY_LIMIT",
        "GPSF_MAX_PRODUCTS",
        "GPSF_START_PRODUCTS"
    ],
    "Feed file": [
        "GPSF_DIRECTORY",
        "GPSF_OUTPUT_FILENAME",
        "GPSF_OUTPUT_FORMAT",
        "GPSF_COMPRESS",
        "GPSF_CURRENCY",
        "GPSF_XML_SANITIZATION"
    ],
    "Filters": [
        "GPSF_SKIP_DUPLICATE_TITLES",
        "GPSF_POS_CATEGORIES",
        "GPSF_NEG_CATEGORIES",
        "GPSF_POS_MANUFACTURERS",
        "GPSF_NEG_MANUFACTURERS"
    ],
    "Product data": [
        "GPSF_EXPIRATION_BASE",
        "GPSF_EXPIRATION_DAYS",
        "GPSF_OFFER_ID",
        "GPSF_INCLUDE_MIN_QUANTITY",
        "GPSF_INCLUDE_OUT_OF_STOCK",
        "GPSF_CONDITION",
        "GPSF_PRODUCT_TYPE",
        "GPSF_DEFAULT_PRODUCT_TYPE",
        "GPSF_META_TITLE",
        "GPSF_USE_CPATH",
        "GPSF_CONVERT_AMPERSANDS"
    ],
    "Categories": [
        "GPSF_DEFAULT_PRODUCT_CATEGORY",
        "GPSF_USE_PRODUCT_CATEGORY_COLUMN",
        "GPSF_PRODUCT_CATEGORY_COLUMN"
    ],
    "Weight": [
        "GPSF_WEIGHT",
        "GPSF_UNITS",
        "GPSF_DEFAULT_SHIPPING_WEIGHT",
        "GPSF_SHIPPING_WEIGHT_INCREASE"
    ],
    "Attributes": [
        "GPSF_PRODUCT_FIELD_MATERIAL",
        "GPSF_PRODUCT_FIELD_AGE_GROUP",
        "GPSF_PRODUCT_FIELD_COLOR",
        "GPSF_PRODUCT_FIELD_GENDER",
        "GPSF_DEFAULT_COUNTRY_OF_ORIGIN",
        "GPSF_PRODUCT_FIELD_COUNTRY_OF_ORIGIN",
        "GPSF_DISPLAY_COUNTRY_OF_ORIGIN",
        "GPSF_PRODUCT_FIELD_VIDEO_LINK"
    ],
    "Custom fields": [
        "GPSF_CUSTOM_PRODUCT_FIELD_1",
        "GPSF_CUSTOM_PRODUCT_FIELD_2",
        "GPSF_CUSTOM_PRODUCT_FIELD_3",
        "GPSF_CUSTOM_PRODUCT_FIELD_4",
        "GPSF_CUSTOM_PRODUCT_FIELD_5"
    ],
    "Tax": [
        "GPSF_TAX_DISPLAY",
        "GPSF_TAX_COUNTRY",
        "GPSF_TAX_REGION",
        "GPSF_TAX_SHIPPING"
    ],
    "Shipping": [
        "GPSF_SHIPPING_METHOD",
        "GPSF_RATE_ZONE",
        "GPSF_SHIPPING_COUNTRY",
        "GPSF_SHIPPING_REGION",
        "GPSF_SHIPPING_SERVICE",
        "GPSF_SHIPPING_LABEL"
    ],
    "Images": [
        "GPSF_ALTERNATE_IMAGE_URL",
        "GPSF_IMAGE_HANDLER",
        "GPSF_INCLUDE_ADDITIONAL_IMAGES"
    ],
    "Diagnostics": [
        "GPSF_DEBUG",
        "GPSF_DEBUG_MAX_SKIPPED"
    ]
};
    const form = document.querySelector('form[name="configuration"]');
    const modern = form && form.querySelector('.row-hover');
    const rows = Array.from(document.querySelectorAll(modern ? 'form[name="configuration"] .row-hover' : 'tr.dataTableRow, tr.dataTableRowSelected'));
    if (!rows.length) return;
    const entries = rows.map(row => {
        const original = row.querySelector('input[name^="original["],input[name^="orig_cfg_"]');
        const match = modern ? (original?.name || '').match(/cfg_(\d+)/) : (row.getAttribute('onclick') || '').match(/cID=(\d+)/);
        const key = match && keys[match[1]];
        const topic = Object.keys(groups).find(name => groups[name].includes(key)) || 'Other';
        const title = row.cells ? row.cells[0] : row.firstElementChild;
        const label = title.querySelector('strong') || title;
        const text = label.textContent.trim().replace(/^\d+\.\s+[^:]+:\s*/, '').replace(/^\d+\.\d+\s+/, '');
        const help = modern && row.querySelector('.bg-info');
        return {row, topic, label, text, help, id:match && match[1], search:[topic, key, text, help ? help.textContent : ''].join(' ').toLowerCase()};
    });
    if (!entries.some(e => e.topic === 'Essentials')) return;
    const host = modern ? form : rows[0].closest('table');
    const bar = document.createElement('div');
    bar.id = 'mfb-tools';
    bar.innerHTML = '<div class="mfb-search"><input type="search" class="form-control" aria-label="Search all settings" placeholder="Search all settings, e.g. weight or product type"><button type="button">Clear</button><span class="mfb-count" role="status"></span></div><nav aria-label="Feed settings"></nav>';
    host.before(bar);
    host.insertAdjacentHTML('afterend', '<div class="gpsf-support"><img alt="PRO-Webs" width="192" src="<?= DIR_WS_CATALOG ?>zc_plugins/MerchantFeedBuilder/<?= basename(dirname(__DIR__, 3)) ?>/admin/images/gpsf-pro-webs.webp"><a href="https://pro-webs.net/zen-cart-support-helpdesk.php" target="_blank" rel="noopener">PRO-Webs support</a></div>');
    const heading = document.querySelector('h1');
    if (heading) heading.textContent = 'PRO-Webs Merchant Feed Builder';
    if (modern) {
        form.classList.add('mfb-settings');
        form.querySelector('.row.bg-primary')?.classList.add('mfb-hidden');
    }
    entries.forEach(({row,label,text,help}) => {
        if (text) label.textContent = text.charAt(0).toUpperCase()+text.slice(1);
        if (!modern) return;
        if (row.nextElementSibling?.tagName === 'HR') row.nextElementSibling.classList.add('mfb-hidden');
        if (help && help.textContent.trim() && !help.querySelector('button,input,select,textarea')) {
            const d = document.createElement('details');
            d.innerHTML = '<summary>Help</summary>';
            while (help.firstChild) d.appendChild(help.firstChild);
            help.appendChild(d);
        }
    });
    const search = bar.querySelector('input'), nav = bar.querySelector('nav');
    const selected = new URLSearchParams(location.search).get('cID');
    let topic = entries.find(e => selected && e.id === selected)?.topic || 'Essentials';
    function show() {
        const terms = search.value.trim().toLowerCase().split(/\s+/);
        let count = 0;
        entries.forEach(e => {
            const visible = terms[0] ? terms.every(t => e.search.includes(t)) : topic === 'All settings' || e.topic === topic;
            e.row.classList.toggle('mfb-hidden', !visible);
            if (visible) count++;
        });
        nav.querySelectorAll('button').forEach(b => b.setAttribute('aria-pressed', String(!terms[0] && b.textContent === topic)));
        bar.querySelector('.mfb-count').textContent = count ? count+' of '+entries.length+' settings' : 'No matching settings';
    }
    [...Object.keys(groups),'Other','All settings'].forEach(name => {
        if (name !== 'All settings' && !entries.some(e => e.topic === name)) return;
        const b=document.createElement('button');
        b.type='button'; b.textContent=name;
        b.onclick=()=>{topic=name;search.value='';show();};
        nav.appendChild(b);
    });
    search.oninput=show;
    bar.querySelector('button').onclick=()=>{search.value='';show();search.focus();};
    if (modern) form.addEventListener('invalid',()=>{topic='All settings';search.value='';show();},true);
    show();
});
</script>
<?php unset($gpsfNavKeys, $gpsfNavRow, $gpsfNavRows);
