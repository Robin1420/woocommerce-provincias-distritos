<?php
if (!defined('ABSPATH')) {
    exit;
}

class WC_Provincias_Distritos {
    private static $instance = null;
    private $option_name = 'wc_provincias_distritos_relaciones';

    public static function instance() {
        if (is_null(self::$instance)) {
            self::$instance = new self();
        }
        return self::$instance;
    }

    public function __construct() {
        // Admin
        add_action('admin_menu', array($this, 'add_admin_menu'));
        add_action('admin_enqueue_scripts', array($this, 'enqueue_admin_scripts'));
        
        // Frontend
        add_action('wp_enqueue_scripts', array($this, 'enqueue_frontend_scripts'));
        add_action('wp_ajax_get_distritos_por_provincia', array($this, 'get_distritos_por_provincia'));
        add_action('wp_ajax_nopriv_get_distritos_por_provincia', array($this, 'get_distritos_por_provincia'));
        
        // AJAX para guardado automático
        add_action('wp_ajax_guardar_relaciones_ajax', array($this, 'guardar_relaciones_ajax'));
        
        // Filtros para los campos del checkout
        add_filter('woocommerce_checkout_fields', array($this, 'modificar_campos_checkout'));
    }

    // ==================== ADMIN ====================
    
    public function add_admin_menu() {
        add_submenu_page(
            'woocommerce',
            'Relación Provincias - Distritos',
            'Provincias y Distritos',
            'manage_woocommerce',
            'wc-provincias-distritos',
            array($this, 'mostrar_pagina_configuracion')
        );
    }

    public function enqueue_admin_scripts($hook) {
        if ('woocommerce_page_wc-provincias-distritos' !== $hook) {
            return;
        }

        wp_enqueue_style(
            'wc-provincias-distritos-admin',
            WC_PROVINCIAS_DISTRITOS_PLUGIN_URL . 'assets/css/admin.css',
            array(),
            WC_PROVINCIAS_DISTRITOS_VERSION . '.' . time()
        );

        wp_enqueue_script(
            'wc-provincias-distritos-admin',
            WC_PROVINCIAS_DISTRITOS_PLUGIN_URL . 'assets/js/admin.js',
            array('jquery', 'select2'),
            WC_PROVINCIAS_DISTRITOS_VERSION . '.' . time(),
            true
        );

        // Enqueue Select2
        wp_enqueue_script('select2');
        wp_enqueue_style('select2');

        // Obtener datos de provincias y distritos
        $provincias = $this->get_provincias();
        $distritos = $this->get_todos_los_distritos();
        $relaciones = $this->get_relaciones_guardadas();

        // Debug: mostrar datos que se envían al frontend
        error_log('WC Provincias Distritos - Datos enviados al frontend:');
        error_log('Provincias: ' . print_r($provincias, true));
        error_log('Distritos: ' . print_r($distritos, true));
        error_log('Relaciones: ' . print_r($relaciones, true));
        error_log('Has data: ' . (!empty($provincias) && !empty($distritos) ? 'true' : 'false'));

        wp_localize_script('wc-provincias-distritos-admin', 'wcProvinciasDistritos', array(
            'provincias' => $provincias,
            'distritos' => $distritos,
            'relaciones' => $relaciones,
            'nonce' => wp_create_nonce('wc-provincias-distritos-nonce'),
            'has_data' => !empty($provincias) && !empty($distritos),
            'ajax_url' => admin_url('admin-ajax.php')
        ));
    }

