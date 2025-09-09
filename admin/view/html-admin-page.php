<div class="wrap">
    <div style="display: flex; align-items: center; margin-bottom: 20px;">
        <h1 style="margin: 0; flex: 1;">Relación Provincias - Distritos</h1>
        <div style="display: flex; gap: 10px;">
            <button type="button" id="btn-cargar-excel" class="button button-primary" style="background: #28a745; color: white; border-color: #28a745;">
                <span class="dashicons dashicons-upload" style="margin-right: 5px; vertical-align: middle;"></span>Cargar desde Excel
            </button>
            <button type="button" id="btn-limpiar-todo" class="button button-secondary" style="background: #dc3545; color: white; border-color: #dc3545;">
                <span class="dashicons dashicons-trash" style="margin-right: 5px; vertical-align: middle;"></span>Limpiar Todo
            </button>
        </div>
    </div>
    
    <form method="post" action="" id="provincias-distritos-form">
        <?php wp_nonce_field('guardar_relaciones', 'wc_provincias_distritos_nonce'); ?>
        
        <div class="excel-info" style="background: #e7f3ff; border: 1px solid #b3d9ff; border-radius: 8px; padding: 15px; margin-bottom: 20px;">
            <h3 style="margin: 0 0 10px 0; color: #0066cc;"><span class="dashicons dashicons-upload" style="margin-right: 8px; vertical-align: middle;"></span>Carga desde Excel</h3>
            <p style="margin: 0 0 10px 0; color: #333;">
                <strong>Instrucciones:</strong> Haz clic en "Cargar desde Excel" para subir un archivo con las relaciones Departamento-distrito.
            </p>
            <p style="margin: 0; color: #666; font-size: 14px;">
                El archivo debe tener las columnas <strong>Departamento</strong> (columna A) y <strong>Distrito</strong> (columna B). 
                La primera fila puede contener encabezados.
            </p>
        </div>
        
        <div id="provincias-distritos-container" class="provincias-distritos-container">
            <!-- La interfaz se genera dinámicamente con JavaScript -->
            <div class="loading-message">
                <div class="loading-spinner"></div>
                <p>Cargando provincias y distritos...</p>
            </div>
        </div>

        <div class="submit-section" style="margin-top: 30px; padding: 20px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #007cba;">
            <p style="margin: 0 0 15px 0; color: #555; font-size: 14px;">
                <strong>Importante:</strong> Recuerda hacer clic en "Guardar cambios" para aplicar todas las configuraciones realizadas.
            </p>
            <p class="submit" style="margin: 0;">
                <button type="submit" name="guardar_relaciones" class="button button-primary button-large" style="background: linear-gradient(135deg, #007cba 0%, #005a87 100%); border: none; text-shadow: none; box-shadow: 0 2px 8px rgba(0, 124, 186, 0.3); padding: 12px 24px; font-size: 16px; font-weight: 600;">
                    Guardar Cambios
                </button>
            </p>
        </div>
    </form>
</div>

