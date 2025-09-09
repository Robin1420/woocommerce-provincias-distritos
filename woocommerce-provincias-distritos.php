<?php
/**
 * Plugin Name: WooCommerce Provincias y Distritos
 * Description: Filtra distritos según la provincia seleccionada en el checkout
 * Version: 1.0.0
 * Author: Robinzon Sanchez
 * Requires at least: 5.0
 * WC requires at least: 4.0
 * Tested up to: 6.0
 * Text Domain: wc-provincias-distritos
 */

if (!defined('ABSPATH')) {
    exit; // Exit if accessed directly
}

// Definir constantes
define('WC_PROVINCIAS_DISTRITOS_VERSION', '1.0.0');
define('WC_PROVINCIAS_DISTRITOS_PLUGIN_FILE', __FILE__);
define('WC_PROVINCIAS_DISTRITOS_PLUGIN_URL', plugin_dir_url(__FILE__));
define('WC_PROVINCIAS_DISTRITOS_PLUGIN_DIR', plugin_dir_path(__FILE__));

// Verificar si WooCommerce está activo
if (!in_array('woocommerce/woocommerce.php', apply_filters('active_plugins', get_option('active_plugins')))) {
    add_action('admin_notices', function() {
        ?>
        <div class="notice notice-error">
            <p>WooCommerce Provincias y Distritos requiere que WooCommerce esté instalado y activado.</p>
        </div>
        <?php
    });
    return;
}

// Cargar la clase principal
if (!class_exists('WC_Provincias_Distritos')) {
    require_once WC_PROVINCIAS_DISTRITOS_PLUGIN_DIR . 'includes/class-wc-provincias-distritos.php';
}

// Inicializar el plugin
function wc_provincias_distritos_init() {
    return WC_Provincias_Distritos::instance();
}

// Iniciar
add_action('plugins_loaded', 'wc_provincias_distritos_init');