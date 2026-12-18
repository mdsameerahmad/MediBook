<?php
if (PHP_SAPI !== 'cli') exit;
chdir(dirname(__DIR__));
if (!file_exists('wordpress/wp-config.php')) {
    $pass = trim(file_get_contents('.local/root.txt'));
    try {
        $db = new mysqli('127.0.0.1','root',$pass,'',3318);
    } catch (mysqli_sql_exception $e) {
        $db = new mysqli('127.0.0.1','root','','',3318);
        if (realpath($db->query('SELECT @@datadir')->fetch_row()[0]) !== realpath('.local/db')) exit(1);
        $db->query("ALTER USER CURRENT_USER() IDENTIFIED BY '$pass'");
    }
    $secret = bin2hex(random_bytes(24));
    $db->query("CREATE DATABASE medibook_db CHARACTER SET utf8mb4");
    $db->query("CREATE USER 'medibook'@'localhost' IDENTIFIED BY '$secret'");
    $db->query("GRANT ALL ON medibook_db.* TO 'medibook'@'localhost'");
    $config = "<?php\n";
    $settings = ['DB_NAME'=>'medibook_db','DB_USER'=>'medibook','DB_PASSWORD'=>$secret,'DB_HOST'=>'127.0.0.1:3318','DB_CHARSET'=>'utf8mb4','WP_ENVIRONMENT_TYPE'=>'local'];
    foreach (['AUTH','SECURE_AUTH','LOGGED_IN','NONCE'] as $key) {
        foreach (['_KEY','_SALT'] as $type) $settings[$key.$type] = bin2hex(random_bytes(48));
    }
    foreach ($settings as $key=>$value) $config .= "define('$key','$value');\n";
    file_put_contents('wordpress/wp-config.php',$config . <<<'CONFIG'
define('DISABLE_WP_CRON',true);
define('WP_DEBUG',true);
define('WP_DEBUG_DISPLAY',false);
define('WP_DEBUG_LOG',dirname(__DIR__).'/.local/debug.log');
$table_prefix = 'wp_';
require __DIR__.'/wp-settings.php';
CONFIG);
}
$_SERVER['HTTP_HOST']='127.0.0.1:8088';
$_SERVER['REQUEST_URI']='/';
$_SERVER['SERVER_PROTOCOL']='HTTP/1.1';
define('WP_INSTALLING',true);
require 'wordpress/wp-load.php';
require_once ABSPATH.'wp-admin/includes/upgrade.php';
if (!is_blog_installed()) {
    $pw = wp_generate_password(24,false);
    file_put_contents(dirname(__DIR__).'/.local/admin.txt',"clinicadmin\n".$pw);
    wp_install('MediBook','clinicadmin','admin@medibook.example',false,'',$pw);
    foreach (['sample-page'=>'page','hello-world'=>'post'] as $slug=>$type) {
        $sample=get_page_by_path($slug,OBJECT,$type);
        if ($sample) wp_update_post(['ID'=>$sample->ID,'post_status'=>'draft']);
    }
}
wp_installing(false);
wp_set_current_user(1);
require_once ABSPATH.'wp-admin/includes/plugin.php';
if (!is_plugin_active('elementor/elementor.php')) {
    $result = activate_plugin('elementor/elementor.php');
    if (is_wp_error($result)) throw new Exception($result->get_error_message());
    update_option('elementor_disable_color_schemes','yes');
    update_option('elementor_disable_typography_schemes','yes');
    update_option('elementor_onboarded',true);
    update_option('timezone_string','Asia/Kolkata');
    update_option('permalink_structure','/%postname%/');
}
echo get_bloginfo('version').' '.DB_NAME.' '.get_option('elementor_version').PHP_EOL;
if (file_exists(__DIR__.'/pages.php')) require __DIR__.'/pages.php';