<!-- Modal para carga de Excel -->
<div id="excel-upload-modal" class="excel-modal">
    <div class="modal-content">
        <div class="modal-header">
            <h2><span class="dashicons dashicons-upload" style="margin-right: 8px; vertical-align: middle;"></span>Cargar Relaciones desde Excel</h2>
            <button type="button" class="modal-close">×</button>
        </div>
        <div class="modal-body">
            <div class="upload-instructions">
                <h3><span class="dashicons dashicons-list-view" style="margin-right: 8px; vertical-align: middle;"></span>Instrucciones del Archivo Excel</h3>
                <div class="instructions-grid">
                    <div class="instruction-item">
                        <div class="instruction-icon"><span class="dashicons dashicons-media-document"></span></div>
                        <div class="instruction-text">
                            <strong>Formato:</strong> Archivo .xlsx o .xls
                        </div>
                    </div>
                    <div class="instruction-item">
                        <div class="instruction-icon"><span class="dashicons dashicons-grid-view"></span></div>
                        <div class="instruction-text">
                            <strong>Columnas:</strong> A = Departamento, B = Distrito
                        </div>
                    </div>
                    <div class="instruction-item">
                        <div class="instruction-icon"><span class="dashicons dashicons-edit"></span></div>
                        <div class="instruction-text">
                            <strong>Encabezados:</strong> La primera fila puede tener títulos
                        </div>
                    </div>
                    <div class="instruction-item">
                        <div class="instruction-icon"><span class="dashicons dashicons-yes-alt"></span></div>
                        <div class="instruction-text">
                            <strong>Datos:</strong> Una fila por relación Departamento-distrito
                        </div>
                    </div>
                </div>
                
                <div class="example-section">
                    <h4><span class="dashicons dashicons-list-view" style="margin-right: 8px; vertical-align: middle;"></span>Ejemplo de Formato:</h4>
                    <div class="excel-example">
                        <table>
                            <tr>
                                <th>Departamento</th>
                                <th>Distrito</th>
                            </tr>
                            <tr>
                                <td>LIMA</td>
                                <td>MIRAFLORES</td>
                            </tr>
                            <tr>
                                <td>LIMA</td>
                                <td>SAN ISIDRO</td>
                            </tr>
                            <tr>
                                <td>AREQUIPA</td>
                                <td>CERRO COLORADO</td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
            
            <div class="upload-section">
                <h3><span class="dashicons dashicons-upload" style="margin-right: 8px; vertical-align: middle;"></span>Seleccionar Archivo</h3>
                <div class="file-upload-area" id="file-upload-area">
                    <div class="upload-icon"><span class="dashicons dashicons-media-document" style="font-size: 48px; color: #28a745;"></span></div>
                    <div class="upload-text">
                        <p><strong>Arrastra tu archivo Excel aquí</strong></p>
                        <p>o haz clic para seleccionar</p>
                    </div>
                    <input type="file" id="excel-file-input" accept=".xlsx,.xls" style="display: none;">
                </div>
                <div class="file-info" id="file-info" style="display: none;">
                    <div class="file-details">
                        <span class="file-name" id="file-name"></span>
                        <span class="file-size" id="file-size"></span>
                    </div>
                    <button type="button" class="btn-remove-file" id="btn-remove-file"><span class="dashicons dashicons-no-alt"></span></button>
                </div>
            </div>
            
            <div class="processing-status" id="processing-status" style="display: none;">
                <div class="loading-spinner"></div>
                <p>Procesando archivo Excel...</p>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn-modal btn-cancel">Cancelar</button>
            <button type="button" class="btn-modal btn-upload" id="btn-upload-excel" disabled><span class="dashicons dashicons-upload" style="margin-right: 5px; vertical-align: middle;"></span>Cargar Relaciones</button>
        </div>
    </div>
</div>

<!-- Modal para mostrar errores detallados del Excel -->
<div id="modal-errores-excel" style="display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0,0,0,0.8); z-index: 100000; padding: 20px; box-sizing: border-box;">
    <div style="background: white; border-radius: 12px; max-width: 900px; max-height: 80vh; margin: 0 auto; overflow: hidden; box-shadow: 0 20px 60px rgba(0,0,0,0.3);">
        <div style="background: #dc3545; color: white; padding: 20px; text-align: center;">
            <h3 style="margin: 0; font-size: 20px; font-weight: 600;"><span class="dashicons dashicons-warning" style="margin-right: 8px; vertical-align: middle;"></span>Errores Detallados del Excel</h3>
            <p style="margin: 5px 0 0; opacity: 0.9; font-size: 14px;">Revisa los problemas encontrados durante el procesamiento</p>
        </div>
        <div style="padding: 20px; max-height: 60vh; overflow-y: auto;">
            <div id="contenido-errores-excel" style="font-family: 'Courier New', monospace; font-size: 13px; line-height: 1.4;">
                <!-- Los errores se cargarán aquí -->
            </div>
        </div>
        <div style="padding: 20px; background: #f8f9fa; text-align: center; border-top: 1px solid #dee2e6;">
            <button type="button" id="cerrar-modal-errores" style="background: #6c757d; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; transition: all 0.2s ease; margin-right: 10px;">
                Cerrar y Recargar
            </button>
            <button type="button" id="solo-cerrar-modal-errores" style="background: #28a745; color: white; border: none; padding: 10px 20px; border-radius: 6px; cursor: pointer; font-size: 14px; font-weight: 500; transition: all 0.2s ease;">
                Solo Cerrar
            </button>
        </div>
    </div>
</div>