    public function mostrar_pagina_configuracion() {
        if (!current_user_can('manage_woocommerce')) {
            return;
        }

        if (isset($_POST['guardar_relaciones']) && check_admin_referer('guardar_relaciones', 'wc_provincias_distritos_nonce')) {
            $this->guardar_relaciones();
        }

        // Mostrar mensaje de éxito si se guardó correctamente
        if (isset($_GET['saved']) && $_GET['saved'] == '1') {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-success is-dismissible"><p>✅ Relaciones guardadas correctamente.</p></div>';
            });
        }

        include WC_PROVINCIAS_DISTRITOS_PLUGIN_DIR . 'admin/view/html-admin-page.php';
    }

    private function guardar_relaciones() {
        // Debug: mostrar datos recibidos
        error_log('WC Provincias Distritos - Datos POST recibidos: ' . print_r($_POST, true));
        
        if (!isset($_POST['relaciones']) || !is_array($_POST['relaciones'])) {
            error_log('WC Provincias Distritos - No se recibieron datos de relaciones');
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>❌ No se recibieron datos para guardar.</p></div>';
            });
            return;
        }

        $relaciones = array();
        $relaciones_recibidas = $_POST['relaciones'];
        
        error_log('WC Provincias Distritos - Relaciones recibidas: ' . print_r($relaciones_recibidas, true));

        foreach ($relaciones_recibidas as $provincia => $distritos) {
            $provincia_limpia = sanitize_text_field($provincia);
            if (is_array($distritos)) {
                // Filtrar valores vacíos y sanitizar
                $distritos_limpios = array_filter(array_map('sanitize_text_field', $distritos), function($distrito) {
                    return !empty($distrito);
                });
                $relaciones[$provincia_limpia] = array_values($distritos_limpios);
                error_log("WC Provincias Distritos - Provincia {$provincia_limpia}: " . count($distritos_limpios) . " distritos");
            } else {
                $relaciones[$provincia_limpia] = array();
                error_log("WC Provincias Distritos - Provincia {$provincia_limpia}: sin distritos");
            }
        }

        error_log('WC Provincias Distritos - Relaciones procesadas: ' . print_r($relaciones, true));
        
        $resultado = update_option($this->option_name, $relaciones);
        error_log('WC Provincias Distritos - Resultado de update_option: ' . ($resultado ? 'true' : 'false'));
        
        if ($resultado !== false) {
            // Redirigir a la misma página para forzar la recarga de datos
            wp_redirect(add_query_arg(array(
                'page' => 'wc-provincias-distritos',
                'saved' => '1'
            ), admin_url('admin.php')));
            exit;
        } else {
            add_action('admin_notices', function() {
                echo '<div class="notice notice-error"><p>❌ Error al guardar las relaciones.</p></div>';
            });
        }
    }


    // ==================== FRONTEND ====================

    public function enqueue_frontend_scripts() {
        if (!is_checkout()) {
            return;
        }

        wp_enqueue_script(
            'wc-provincias-distritos-frontend',
            WC_PROVINCIAS_DISTRITOS_PLUGIN_URL . 'assets/js/frontend.js',
            array('jquery'),
            WC_PROVINCIAS_DISTRITOS_VERSION,
            true
        );

        wp_localize_script('wc-provincias-distritos-frontend', 'wcProvinciasDistritosFrontend', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('wc-provincias-distritos-frontend-nonce')
        ));
    }

    public function get_distritos_por_provincia() {
        check_ajax_referer('wc-provincias-distritos-frontend-nonce', 'nonce');

        $provincia = isset($_POST['provincia']) ? sanitize_text_field($_POST['provincia']) : '';
        $distritos = $this->get_distritos_para_provincia($provincia);

        wp_send_json_success($distritos);
    }

    public function guardar_relaciones_ajax() {
        check_ajax_referer('wc-provincias-distritos-nonce', 'nonce');

        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error('No tienes permisos para realizar esta acción');
            return;
        }

        if (!isset($_POST['relaciones']) || !is_array($_POST['relaciones'])) {
            wp_send_json_error('No se recibieron datos de relaciones');
            return;
        }

        $relaciones = array();
        $relaciones_recibidas = $_POST['relaciones'];

        foreach ($relaciones_recibidas as $provincia => $distritos) {
            $provincia_limpia = sanitize_text_field($provincia);
            if (is_array($distritos)) {
                // Filtrar valores vacíos y sanitizar
                $distritos_limpios = array_filter(array_map('sanitize_text_field', $distritos), function($distrito) {
                    return !empty($distrito);
                });
                $relaciones[$provincia_limpia] = array_values($distritos_limpios);
            } else {
                $relaciones[$provincia_limpia] = array();
            }
        }

        $resultado = update_option($this->option_name, $relaciones);
        
        if ($resultado !== false) {
            wp_send_json_success('Relaciones guardadas correctamente');
        } else {
            wp_send_json_error('Error al guardar las relaciones');
        }
    }

    public function modificar_campos_checkout($fields) {
        if (isset($fields['billing']['billing_provincia'])) {
            $fields['billing']['billing_provincia']['class'][] = 'actualizar-distritos';
        }

        if (isset($fields['billing']['billing_distrito'])) {
            $fields['billing']['billing_distrito']['class'][] = 'distrito-select';
        }

        return $fields;
    }

    // ==================== HELPERS ====================

    private function get_provincias() {
        // Intentar obtener de WooCommerce Checkout Field Editor
        $fields = get_option('wc_fields_billing', array());
        if (isset($fields['billing_provincia']['options']) && !empty($fields['billing_provincia']['options'])) {
            return $fields['billing_provincia']['options'];
        }

        // Alternativa: intentar obtener de otros plugins comunes
        $alt_fields = get_option('woocommerce_checkout_fields', array());
        if (isset($alt_fields['billing']['billing_provincia']['options']) && !empty($alt_fields['billing']['billing_provincia']['options'])) {
            return $alt_fields['billing']['billing_provincia']['options'];
        }

        // Datos de prueba para desarrollo
        return array(
            'LIMA' => 'LIMA',
            'AMAZONAS' => 'AMAZONAS',
            'ÁNCASH' => 'ÁNCASH',
            'APURMAC' => 'APURMAC',
            'AREQUIPA' => 'AREQUIPA',
            'AYACUCHO' => 'AYACUCHO',
            'CAJAMARCA' => 'CAJAMARCA',
            'CUSCO' => 'CUSCO',
            'HUANCAVELICA' => 'HUANCAVELICA',
            'HUÁNUCO' => 'HUÁNUCO',
            'ICA' => 'ICA',
            'JUNÍN' => 'JUNÍN',
            'LA LIBERTAD' => 'LA LIBERTAD',
            'LAMBAYEQUE' => 'LAMBAYEQUE',
            'LORETO' => 'LORETO',
            'MADRE DE DIOS' => 'MADRE DE DIOS',
            'MOQUEGUA' => 'MOQUEGUA',
            'PASCO' => 'PASCO',
            'PIURA' => 'PIURA',
            'PUNO' => 'PUNO',
            'SAN MARTÍN' => 'SAN MARTÍN',
            'TACNA' => 'TACNA',
            'TUMBES' => 'TUMBES',
            'UCAYALI' => 'UCAYALI'
        );
    }

    private function get_todos_los_distritos() {
        // Intentar obtener de WooCommerce Checkout Field Editor
        $fields = get_option('wc_fields_billing', array());
        if (isset($fields['billing_distrito']['options']) && !empty($fields['billing_distrito']['options'])) {
            return $fields['billing_distrito']['options'];
        }

        // Alternativa: intentar obtener de otros plugins comunes
        $alt_fields = get_option('woocommerce_checkout_fields', array());
        if (isset($alt_fields['billing']['billing_distrito']['options']) && !empty($alt_fields['billing']['billing_distrito']['options'])) {
            return $alt_fields['billing']['billing_distrito']['options'];
        }

        // Datos de prueba para desarrollo
        return array(
            'LIMA' => 'LIMA',
            '3 DE DICIEMBRE' => '3 DE DICIEMBRE',
            'ABANCAY' => 'ABANCAY',
            'ABELARDO PARDO LEZAMETA' => 'ABELARDO PARDO LEZAMETA',
            'ACOBAMBILLA' => 'ACOBAMBILLA',
            'ACOS VINCHOS' => 'ACOS VINCHOS',
            'ACHOMA' => 'ACHOMA',
            'ACOCHACA' => 'ACOCHACA',
            'MIRAFLORES' => 'MIRAFLORES',
            'SAN ISIDRO' => 'SAN ISIDRO',
            'BARRANCO' => 'BARRANCO',
            'SURCO' => 'SURCO',
            'LA MOLINA' => 'LA MOLINA',
            'CENTRO DE LIMA' => 'CENTRO DE LIMA',
            'CALLAO' => 'CALLAO',
            'VENTANILLA' => 'VENTANILLA',
            'BELLAVISTA' => 'BELLAVISTA',
            'CARMEN DE LA LEGUA' => 'CARMEN DE LA LEGUA',
            'CHORRILLOS' => 'CHORRILLOS',
            'JESÚS MARÍA' => 'JESÚS MARÍA',
            'LINCE' => 'LINCE',
            'MAGDALENA' => 'MAGDALENA',
            'PUEBLO LIBRE' => 'PUEBLO LIBRE',
            'SAN MIGUEL' => 'SAN MIGUEL',
            'SANTA ANITA' => 'SANTA ANITA',
            'ATE' => 'ATE',
            'CHACLACAYO' => 'CHACLACAYO',
            'CIENEGUILLA' => 'CIENEGUILLA',
            'EL AGUSTINO' => 'EL AGUSTINO',
            'INDEPENDENCIA' => 'INDEPENDENCIA',
            'LURIGANCHO' => 'LURIGANCHO',
            'LURÍN' => 'LURÍN',
            'PACHACAMAC' => 'PACHACAMAC',
            'PUCUSANA' => 'PUCUSANA',
            'PUNTA HERMOSA' => 'PUNTA HERMOSA',
            'PUNTA NEGRA' => 'PUNTA NEGRA',
            'RÍMAC' => 'RÍMAC',
            'SAN BARTOLO' => 'SAN BARTOLO',
            'SAN JUAN DE LURIGANCHO' => 'SAN JUAN DE LURIGANCHO',
            'SAN JUAN DE MIRAFLORES' => 'SAN JUAN DE MIRAFLORES',
            'SAN LUIS' => 'SAN LUIS',
            'SANTA MARÍA DEL MAR' => 'SANTA MARÍA DEL MAR',
            'SANTA ROSA' => 'SANTA ROSA',
            'SANTIAGO DE SURCO' => 'SANTIAGO DE SURCO',
            'VILLA EL SALVADOR' => 'VILLA EL SALVADOR',
            'VILLA MARÍA DEL TRIUNFO' => 'VILLA MARÍA DEL TRIUNFO'
        );
    }

    private function get_relaciones_guardadas() {
        return get_option($this->option_name, array());
    }

    private function get_distritos_para_provincia($provincia) {
        $relaciones = $this->get_relaciones_guardadas();
        $todos_los_distritos = $this->get_todos_los_distritos();
        $distritos_filtrados = array('' => 'Seleccione un distrito');

        if (isset($relaciones[$provincia])) {
            foreach ($relaciones[$provincia] as $distrito) {
                if (isset($todos_los_distritos[$distrito])) {
                    $distritos_filtrados[$distrito] = $todos_los_distritos[$distrito];
                }
            }
        }

        return $distritos_filtrados;
    }

    // Obtener distritos disponibles para una provincia (excluyendo los ya asignados a otras)
    private function get_distritos_disponibles_para_provincia($provincia_id) {
        $todos_los_distritos = $this->get_todos_los_distritos();
        $relaciones = $this->get_relaciones_guardadas();
        $distritos_ocupados = array();
        
        // Obtener todos los distritos ya asignados a otras provincias
        foreach ($relaciones as $prov_id => $distritos_asignados) {
            if ($prov_id !== $provincia_id) {
                $distritos_ocupados = array_merge($distritos_ocupados, $distritos_asignados);
            }
        }
        
        // Filtrar distritos disponibles
        $distritos_disponibles = array();
        foreach ($todos_los_distritos as $distrito_id => $distrito_nombre) {
            if ($distrito_id === '') continue; // Saltar opción vacía
            
            if (!in_array($distrito_id, $distritos_ocupados)) {
                $distritos_disponibles[$distrito_id] = $distrito_nombre;
            }
        }
        
        return $distritos_disponibles;
    }
}