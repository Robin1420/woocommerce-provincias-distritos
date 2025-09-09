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
        
        // AJAX para recargar desde Excel
        add_action('wp_ajax_recargar_desde_excel', array($this, 'recargar_desde_excel_ajax'));
        
        // AJAX para procesar carga de Excel
        add_action('wp_ajax_procesar_excel_upload', array($this, 'procesar_excel_upload_ajax'));
        
        // AJAX para limpiar todas las relaciones
        add_action('wp_ajax_limpiar_todas_las_relaciones', array($this, 'limpiar_todas_las_relaciones_ajax'));
        
        // Cargar relaciones automáticamente desde Excel (deshabilitado temporalmente)
        // add_action('admin_menu', array($this, 'cargar_relaciones_desde_excel'), 20);
        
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

    // Obtener distritos disponibles para una provincia (permitir distritos asignados a otras provincias)
    private function get_distritos_disponibles_para_provincia($provincia_id) {
        // Ahora se permiten todos los distritos, incluso los ya asignados a otras provincias
        $todos_los_distritos = $this->get_todos_los_distritos();
        
        // Filtrar solo la opción vacía
        $distritos_disponibles = array();
        foreach ($todos_los_distritos as $distrito_id => $distrito_nombre) {
            if ($distrito_id === '') continue; // Saltar opción vacía
            $distritos_disponibles[$distrito_id] = $distrito_nombre;
        }
        
        return $distritos_disponibles;
    }
    
    // ==================== AJAX PARA RECARGAR DESDE EXCEL ====================
    
    public function recargar_desde_excel_ajax() {
        // Verificar nonce
        check_ajax_referer('wc-provincias-distritos-nonce', 'nonce');
        
        // Verificar permisos
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error('No tienes permisos para realizar esta acción');
            return;
        }
        
        // Resetear la bandera de carga para forzar recarga
        delete_option('wc_provincias_distritos_excel_cargado');
        
        // Ruta del archivo Excel
        $archivo_excel = WC_PROVINCIAS_DISTRITOS_PLUGIN_DIR . 'Relacion.xlsx';
        
        // Verificar si el archivo existe
        if (!file_exists($archivo_excel)) {
            wp_send_json_error('Archivo Relacion.xlsx no encontrado en la raíz del plugin');
            return;
        }
        
        // Procesar el archivo Excel
        $resultado = $this->procesar_archivo_excel_simple($archivo_excel);
        
        if ($resultado['success']) {
            // Marcar como cargado
            update_option('wc_provincias_distritos_excel_cargado', true);
            
            wp_send_json_success(array(
                'mensaje' => $resultado['mensaje'],
                'estadisticas' => $resultado['estadisticas']
            ));
        } else {
            wp_send_json_error($resultado['mensaje']);
        }
    }
    
    // ==================== CARGA AUTOMÁTICA DESDE EXCEL ====================
    
    public function cargar_relaciones_desde_excel() {
        // Solo ejecutar en la página de administración del plugin
        if (!isset($_GET['page']) || $_GET['page'] !== 'wc-provincias-distritos') {
            return;
        }
        
        // Verificar si ya se cargaron las relaciones
        $relaciones_cargadas = get_option('wc_provincias_distritos_excel_cargado', false);
        if ($relaciones_cargadas) {
            return;
        }
        
        // Ruta del archivo Excel
        $archivo_excel = WC_PROVINCIAS_DISTRITOS_PLUGIN_DIR . 'Relacion.xlsx';
        
        // Verificar si el archivo existe
        if (!file_exists($archivo_excel)) {
            error_log('WC Provincias Distritos: Archivo Relacion.xlsx no encontrado en la raíz del plugin');
            add_action('admin_notices', function() {
                echo '<div class="notice notice-warning is-dismissible">';
                echo '<p><strong>⚠️ Archivo Relacion.xlsx no encontrado</strong></p>';
                echo '<p>Coloca el archivo Relacion.xlsx en la raíz del plugin para cargar las relaciones automáticamente.</p>';
                echo '</div>';
            });
            return;
        }
        
        try {
            // Procesar el archivo Excel
            $resultado = $this->procesar_archivo_excel_simple($archivo_excel);
            
            if ($resultado['success']) {
                // Marcar como cargado
                update_option('wc_provincias_distritos_excel_cargado', true);
                
                // Mostrar mensaje de éxito
                add_action('admin_notices', function() use ($resultado) {
                    echo '<div class="notice notice-success is-dismissible">';
                    echo '<p><strong>✅ Relaciones cargadas automáticamente desde Relacion.xlsx</strong></p>';
                    echo '<p>📊 ' . $resultado['mensaje'] . '</p>';
                    echo '</div>';
                });
            } else {
                // Mostrar mensaje de error
                add_action('admin_notices', function() use ($resultado) {
                    echo '<div class="notice notice-error is-dismissible">';
                    echo '<p><strong>❌ Error al cargar Relacion.xlsx</strong></p>';
                    echo '<p>' . $resultado['mensaje'] . '</p>';
                    echo '</div>';
                });
            }
        } catch (Exception $e) {
            error_log('WC Provincias Distritos Error: ' . $e->getMessage());
            add_action('admin_notices', function() use ($e) {
                echo '<div class="notice notice-error is-dismissible">';
                echo '<p><strong>❌ Error crítico al procesar Relacion.xlsx</strong></p>';
                echo '<p>Error: ' . $e->getMessage() . '</p>';
                echo '</div>';
            });
        }
    }
    
    private function procesar_archivo_excel_simple($ruta_archivo) {
        try {
            // Verificar que el archivo es legible
            if (!is_readable($ruta_archivo)) {
                return array(
                    'success' => false,
                    'mensaje' => 'El archivo Relacion.xlsx no es legible. Verifica los permisos del archivo.'
                );
            }
            
            // Usar SimpleXLSX para leer el archivo Excel
            if (!class_exists('SimpleXLSX')) {
                // Incluir SimpleXLSX si no está disponible
                $simplexlsx_path = WC_PROVINCIAS_DISTRITOS_PLUGIN_DIR . 'includes/simplexlsx.class.php';
                if (file_exists($simplexlsx_path)) {
                    require_once $simplexlsx_path;
                } else {
                    return array(
                        'success' => false,
                        'mensaje' => 'La librería SimpleXLSX no está disponible. Verifica que el archivo simplexlsx.class.php existe en la carpeta includes/.'
                    );
                }
            }
            
            // Verificar que la clase se cargó correctamente
            if (!class_exists('SimpleXLSX')) {
                return array(
                    'success' => false,
                    'mensaje' => 'Error al cargar la librería SimpleXLSX.'
                );
            }
            
            $xlsx = SimpleXLSX::parse($ruta_archivo);
            if (!$xlsx) {
                return array(
                    'success' => false,
                    'mensaje' => 'No se pudo leer el archivo Excel. Verifica que el archivo no esté corrupto.'
                );
            }
            
            $datos = $xlsx->rows();
            if (empty($datos) || count($datos) < 2) {
                return array(
                    'success' => false,
                    'mensaje' => 'El archivo Excel no contiene datos válidos. Debe tener al menos 2 filas.'
                );
            }
            
            return $this->procesar_datos_excel($datos);
            
        } catch (Exception $e) {
            error_log('Error procesando Excel: ' . $e->getMessage());
            return array(
                'success' => false,
                'mensaje' => 'Error al procesar el archivo Excel: ' . $e->getMessage()
            );
        }
    }
    
    private function leer_excel_manual($ruta_archivo) {
        // Método alternativo para leer Excel sin librerías externas
        // Esto es una implementación básica que puede no funcionar con todos los archivos Excel
        
        try {
            // Intentar leer como CSV si el archivo es compatible
            $contenido = file_get_contents($ruta_archivo);
            if ($contenido === false) {
                return array(
                    'success' => false,
                    'mensaje' => 'No se pudo leer el archivo Excel.'
                );
            }
            
            // Para archivos .xlsx, necesitamos una librería más robusta
            // Por ahora, retornamos un error indicando que se necesita SimpleXLSX
            return array(
                'success' => false,
                'mensaje' => 'Se requiere la librería SimpleXLSX para leer archivos Excel. Descarga simplexlsx.class.php y colócalo en la carpeta includes/'
            );
            
        } catch (Exception $e) {
            return array(
                'success' => false,
                'mensaje' => 'Error al leer el archivo: ' . $e->getMessage()
            );
        }
    }
    
    private function procesar_datos_excel($datos) {
        // Obtener provincias y distritos existentes
        $provincias_existentes = $this->get_provincias();
        $distritos_existentes = $this->get_todos_los_distritos();
        $relaciones_actuales = $this->get_relaciones_guardadas();
        
        $relaciones_nuevas = $relaciones_actuales;
        $estadisticas = array(
            'total_filas' => 0,
            'filas_procesadas' => 0,
            'filas_omitidas' => 0,
            'provincias_agregadas' => 0,
            'distritos_agregados' => 0,
            'errores' => array()
        );
        
        // Procesar cada fila (empezar desde la fila 2 para omitir encabezados)
        for ($i = 1; $i < count($datos); $i++) {
            $fila = $datos[$i];
            $estadisticas['total_filas']++;
            
            // Verificar que la fila tiene al menos 2 columnas
            if (count($fila) < 2) {
                $estadisticas['errores'][] = "Fila " . ($i + 1) . ": Faltan columnas (debe tener provincia y distrito)";
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            $provincia = trim($fila[0]);
            $distrito = trim($fila[1]);
            
            // Saltar filas vacías
            if (empty($provincia) && empty($distrito)) {
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            // Validar que ambas columnas tengan datos
            if (empty($provincia) || empty($distrito)) {
                $estadisticas['errores'][] = "Fila " . ($i + 1) . ": Faltan datos en provincia o distrito";
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            // Buscar la provincia existente
            $provincia_id = $this->buscar_provincia_por_nombre($provincia, $provincias_existentes);
            if (!$provincia_id) {
                $estadisticas['errores'][] = "Fila " . ($i + 1) . ": Provincia '$provincia' no encontrada en el sistema";
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            // Buscar el distrito existente
            $distrito_id = $this->buscar_distrito_por_nombre($distrito, $distritos_existentes);
            if (!$distrito_id) {
                $estadisticas['errores'][] = "Fila " . ($i + 1) . ": Distrito '$distrito' no encontrado en el sistema";
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            // Agregar la relación
            if (!isset($relaciones_nuevas[$provincia_id])) {
                $relaciones_nuevas[$provincia_id] = array();
                $estadisticas['provincias_agregadas']++;
            }
            
            // Verificar si el distrito ya está asignado a esta provincia
            if (!in_array($distrito_id, $relaciones_nuevas[$provincia_id])) {
                $relaciones_nuevas[$provincia_id][] = $distrito_id;
                $estadisticas['distritos_agregados']++;
            }
            
            $estadisticas['filas_procesadas']++;
        }
        
        // Guardar las nuevas relaciones
        $resultado_guardado = update_option($this->option_name, $relaciones_nuevas);
        
        if ($resultado_guardado === false) {
            return array(
                'success' => false,
                'mensaje' => 'Error al guardar las relaciones en la base de datos'
            );
        }
        
        // Generar mensaje de éxito
        $mensaje = "Filas procesadas: {$estadisticas['filas_procesadas']}, ";
        $mensaje .= "Provincias: {$estadisticas['provincias_agregadas']}, ";
        $mensaje .= "Distritos: {$estadisticas['distritos_agregados']}";
        
        if (!empty($estadisticas['errores'])) {
            $mensaje .= " (Errores: " . count($estadisticas['errores']) . ")";
        }
        
        return array(
            'success' => true,
            'mensaje' => $mensaje,
            'estadisticas' => $estadisticas
        );
    }
    
    private function buscar_provincia_por_nombre($nombre_buscado, $provincias_existentes) {
        $nombre_buscado = strtoupper(trim($nombre_buscado));
        
        // Búsqueda exacta
        foreach ($provincias_existentes as $id => $nombre) {
            if (strtoupper(trim($nombre)) === $nombre_buscado) {
                return $id;
            }
        }
        
        // Búsqueda parcial (contiene)
        foreach ($provincias_existentes as $id => $nombre) {
            if (strpos(strtoupper(trim($nombre)), $nombre_buscado) !== false) {
                return $id;
            }
        }
        
        return null;
    }
    
    private function buscar_distrito_por_nombre($nombre_buscado, $distritos_existentes) {
        $nombre_buscado = strtoupper(trim($nombre_buscado));
        
        // Búsqueda exacta
        foreach ($distritos_existentes as $id => $nombre) {
            if (strtoupper(trim($nombre)) === $nombre_buscado) {
                return $id;
            }
        }
        
        // Búsqueda parcial (contiene)
        foreach ($distritos_existentes as $id => $nombre) {
            if (strpos(strtoupper(trim($nombre)), $nombre_buscado) !== false) {
                return $id;
            }
        }
        
        return null;
    }
    
    // ==================== AJAX PARA PROCESAR CARGA DE EXCEL ====================
    
    public function procesar_excel_upload_ajax() {
        // Aumentar límites de memoria y tiempo
        ini_set('memory_limit', '256M');
        set_time_limit(300); // 5 minutos
        
        // Verificar nonce
        check_ajax_referer('wc-provincias-distritos-nonce', 'nonce');
        
        // Verificar permisos
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error('No tienes permisos para realizar esta acción');
            return;
        }
        
        // Verificar que se subió un archivo
        if (!isset($_FILES['excel_file']) || $_FILES['excel_file']['error'] !== UPLOAD_ERR_OK) {
            wp_send_json_error('No se pudo subir el archivo Excel');
            return;
        }
        
        $archivo_subido = $_FILES['excel_file'];
        
        // Validar tipo de archivo
        $tipos_permitidos = array(
            'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', // .xlsx
            'application/vnd.ms-excel' // .xls
        );
        
        $extensiones_permitidas = array('.xlsx', '.xls');
        $extension = strtolower(pathinfo($archivo_subido['name'], PATHINFO_EXTENSION));
        
        if (!in_array($archivo_subido['type'], $tipos_permitidos) && !in_array('.' . $extension, $extensiones_permitidas)) {
            wp_send_json_error('Solo se permiten archivos Excel (.xlsx, .xls)');
            return;
        }
        
        // Validar tamaño (máximo 10MB)
        $max_size = 10 * 1024 * 1024; // 10MB
        if ($archivo_subido['size'] > $max_size) {
            wp_send_json_error('El archivo es demasiado grande. Máximo 10MB');
            return;
        }
        
        try {
            // Procesar el archivo Excel
            $resultado = $this->procesar_archivo_excel_upload($archivo_subido['tmp_name']);
            
            if ($resultado['success']) {
                $respuesta = array(
                    'mensaje' => $resultado['mensaje'],
                    'estadisticas' => $resultado['estadisticas']
                );
                
                // Incluir errores si los hay
                if (isset($resultado['errores']) && !empty($resultado['errores'])) {
                    $respuesta['errores'] = $resultado['errores'];
                }
                
                wp_send_json_success($respuesta);
            } else {
                wp_send_json_error($resultado['mensaje']);
            }
            
        } catch (Exception $e) {
            error_log('Error procesando Excel upload: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            wp_send_json_error('Error al procesar el archivo Excel: ' . $e->getMessage());
        } catch (Error $e) {
            error_log('Error fatal procesando Excel upload: ' . $e->getMessage());
            error_log('Stack trace: ' . $e->getTraceAsString());
            wp_send_json_error('Error fatal al procesar el archivo Excel: ' . $e->getMessage());
        }
    }
    
    private function procesar_archivo_excel_upload($ruta_temporal) {
        try {
            // Incluir SimpleXLSX si no está disponible
            if (!class_exists('SimpleXLSX')) {
                $simplexlsx_path = WC_PROVINCIAS_DISTRITOS_PLUGIN_DIR . 'includes/simplexlsx.class.php';
                if (file_exists($simplexlsx_path)) {
                    require_once $simplexlsx_path;
                } else {
                    return array(
                        'success' => false,
                        'mensaje' => 'La librería SimpleXLSX no está disponible'
                    );
                }
            }
            
            // Verificar que la clase se cargó correctamente
            if (!class_exists('SimpleXLSX')) {
                return array(
                    'success' => false,
                    'mensaje' => 'Error al cargar la librería SimpleXLSX'
                );
            }
            
            $xlsx = SimpleXLSX::parse($ruta_temporal);
            if (!$xlsx) {
                return array(
                    'success' => false,
                    'mensaje' => 'No se pudo leer el archivo Excel. Verifica que el archivo no esté corrupto'
                );
            }
            
            $datos = $xlsx->rows();
            if (empty($datos) || count($datos) < 2) {
                return array(
                    'success' => false,
                    'mensaje' => 'El archivo Excel no contiene datos válidos. Debe tener al menos 2 filas'
                );
            }
            
            return $this->procesar_datos_excel_upload($datos);
            
        } catch (Exception $e) {
            error_log('Error procesando Excel upload: ' . $e->getMessage());
            return array(
                'success' => false,
                'mensaje' => 'Error al procesar el archivo Excel: ' . $e->getMessage()
            );
        }
    }
    
    private function procesar_datos_excel_upload($datos) {
        try {
            // Obtener provincias y distritos existentes
            $provincias_existentes = $this->get_provincias();
            $distritos_existentes = $this->get_todos_los_distritos();
            $relaciones_actuales = $this->get_relaciones_guardadas();
            
            $relaciones_nuevas = $relaciones_actuales;
            $estadisticas = array(
                'total_filas' => 0,
                'filas_procesadas' => 0,
                'filas_omitidas' => 0,
                'provincias_agregadas' => 0,
                'distritos_agregados' => 0
            );
            
            $errores_detallados = array();
        
        // Procesar cada fila (empezar desde la fila 2 para omitir encabezados)
        for ($i = 1; $i < count($datos); $i++) {
            $fila = $datos[$i];
            $estadisticas['total_filas']++;
            
            // Verificar que la fila tiene al menos 2 columnas
            if (count($fila) < 2) {
                $errores_detallados[] = array(
                    'tipo' => 'Faltan Columnas',
                    'mensaje' => 'Faltan columnas (debe tener provincia y distrito)',
                    'fila' => $i + 1,
                    'detalle' => 'La fila debe contener al menos 2 columnas: provincia y distrito'
                );
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            $provincia = trim($fila[0]);
            $distrito = trim($fila[1]);
            
            // Saltar filas vacías
            if (empty($provincia) && empty($distrito)) {
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            // Validar que ambas columnas tengan datos
            if (empty($provincia) || empty($distrito)) {
                $errores_detallados[] = array(
                    'tipo' => 'Datos Faltantes',
                    'mensaje' => 'Faltan datos en provincia o distrito',
                    'fila' => $i + 1,
                    'provincia' => $provincia,
                    'distrito' => $distrito,
                    'detalle' => 'Ambas columnas deben contener datos válidos'
                );
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            // Buscar la provincia existente
            $provincia_id = $this->buscar_provincia_por_nombre($provincia, $provincias_existentes);
            if (!$provincia_id) {
                $errores_detallados[] = array(
                    'tipo' => 'Provincia No Encontrada',
                    'mensaje' => "Provincia '$provincia' no encontrada en el sistema",
                    'fila' => $i + 1,
                    'provincia' => $provincia,
                    'detalle' => 'Verifica que el nombre de la provincia coincida exactamente con los disponibles en el sistema'
                );
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            // Buscar el distrito existente
            $distrito_id = $this->buscar_distrito_por_nombre($distrito, $distritos_existentes);
            if (!$distrito_id) {
                $errores_detallados[] = array(
                    'tipo' => 'Distrito No Encontrado',
                    'mensaje' => "Distrito '$distrito' no encontrado en el sistema",
                    'fila' => $i + 1,
                    'provincia' => $provincia,
                    'distrito' => $distrito,
                    'detalle' => 'Verifica que el nombre del distrito coincida exactamente con los disponibles en el sistema'
                );
                $estadisticas['filas_omitidas']++;
                continue;
            }
            
            // Nota: Se permite asignar el mismo distrito a múltiples provincias
            
            // Agregar la relación si no existe
            if (!isset($relaciones_nuevas[$provincia_id])) {
                $relaciones_nuevas[$provincia_id] = array();
                $estadisticas['provincias_agregadas']++;
            }
            
            if (!in_array($distrito_id, $relaciones_nuevas[$provincia_id])) {
                $relaciones_nuevas[$provincia_id][] = $distrito_id;
                $estadisticas['distritos_agregados']++;
            }
            
            $estadisticas['filas_procesadas']++;
        }
        
        // Guardar las relaciones actualizadas
        update_option($this->option_name, $relaciones_nuevas);
        
        // Generar mensaje de resultado
        $mensaje = "Procesamiento completado. ";
        $mensaje .= "Filas procesadas: {$estadisticas['filas_procesadas']}, ";
        $mensaje .= "Provincias: {$estadisticas['provincias_agregadas']}, ";
        $mensaje .= "Distritos: {$estadisticas['distritos_agregados']}";
        
        if (!empty($errores_detallados)) {
            $mensaje .= " (Errores: " . count($errores_detallados) . ")";
        }
        
        $resultado = array(
            'success' => true,
            'mensaje' => $mensaje,
            'estadisticas' => $estadisticas
        );
        
        // Incluir errores detallados si los hay
        if (!empty($errores_detallados)) {
            $resultado['errores'] = $errores_detallados;
        }
        
        return $resultado;
        
        } catch (Exception $e) {
            error_log('Error en procesar_datos_excel_upload: ' . $e->getMessage());
            return array(
                'success' => false,
                'mensaje' => 'Error al procesar los datos del Excel: ' . $e->getMessage()
            );
        }
    }
    
    // ==================== AJAX PARA LIMPIAR TODAS LAS RELACIONES ====================
    
    public function limpiar_todas_las_relaciones_ajax() {
        // Verificar nonce
        check_ajax_referer('wc-provincias-distritos-nonce', 'nonce');
        
        // Verificar permisos
        if (!current_user_can('manage_woocommerce')) {
            wp_send_json_error('No tienes permisos para realizar esta acción');
            return;
        }
        
        try {
            // Obtener estadísticas ANTES de limpiar
            $relaciones_anteriores = get_option($this->option_name, array());
            $total_provincias = count($relaciones_anteriores);
            $total_distritos = 0;
            
            foreach ($relaciones_anteriores as $provincia => $distritos) {
                if (is_array($distritos)) {
                    $total_distritos += count($distritos);
                }
            }
            
            // Eliminar todas las relaciones
            $resultado = delete_option($this->option_name);
            
            if ($resultado === false) {
                // Si no existía la opción, considerarlo como éxito
                $resultado = true;
            }
            
            if ($resultado) {
                
                $mensaje = "Todas las relaciones han sido eliminadas exitosamente. ";
                $mensaje .= "Se eliminaron {$total_provincias} provincias con {$total_distritos} distritos asignados.";
                
                wp_send_json_success(array(
                    'mensaje' => $mensaje,
                    'estadisticas' => array(
                        'provincias_eliminadas' => $total_provincias,
                        'distritos_eliminados' => $total_distritos
                    )
                ));
            } else {
                wp_send_json_error('Error al eliminar las relaciones de la base de datos');
            }
            
        } catch (Exception $e) {
            error_log('Error limpiando relaciones: ' . $e->getMessage());
            wp_send_json_error('Error al limpiar las relaciones: ' . $e->getMessage());
        }
    }
}