<style>
/* Estilos específicos para esta página */
.wrap h1 {
    font-size: 28px;
    font-weight: 600;
}

.loading-message {
    display: flex;
    flex-direction: column;
    align-items: center;
    justify-content: center;
    padding: 60px 20px;
    text-align: center;
}

.loading-message p {
    margin-top: 15px;
    font-size: 16px;
    color: #666;
}

.button-primary:hover {
    transform: translateY(-1px);
    box-shadow: 0 4px 12px rgba(0, 124, 186, 0.4) !important;
    background: linear-gradient(135deg,rgb(0, 0, 0) 0%,rgb(0, 0, 0) 100%) !important;
}

/* Estilos para el botón de limpiar */
#btn-limpiar-todo {
    transition: all 0.2s ease !important;
}

#btn-limpiar-todo:hover {
    transform: translateY(-1px) !important;
    box-shadow: 0 4px 12px rgba(220, 53, 69, 0.4) !important;
    background: #c82333 !important;
    border-color: #bd2130 !important;
}

#btn-limpiar-todo:disabled {
    opacity: 0.6 !important;
    cursor: not-allowed !important;
    transform: none !important;
}

/* CSS CRÍTICO: Forzar estilos de tabla */
.provincias-table {
    display: table !important;
    border-collapse: collapse !important;
    border-spacing: 0 !important;
    width: 100% !important;
    table-layout: auto !important;
    background: #ffffff !important;
    border: 1px solid #e0e0e0 !important;
    margin-bottom: 20px !important;
    border-radius: 4px !important;
    overflow: hidden !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table {
    display: table !important;
    border-collapse: collapse !important;
    border-spacing: 0 !important;
    width: 100% !important;
    table-layout: auto !important;
    background: #ffffff !important;
    border: 1px solid #e0e0e0 !important;
    margin-bottom: 20px !important;
    border-radius: 4px !important;
    overflow: hidden !important;
}

/* Estilos para elementos de tabla */
.provincias-table thead {
    display: table-header-group !important;
}

.provincias-table tbody {
    display: table-row-group !important;
}

.provincias-table tr {
    display: table-row !important;
}

.provincias-table th {
    display: table-cell !important;
    background: #f8f9fa !important;
    color: #333333 !important;
    padding: 12px 15px !important;
    text-align: left !important;
    font-weight: 600 !important;
    border-bottom: 1px solid #e0e0e0 !important;
    font-size: 14px !important;
}

.provincias-table td {
    display: table-cell !important;
    padding: 12px 15px !important;
    border-bottom: 1px solid #f0f0f0 !important;
    vertical-align: middle !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table thead {
    display: table-header-group !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table tbody {
    display: table-row-group !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table tr {
    display: table-row !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table th {
    display: table-cell !important;
    background: #f8f9fa !important;
    color: #333333 !important;
    padding: 12px 15px !important;
    text-align: left !important;
    font-weight: 600 !important;
    border-bottom: 1px solid #e0e0e0 !important;
    font-size: 14px !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table td {
    display: table-cell !important;
    padding: 12px 15px !important;
    border-bottom: 1px solid #f0f0f0 !important;
    vertical-align: middle !important;
}

/* Estilos para filas alternadas y hover */
.provincias-table tr:nth-child(even) {
    background: #fafafa !important;
}

.provincias-table tr:hover {
    background: #f5f5f5 !important;
}

.provincias-table tr:last-child td {
    border-bottom: none !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table tr:nth-child(even) {
    background: #fafafa !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table tr:hover {
    background: #f5f5f5 !important;
}

#provincias-distritos-form .provincias-distritos-container .provincias-table tr:last-child td {
    border-bottom: none !important;
}

#provincias-distritos-form .provincias-distritos-container .Departamento-actions {
    display: flex !important;
    gap: 8px !important;
    min-width: 200px !important;
    width: 40% !important;
}

#provincias-distritos-form .provincias-distritos-container .btn-ver-distritos,
#provincias-distritos-form .provincias-distritos-container .btn-agregar-distritos {
    display: inline-block !important;
    background: #6c757d !important;
    color: white !important;
    border: 1px solid #6c757d !important;
    padding: 6px 12px !important;
    border-radius: 4px !important;
    font-size: 12px !important;
    font-weight: 500 !important;
    cursor: pointer !important;
    text-decoration: none !important;
    transition: all 0.2s ease !important;
}

#provincias-distritos-form .provincias-distritos-container .btn-agregar-distritos {
    background: #007cba !important;
    border-color: #007cba !important;
}

#provincias-distritos-form .provincias-distritos-container .btn-agregar-distritos:hover {
    background: #005a87 !important;
    border-color: #005a87 !important;
}

#provincias-distritos-form .provincias-distritos-container .btn-ver-distritos:hover {
    background: #5a6268 !important;
    border-color: #5a6268 !important;
}

/* Modal styles */
.distrito-modal {
    display: none;
    position: fixed;
    z-index: 999999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    opacity: 0;
    transition: opacity 0.2s ease;
}

.distrito-modal.show {
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 1;
}

.modal-content {
    background-color: #fff;
    padding: 0;
    border-radius: 4px;
    width: 90%;
    max-width: 600px;
    max-height: 80vh;
    overflow: hidden;
    box-shadow: 0 4px 20px rgba(0, 0, 0, 0.3);
    border: 2px solid #333333;
    transform: scale(0.9);
    transition: transform 0.2s ease;
}

.distrito-modal.show .modal-content {
    transform: scale(1);
}

.modal-header {
    background: #2c2c2c !important;
    color: white !important;
    padding: 15px 20px;
    position: relative;
    border-bottom: 2px solid #333333;
}

.modal-header h2 {
    margin: 0;
    font-size: 20px;
    font-weight: 600;
    color: white !important;
}

.modal-header * {
    color: white !important;
}

.modal-close {
    position: absolute;
    right: 20px;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: none;
    width: 32px;
    height: 32px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 18px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-50%) rotate(90deg);
}

