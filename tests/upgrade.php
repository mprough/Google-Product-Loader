<?php
// Run only on the disposable CI database.
if (getenv('GITHUB_ACTIONS') !== 'true') exit(1);
define('IS_ADMIN_FLAG', true);
define('TABLE_CONFIGURATION', 'mfb_config');
define('TABLE_CONFIGURATION_GROUP', 'mfb_groups');
define('TABLE_PRODUCTS', 'mfb_products');
$_SESSION['admin_id'] = 1;
function zen_register_admin_page(...$args) {}
function zen_record_admin_activity(...$args) {}
class FixtureDatabase {
    public $pdo;
    function Execute($sql) {
        $stmt=$this->pdo->query($sql);
        $row=$stmt->columnCount() ? $stmt->fetch(PDO::FETCH_ASSOC) : false;
        return (object)['EOF'=>!$row, 'fields'=>$row ?: []];
    }
    function Insert_ID() {return $this->pdo->lastInsertId();}
    function bindVars($sql,$key,$value,$type) {
        return str_replace($key, $type==='integer' ? (string)(int)$value : $this->pdo->quote($value), $sql);
    }
    function field_exists($table,$field) {return !$this->Execute("SHOW COLUMNS FROM $table LIKE '$field'")->EOF;}
}
$db=$sniffer=new FixtureDatabase();
$pdo=$db->pdo=new PDO('mysql:host=127.0.0.1;dbname=mfb_test;charset=utf8mb4','root','fixture',[PDO::ATTR_ERRMODE=>PDO::ERRMODE_EXCEPTION]);
function snapshot($pdo) {
    return $pdo->query("SELECT configuration_id, configuration_group_id, configuration_key, configuration_value FROM mfb_config WHERE configuration_key <> 'RHS_GPSF_VERSION' ORDER BY configuration_id")->fetchAll(PDO::FETCH_ASSOC);
}
if ($argv[1]==='previous') {
    $pdo->exec("CREATE TABLE mfb_groups (configuration_group_id INT PRIMARY KEY AUTO_INCREMENT,configuration_group_title VARCHAR(180),configuration_group_description TEXT,sort_order INT,visible INT)");
    $pdo->exec("CREATE TABLE mfb_config (configuration_id INT PRIMARY KEY AUTO_INCREMENT,configuration_title TEXT,configuration_key VARCHAR(160) UNIQUE,configuration_value TEXT,configuration_description TEXT,configuration_group_id INT,sort_order INT,date_added DATETIME,use_function TEXT,set_function TEXT,last_modified DATETIME)");
    $pdo->exec("CREATE TABLE mfb_products (products_id INT PRIMARY KEY)");
    require '/tmp/mfb-previous.php';
    $pdo->exec("UPDATE mfb_config SET configuration_value='fixture-key' WHERE configuration_key='GPSF_ACCESS_KEY'");
    $pdo->exec("UPDATE mfb_config SET configuration_value='Toys & Games > Toys' WHERE configuration_key='GPSF_DEFAULT_PRODUCT_TYPE'");
    $pdo->exec("UPDATE mfb_config SET configuration_value='feed/test/' WHERE configuration_key='GPSF_DIRECTORY'");
} else {
    $before=snapshot($pdo);
    foreach ($before as $setting) define($setting['configuration_key'],$setting['configuration_value']);
    define('RHS_GPSF_VERSION', $pdo->query("SELECT configuration_value FROM mfb_config WHERE configuration_key='RHS_GPSF_VERSION'")->fetchColumn());
    if (RHS_GPSF_VERSION!=='1.0.18' || count($before)!==64) throw new RuntimeException('Unexpected old install: '.count($before));
    require dirname(__DIR__).'/YOUR_ADMIN/includes/init_includes/init_gpsf_admin.php';
    if (snapshot($pdo)!==$before || $pdo->query("SELECT COUNT(*) FROM mfb_groups")->fetchColumn()!=1 ||
        $pdo->query("SELECT configuration_value FROM mfb_config WHERE configuration_key='RHS_GPSF_VERSION'")->fetchColumn()!=='1.0.19') throw new RuntimeException('Migration failed');
    echo "All settings and IDs retained.\n";
}
