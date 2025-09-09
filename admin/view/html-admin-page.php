<div class="wrap">
    <div style="display: flex; align-items: center; margin-bottom: 20px;">
        <h1 style="margin: 0; flex: 1;">Relación Provincias - Distritos</h1>
    </div>
    
    <form method="post" action="" id="provincias-distritos-form">
        <?php wp_nonce_field('guardar_relaciones', 'wc_provincias_distritos_nonce'); ?>
        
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

#provincias-distritos-form .provincias-distritos-container .provincia-actions {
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

</style>