.modal-body {
    padding: 25px;
    max-height: 50vh;
    overflow-y: auto;
}

.distrito-search {
    width: 100%;
    padding: 12px 16px;
    border: 2px solid #e9ecef;
    border-radius: 8px;
    font-size: 14px;
    margin-bottom: 20px;
    transition: border-color 0.2s ease;
}

.distrito-search:focus {
    outline: none;
    border-color: #333333;
    box-shadow: 0 0 0 3px rgba(51, 51, 51, 0.1);
}

.distritos-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(200px, 1fr));
    gap: 10px;
    max-height: 300px;
    overflow-y: auto;
}

.distrito-option {
    display: flex;
    align-items: center;
    padding: 10px;
    border: 1px solid #e9ecef;
    border-radius: 8px;
    cursor: pointer;
    transition: all 0.2s ease;
    background: #fff;
}

.distrito-option:hover {
    background: #f0f0f0;
    border-color: #666666;
}

.distrito-option.selected {
    background: #333333;
    color: white;
    border-color: #333333;
}

.distrito-option.readonly {
    cursor: default;
    pointer-events: none;
}

.distrito-option.readonly.selected {
    background: #4a4a4a;
    border-color: #4a4a4a;
}

.distrito-modal.view-mode .distrito-option {
    cursor: default;
}

.distrito-modal.view-mode .distrito-option:hover {
    background: #333333;
    border-color: #333333;
}

.distrito-option input[type="checkbox"] {
    margin-right: 10px;
    width: 16px;
    height: 16px;
}

.no-distritos-disponibles {
    text-align: center;
    padding: 40px 20px;
    color: #6c757d;
    background: #f8f9fa;
    border-radius: 12px;
    border: 2px dashed #dee2e6;
}

.no-distritos-disponibles p {
    margin: 10px 0;
}

.no-distritos-disponibles strong {
    font-size: 16px;
    color: #495057;
}

.modal-footer {
    padding: 20px 25px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    gap: 10px;
}

.btn-modal {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 500;
    cursor: pointer;
    transition: all 0.2s ease;
    flex: 1;
}

.btn-cancel {
    background: #888888;
    color: white;
    border: 1px solid #777777;
}

.btn-cancel:hover {
    background: #666666;
    border-color: #555555;
}

.btn-save {
    background: #333333;
    color: white;
    border: 1px solid #333333;
}

.btn-save:hover {
    background: #1a1a1a;
}

/* CSS ADICIONAL: Forzar tabla y evitar interferencias */
table.provincias-table {
    display: table !important;
    border-collapse: collapse !important;
    border-spacing: 0 !important;
    width: 100% !important;
    table-layout: auto !important;
    background: #ffffff !important;
    border: 1px solid #e0e0e0 !important;
    margin-bottom: 20px !important;
    border-radius: 4px !important;
    overflow: hidden !important;
}

table.provincias-table thead {
    display: table-header-group !important;
}

table.provincias-table tbody {
    display: table-row-group !important;
}

table.provincias-table tr {
    display: table-row !important;
}

table.provincias-table th {
    display: table-cell !important;
    background: #f8f9fa !important;
    color: #333333 !important;
    padding: 12px 15px !important;
    text-align: left !important;
    font-weight: 600 !important;
    border-bottom: 1px solid #e0e0e0 !important;
    font-size: 14px !important;
}

table.provincias-table td {
    display: table-cell !important;
    padding: 12px 15px !important;
    border-bottom: 1px solid #f0f0f0 !important;
    vertical-align: middle !important;
}

table.provincias-table tr:nth-child(even) {
    background: #fafafa !important;
}

table.provincias-table tr:hover {
    background: #f5f5f5 !important;
}

table.provincias-table tr:last-child td {
    border-bottom: none !important;
}

/* Reset de estilos que pueden interferir */
.provincias-table * {
    box-sizing: border-box !important;
}

.provincias-table {
    position: static !important;
    float: none !important;
    clear: none !important;
}

/* ==================== ESTILOS DEL MODAL DE EXCEL ==================== */

.excel-modal {
    display: none;
    position: fixed;
    z-index: 999999;
    left: 0;
    top: 0;
    width: 100%;
    height: 100%;
    background-color: rgba(0, 0, 0, 0.6);
    opacity: 0;
    transition: opacity 0.3s ease;
}

.excel-modal.show {
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 1;
}

.excel-modal .modal-content {
    background-color: #fff;
    padding: 0;
    border-radius: 8px;
    width: 90%;
    max-width: 800px;
    max-height: 90vh;
    overflow: hidden;
    box-shadow: 0 8px 32px rgba(0, 0, 0, 0.3);
    border: 2px solid #007cba;
    transform: scale(0.9);
    transition: transform 0.3s ease;
}

.excel-modal.show .modal-content {
    transform: scale(1);
}

.excel-modal .modal-header {
    background: linear-gradient(135deg, #007cba 0%, #005a87 100%);
    color: white !important;
    padding: 20px 25px;
    position: relative;
    border-bottom: 2px solid #005a87;
}

.excel-modal .modal-header h2 {
    margin: 0;
    font-size: 24px;
    font-weight: 600;
    color: white !important;
}

.excel-modal .modal-header * {
    color: white !important;
}

.excel-modal .modal-close {
    position: absolute;
    right: 25px;
    top: 50%;
    transform: translateY(-50%);
    background: rgba(255, 255, 255, 0.2);
    color: white;
    border: none;
    width: 36px;
    height: 36px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 20px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.excel-modal .modal-close:hover {
    background: rgba(255, 255, 255, 0.3);
    transform: translateY(-50%) rotate(90deg);
}

.excel-modal .modal-body {
    padding: 30px;
    max-height: 60vh;
    overflow-y: auto;
}

.upload-instructions {
    margin-bottom: 30px;
}

.upload-instructions h3 {
    margin: 0 0 20px 0;
    color: #333;
    font-size: 18px;
    border-bottom: 2px solid #007cba;
    padding-bottom: 10px;
}

.instructions-grid {
    display: grid;
    grid-template-columns: repeat(auto-fit, minmax(200px, 1fr));
    gap: 15px;
    margin-bottom: 25px;
}

.instruction-item {
    display: flex;
    align-items: center;
    padding: 15px;
    background: #f8f9fa;
    border-radius: 8px;
    border-left: 4px solid #007cba;
}

.instruction-icon {
    font-size: 24px;
    margin-right: 15px;
    min-width: 30px;
}

.instruction-text {
    flex: 1;
}

.instruction-text strong {
    color: #007cba;
    display: block;
    margin-bottom: 5px;
}

.example-section {
    background: #f8f9fa;
    padding: 20px;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.example-section h4 {
    margin: 0 0 15px 0;
    color: #333;
    font-size: 16px;
}

.excel-example table {
    width: 100%;
    border-collapse: collapse;
    background: white;
    border-radius: 4px;
    overflow: hidden;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.excel-example th,
.excel-example td {
    padding: 12px 15px;
    text-align: left;
    border-bottom: 1px solid #e9ecef;
}

.excel-example th {
    background: #007cba;
    color: white;
    font-weight: 600;
}

.excel-example tr:nth-child(even) {
    background: #f8f9fa;
}

.upload-section {
    margin-bottom: 20px;
}

.upload-section h3 {
    margin: 0 0 15px 0;
    color: #333;
    font-size: 18px;
    border-bottom: 2px solid #28a745;
    padding-bottom: 10px;
}

.file-upload-area {
    border: 3px dashed #28a745;
    border-radius: 12px;
    padding: 40px 20px;
    text-align: center;
    background: #f8fff8;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

.file-upload-area:hover {
    border-color: #1e7e34;
    background: #e8f5e8;
    transform: translateY(-2px);
}

.file-upload-area.dragover {
    border-color: #1e7e34;
    background: #d4edda;
    transform: scale(1.02);
}

.upload-icon {
    font-size: 48px;
    margin-bottom: 15px;
    color: #28a745;
}

.upload-text p {
    margin: 5px 0;
    color: #333;
}

.upload-text p:first-child {
    font-size: 18px;
    font-weight: 600;
}

.file-info {
    display: flex;
    align-items: center;
    justify-content: space-between;
    padding: 15px 20px;
    background: #e8f5e8;
    border: 1px solid #28a745;
    border-radius: 8px;
    margin-top: 15px;
}

.file-details {
    display: flex;
    flex-direction: column;
    gap: 5px;
}

.file-name {
    font-weight: 600;
    color: #155724;
}

.file-size {
    font-size: 14px;
    color: #6c757d;
}

.btn-remove-file {
    background: #dc3545;
    color: white;
    border: none;
    width: 30px;
    height: 30px;
    border-radius: 50%;
    cursor: pointer;
    font-size: 16px;
    display: flex;
    align-items: center;
    justify-content: center;
    transition: all 0.2s ease;
}

.btn-remove-file:hover {
    background: #c82333;
    transform: scale(1.1);
}

.processing-status {
    text-align: center;
    padding: 30px;
    background: #f8f9fa;
    border-radius: 8px;
    border: 1px solid #e9ecef;
}

.processing-status .loading-spinner {
    margin: 0 auto 15px;
}

.processing-status p {
    margin: 0;
    font-size: 16px;
    color: #007cba;
    font-weight: 600;
}

.excel-modal .modal-footer {
    padding: 20px 25px;
    background: #f8f9fa;
    border-top: 1px solid #e9ecef;
    display: flex;
    justify-content: space-between;
    gap: 15px;
}

.excel-modal .btn-modal {
    padding: 12px 24px;
    border: none;
    border-radius: 8px;
    font-size: 14px;
    font-weight: 600;
    cursor: pointer;
    transition: all 0.2s ease;
    flex: 1;
}

.excel-modal .btn-cancel {
    background: #6c757d;
    color: white;
    border: 1px solid #6c757d;
}

.excel-modal .btn-cancel:hover {
    background: #5a6268;
    border-color: #5a6268;
    transform: translateY(-1px);
}

.excel-modal .btn-upload {
    background: #28a745;
    color: white;
    border: 1px solid #28a745;
}

.excel-modal .btn-upload:hover:not(:disabled) {
    background: #1e7e34;
    border-color: #1e7e34;
    transform: translateY(-1px);
}

.excel-modal .btn-upload:disabled {
    background: #6c757d;
    border-color: #6c757d;
    cursor: not-allowed;
    opacity: 0.6;
}

/* Responsive para el modal de Excel */
@media (max-width: 768px) {
    .excel-modal .modal-content {
        width: 95%;
        margin: 20px;
    }
    
    .instructions-grid {
        grid-template-columns: 1fr;
    }
    
    .excel-modal .modal-body {
        padding: 20px;
    }
    
    .excel-modal .modal-footer {
        flex-direction: column;
    }
}

/* Estilos para el modal de errores - máxima prioridad */
#modal-errores-excel {
    z-index: 100000 !important;
}

#modal-errores-excel .dashicons {
    font-size: 16px;
    width: 16px;
    height: 16px;
}

</style>