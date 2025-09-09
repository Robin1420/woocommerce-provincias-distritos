jQuery(document).ready(function($) {
    
    const container = $('#provincias-distritos-container');
    let currentProvinciaId = null;
    let currentDistritosSeleccionados = [];
    let archivoSeleccionado = null; // Variable global para almacenar el archivo seleccionado
    
    // Datos globales - hacer copia mutable
    const { provincias, distritos, relaciones: relacionesIniciales, has_data } = window.wcProvinciasDistritos || {};
    let relaciones = { ...relacionesIniciales }; // Hacer copia mutable
    
    
    // Inicializar interfaz
    function inicializarInterfaz() {
        // Verificar si hay datos disponibles
        if (!has_data || !provincias || Object.keys(provincias).length === 0) {
            mostrarMensajeError();
            return;
        }
        
        generarInterfazProvincias();
        crearModal();
        bindearEventos();
        actualizarCamposHiddenFormulario();
    }
    
    // Mostrar mensaje de error cuando no hay datos
    function mostrarMensajeError() {
        container.html(`
            <div class="notice notice-error">
                <p><strong>❌ No se pudieron cargar los datos de provincias y distritos</strong></p>
                <p><strong>Posibles causas:</strong></p>
                <ul>
                    <li><strong>🔌 No hay conexión</strong> con los campos de WooCommerce</li>
                    <li><strong>📋 Campos no configurados</strong> en WooCommerce Checkout Field Editor</li>
                    <li><strong>🏷️ Nombres incorrectos</strong> de los campos</li>
                </ul>
                <p><strong>⚙️ Configuración requerida:</strong></p>
                <ol>
                    <li>Instalar <strong>WooCommerce Checkout Field Editor</strong></li>
                    <li>Crear campo <code>billing_provincia</code> (tipo: Select con opciones)</li>
                    <li>Crear campo <code>billing_distrito</code> (tipo: Select con opciones)</li>
                    <li>Agregar las opciones correspondientes a cada campo</li>
                </ol>
                <p style="margin-top: 15px;">
                    <strong>💡 Tip:</strong> Una vez configurados los campos, recarga esta página para ver la interfaz de configuración.
                </p>
            </div>
        `);
    }
    
    // Generar la interfaz de provincias
    function generarInterfazProvincias() {
        if (!provincias || Object.keys(provincias).length === 0) {
            container.html(`
                <div class="notice notice-warning">
                    <p><strong>⚠️ No se encontraron provincias</strong></p>
                    <p>No hay provincias configuradas en WooCommerce Checkout Field Editor.</p>
                    <p>Por favor, configura el campo <code>billing_provincia</code> con las opciones correspondientes.</p>
                </div>
            `);
            return;
        }
        
        let html = `
            <table class="provincias-table">
                <thead>
                    <tr>
                        <th>Provincia</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
        `;
        
        Object.entries(provincias).forEach(([id, nombre]) => {
            if (id === '') return;
            
            const distritosAsignados = relaciones[id] || [];
            const cantidadDistritos = distritosAsignados.length;
            
            html += `
                <tr data-provincia-id="${id}">
                    <td class="provincia-name">
                        ${nombre}
                        <span class="provincia-count">${cantidadDistritos} distritos</span>
                    </td>
                    <td class="provincia-actions">
                        <button type="button" class="btn-ver-distritos" data-provincia-id="${id}" data-provincia-nombre="${nombre}">
                             Ver Distritos
                        </button>
                        <button type="button" class="btn-agregar-distritos" data-provincia-id="${id}" data-provincia-nombre="${nombre}">
                            ➕ Agregar
                        </button>
                    </td>
                </tr>
            `;
        });
        
        html += `
                </tbody>
            </table>
        `;
        container.html(html);
    }
    
    // Crear modal para seleccionar distritos
    function crearModal() {
        
        const modalHtml = `
            <div id="distrito-modal" class="distrito-modal">
                <div class="modal-content">
                    <div class="modal-header">
                        <h2 id="modal-title">Seleccionar Distritos</h2>
                        <button type="button" class="modal-close">×</button>
                    </div>
                    <div class="modal-body">
                        <input type="text" id="distrito-search" class="distrito-search" placeholder="Buscar distrito...">
                        <div id="distritos-grid" class="distritos-grid">
                            <!-- Se llenará dinámicamente -->
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn-modal btn-cancel">Cancelar</button>
                        <button type="button" class="btn-modal btn-save">Guardar Cambios</button>
                    </div>
                </div>
            </div>
        `;
        
        $('body').append(modalHtml);
    }
    
    // Bindear eventos
    function bindearEventos() {
        
        // Ver distritos (modal solo lectura)
        $(document).on('click', '.btn-ver-distritos', function() {
            const provinciaId = $(this).data('provincia-id');
            const provinciaNombre = $(this).data('provincia-nombre');
            abrirModalVerDistritos(provinciaId, provinciaNombre);
        });
        
        // Abrir modal para agregar/editar
        $(document).on('click', '.btn-agregar-distritos', function() {
            const provinciaId = $(this).data('provincia-id');
            const provinciaNombre = $(this).data('provincia-nombre');
            abrirModal(provinciaId, provinciaNombre);
        });
        
        // Cerrar modal
        $(document).on('click', '.modal-close, .btn-cancel, .btn-close-view', function(e) {
            e.preventDefault();
            e.stopPropagation();
            cerrarModal();
        });
        
        // Cerrar modal al hacer clic fuera
        $(document).on('click', '.distrito-modal', function(e) {
            if (e.target === this) {
                e.preventDefault();
                e.stopPropagation();
                cerrarModal();
            }
        });
        
        // Buscar distritos
        $(document).on('input', '#distrito-search', function() {
            const termino = $(this).val().toLowerCase();
            filtrarDistritos(termino);
        });
        
        // Seleccionar/deseleccionar distrito
        $(document).on('click', '.distrito-option', function(e) {
            e.preventDefault();
            e.stopPropagation();
            
            // No permitir selección en modo solo lectura
            if ($(this).hasClass('readonly')) {
                // console.log('🚫 Modo solo lectura - no se puede seleccionar');
                return;
            }
            
            const distritoId = $(this).data('distrito-id');
            const distritoNombre = $(this).find('span').last().text(); // Tomar el último span (el nombre)
            const isSelected = $(this).hasClass('selected');
            
            $(this).toggleClass('selected');
            const checkbox = $(this).find('input[type="checkbox"]');
            checkbox.prop('checked', $(this).hasClass('selected'));
            
            // Actualizar el span del checkmark
            const checkSpan = $(this).find('span').first();
            if ($(this).hasClass('selected')) {
                checkSpan.text('✓');
            } else {
                checkSpan.text('');
            }
            
            // console.log(`🎯 Distrito ${isSelected ? 'deseleccionado' : 'seleccionado'}: ${distritoNombre} (${distritoId})`);
            // console.log(`🔍 Estado actual: selected=${$(this).hasClass('selected')}, checkbox=${checkbox.prop('checked')}`);
        });
        
        // Guardar cambios del modal
        $(document).on('click', '.btn-save', function(e) {
            e.preventDefault();
            e.stopPropagation();
            // console.log('💾 Guardando cambios del modal...');
            guardarCambios();
        });
        
        // Interceptar envío del formulario para debug
        $('#provincias-distritos-form').on('submit', function(e) {
            // console.log('📤 Formulario enviado');
            // console.log('🔍 Campos hidden encontrados:', $('input[name^="relaciones["]').length);
            
            $('input[name^="relaciones["]').each(function() {
                // console.log('📝 Campo:', $(this).attr('name'), '=', $(this).val());
            });
            
            // console.log('💾 Relaciones que se van a guardar:', relaciones);
            
            // Verificar que hay datos para guardar
            if ($('input[name^="relaciones["]').length === 0) {
                // console.log('⚠️ No hay campos hidden para guardar');
                e.preventDefault();
                alert('No hay cambios para guardar. Por favor, asigna distritos a las provincias primero.');
                return false;
            }
            
            // Mostrar mensaje de guardado
            // console.log('💾 Guardando en el servidor...');
            mostrarMensajeExito('Guardando cambios...');
        });
        
        // Evento para abrir modal de Excel
        $(document).on('click', '#btn-cargar-excel', function() {
            abrirModalExcel();
        });
        
        // Evento para limpiar todas las relaciones
        $(document).on('click', '#btn-limpiar-todo', function() {
            limpiarTodasLasRelaciones();
        });
        
        // Eventos del modal de Excel
        $(document).on('click', '#excel-upload-modal .modal-close, #excel-upload-modal .btn-cancel', function(e) {
            e.preventDefault();
            e.stopPropagation();
            cerrarModalExcel();
        });
        
        // Cerrar modal al hacer clic fuera
        $(document).on('click', '#excel-upload-modal', function(e) {
            if (e.target === this) {
                e.preventDefault();
                e.stopPropagation();
                cerrarModalExcel();
            }
        });
        
        // Eventos de carga de archivo
        $(document).on('click', '#file-upload-area', function() {
            $('#excel-file-input').click();
        });
        
        $(document).on('change', '#excel-file-input', function() {
            manejarSeleccionArchivo(this.files[0]);
        });
        
        // Drag and drop
        $(document).on('dragover', '#file-upload-area', function(e) {
            e.preventDefault();
            $(this).addClass('dragover');
        });
        
        $(document).on('dragleave', '#file-upload-area', function(e) {
            e.preventDefault();
            $(this).removeClass('dragover');
        });
        
        $(document).on('drop', '#file-upload-area', function(e) {
            e.preventDefault();
            $(this).removeClass('dragover');
            const files = e.originalEvent.dataTransfer.files;
            if (files.length > 0) {
                manejarSeleccionArchivo(files[0]);
            }
        });
        
        // Remover archivo
        $(document).on('click', '#btn-remove-file', function() {
            removerArchivo();
        });
        
        // Subir archivo
        $(document).on('click', '#btn-upload-excel', function() {
            subirArchivoExcel();
        });
        
        // console.log('✅ Eventos bindeados correctamente');
    }
    
    // Abrir modal en modo "Ver Distritos"
    function abrirModalVerDistritos(provinciaId, provinciaNombre) {
        const distritosAsignados = relaciones[provinciaId] || [];
        
        // console.log(`👁️ Mostrando distritos de ${provinciaNombre}:`, distritosAsignados);
        
        $('#modal-title').text(`Distritos de ${provinciaNombre}`);
        
        // Generar grid solo con distritos asignados
        let gridHtml = '';
        
        if (distritosAsignados.length === 0) {
            gridHtml = `
                <div class="no-distritos-disponibles">
                    <p><strong>📍 No hay distritos asignados</strong></p>
                    <p>Esta provincia no tiene distritos configurados aún.</p>
                </div>
            `;
        } else {
            distritosAsignados.forEach(distritoId => {
                const distritoNombre = distritos[distritoId] || distritoId;
                gridHtml += `
                    <div class="distrito-option readonly selected" data-distrito-id="${distritoId}">
                        <span>✓</span>
                        <span>${distritoNombre}</span>
                    </div>
                `;
            });
        }
        
        $('#distritos-grid').html(gridHtml);
        $('#distrito-search').hide(); // Ocultar búsqueda en modo ver
        $('.btn-save').text('Cerrar').removeClass('btn-save').addClass('btn-close-view');
        $('.btn-cancel').hide();
        $('#distrito-modal').addClass('show view-mode');
    }
    
    // Abrir modal para agregar/editar
    function abrirModal(provinciaId, provinciaNombre) {
        currentProvinciaId = provinciaId;
        currentDistritosSeleccionados = [...(relaciones[provinciaId] || [])];
        
        // console.log(`🚀 Abriendo modal para provincia: ${provinciaNombre}`);
        // console.log(`📋 Distritos actualmente asignados:`, currentDistritosSeleccionados);
        // console.log(`🔢 Cantidad de distritos asignados: ${currentDistritosSeleccionados.length}`);
        
        $('#modal-title').text(`Seleccionar Distritos para ${provinciaNombre}`);
        
        // Obtener distritos ya asignados a otras provincias
        const distritosOcupados = obtenerDistritosOcupados(provinciaId);
        // console.log(`🚫 Distritos ocupados por otras provincias:`, distritosOcupados);
        
        // Generar grid de distritos
        let gridHtml = '';
        let distritosDisponibles = 0;
        
        Object.entries(distritos).forEach(([id, nombre]) => {
            if (id === '') return;
            
            const seleccionado = currentDistritosSeleccionados.includes(id);
            const ocupado = distritosOcupados.includes(id);
            
            if (!ocupado || seleccionado) {
                const claseSeleccionado = seleccionado ? 'selected' : '';
                gridHtml += `
                    <div class="distrito-option ${claseSeleccionado}" data-distrito-id="${id}">
                        <input type="checkbox" ${seleccionado ? 'checked' : ''}>
                        <span>${seleccionado ? '✓' : ''}</span>
                        <span>${nombre}</span>
                    </div>
                `;
                distritosDisponibles++;
            }
        });
        
        // Mostrar mensaje si no hay distritos disponibles
        if (distritosDisponibles === 0 && currentDistritosSeleccionados.length === 0) {
            gridHtml = `
                <div class="no-distritos-disponibles">
                    <p><strong>😔 No hay distritos disponibles</strong></p>
                    <p>Todos los distritos ya han sido asignados a otras provincias.</p>
                </div>
            `;
        }
        
        $('#distritos-grid').html(gridHtml);
        $('#distrito-search').show().val('');
        $('.btn-close-view').text('Guardar Cambios').removeClass('btn-close-view').addClass('btn-save');
        $('.btn-cancel').show();
        $('#distrito-modal').removeClass('view-mode').addClass('show');
        
        // console.log(`✅ Modal abierto con ${distritosDisponibles} distritos disponibles`);
        
        // Focus en el campo de búsqueda solo si hay distritos
        if (distritosDisponibles > 0) {
            setTimeout(() => $('#distrito-search').focus(), 300);
        }
    }
    
    // Obtener distritos ya ocupados por otras provincias
    function obtenerDistritosOcupados(provinciaIdActual) {
        const distritosOcupados = [];
        
        Object.entries(relaciones).forEach(([provinciaId, distritosAsignados]) => {
            if (provinciaId !== provinciaIdActual && Array.isArray(distritosAsignados)) {
                distritosOcupados.push(...distritosAsignados);
            }
        });
        
        return distritosOcupados;
    }
    
    // Cerrar modal
    function cerrarModal() {
        // console.log('❌ Cerrando modal...');
        $('#distrito-modal').removeClass('show');
        currentProvinciaId = null;
        currentDistritosSeleccionados = [];
        // console.log('✅ Modal cerrado');
    }
    
    // Filtrar distritos en el modal
    function filtrarDistritos(termino) {
        $('.distrito-option').each(function() {
            const texto = $(this).find('span').last().text().toLowerCase(); // Tomar el último span (el nombre)
            $(this).toggle(texto.includes(termino));
        });
    }
    
    // Guardar cambios del modal
    function guardarCambios() {
        // console.log('💾 Iniciando guardado de cambios...');
        
        if (!currentProvinciaId) {
            // console.log('❌ No hay provincia seleccionada');
            return;
        }
        
        // Verificar si ya se está guardando para evitar doble guardado
        if (window.guardandoCambios) {
            // console.log('⚠️ Ya se está guardando, evitando doble guardado');
            return;
        }
        
        window.guardandoCambios = true;
        
        // Obtener distritos seleccionados actualmente
        const distritosSeleccionados = [];
        $('.distrito-option.selected').each(function() {
            const distritoId = $(this).data('distrito-id');
            const distritoNombre = $(this).find('span').last().text();
            if (distritoId) {
                distritosSeleccionados.push(distritoId);
                // console.log(`📋 Distrito seleccionado: ${distritoNombre} (${distritoId})`);
            }
        });
        
        // console.log(`💾 Guardando cambios para provincia: ${currentProvinciaId}`);
        // console.log(`📋 Distritos seleccionados:`, distritosSeleccionados);
        // console.log(`🔢 Cantidad de distritos seleccionados: ${distritosSeleccionados.length}`);
        
        // Obtener distritos que se van a remover de otras provincias
        const distritosAnteriores = relaciones[currentProvinciaId] || [];
        const distritosNuevos = distritosSeleccionados.filter(d => !distritosAnteriores.includes(d));
        
        // console.log(`📊 Distritos anteriores:`, distritosAnteriores);
        // console.log(`🆕 Distritos nuevos:`, distritosNuevos);
        
        // Remover distritos nuevos de otras provincias si están asignados
        distritosNuevos.forEach(distritoId => {
            Object.keys(relaciones).forEach(provinciaId => {
                if (provinciaId !== currentProvinciaId && relaciones[provinciaId]) {
                    const index = relaciones[provinciaId].indexOf(distritoId);
                    if (index > -1) {
                        // console.log(`🔄 Removiendo distrito ${distritoId} de provincia ${provinciaId}`);
                        relaciones[provinciaId].splice(index, 1);
                    }
                }
            });
        });
        
        // Actualizar relaciones de la provincia actual
        relaciones[currentProvinciaId] = distritosSeleccionados;
        // console.log(`✅ Relaciones actualizadas para provincia: ${currentProvinciaId} =`, distritosSeleccionados);
        
        // Actualizar solo la provincia actual
        actualizarProvinciaCard(currentProvinciaId);
        
        // Cerrar modal
        cerrarModal();
        
        // Mostrar mensaje de éxito temporal
        mostrarMensajeExito('Distritos asignados correctamente. Recuerda guardar los cambios.');
        
        // console.log('✅ Guardado de cambios completado');
        
        // Limpiar bandera de guardado
        window.guardandoCambios = false;
    }
    
    // Actualizar fila de provincia
    function actualizarProvinciaCard(provinciaId) {
        // console.log(`🔄 Actualizando provincia ${provinciaId}...`);
        
        const distritosAsignados = relaciones[provinciaId] || [];
        const cantidadDistritos = distritosAsignados.length;
        
        // console.log(`📊 Provincia ${provinciaId}: ${cantidadDistritos} distritos asignados`);
        
        // Actualizar contador
        const contador = $(`tr[data-provincia-id="${provinciaId}"] .provincia-count`);
        if (contador.length > 0) {
            contador.text(`${cantidadDistritos} distritos`);
            // console.log(`✅ Contador actualizado para ${provinciaId}: ${cantidadDistritos} distritos`);
        } else {
            // console.log(`❌ No se encontró el contador para ${provinciaId}`);
        }
        
        // Actualizar campos hidden del formulario
        actualizarCamposHiddenFormulario();
    }
    
    // Actualizar campos hidden del formulario
    function actualizarCamposHiddenFormulario() {
        // console.log('🔄 Actualizando campos hidden del formulario...');
        
        // Eliminar todos los campos hidden existentes
        const camposEliminados = $('input[name^="relaciones["]').length;
        $('input[name^="relaciones["]').remove();
        // console.log(`🗑️ Campos eliminados: ${camposEliminados}`);
        
        // Agregar nuevos campos hidden basados en las relaciones actuales
        let camposAgregados = 0;
        Object.entries(relaciones).forEach(([provinciaId, distritosAsignados]) => {
            if (Array.isArray(distritosAsignados) && distritosAsignados.length > 0) {
                distritosAsignados.forEach(distritoId => {
                    if (distritoId && distritoId.trim() !== '') {
                        const hiddenInput = $(`<input type="hidden" name="relaciones[${provinciaId}][]" value="${distritoId}">`);
                        $('#provincias-distritos-container').append(hiddenInput);
                        camposAgregados++;
                    }
                });
            }
        });
        
        // console.log(`➕ Campos hidden agregados: ${camposAgregados}`);
        // console.log(`📊 Total campos hidden: ${$('input[name^="relaciones["]').length}`);
        // console.log('📋 Relaciones actuales:', relaciones);
        
        // Verificar que los campos se agregaron correctamente
        if (camposAgregados > 0) {
            $('input[name^="relaciones["]').each(function() {
                // console.log('📝 Campo hidden:', $(this).attr('name'), '=', $(this).val());
            });
        } else {
            // console.log('⚠️ No se agregaron campos hidden');
        }
    }
    
    // Mostrar mensaje de éxito
    function mostrarMensajeExito(textoMensaje = 'Cambios guardados correctamente') {
        // Crear mensaje temporal
        const mensaje = $(`
            <div class="notice notice-success is-dismissible" style="position: fixed; top: 32px; right: 20px; z-index: 999999; width: 320px; box-shadow: 0 4px 12px rgba(0,0,0,0.15); border-left: 4px solid #28a745;">
                <p style="margin: 10px 0;"><strong>✅ ${textoMensaje}</strong></p>
            </div>
        `);
        $('body').append(mensaje);
        
        // Remover después de 4 segundos
        setTimeout(() => {
            mensaje.fadeOut(400, () => mensaje.remove());
        }, 4000);
    }
    
    // ==================== FUNCIONES DE RECARGA DESDE EXCEL ====================
    
    // Recargar relaciones desde Excel
    function recargarDesdeExcel() {
        if (!confirm('¿Estás seguro de que quieres recargar las relaciones desde Relacion.xlsx?\n\nEsto sobrescribirá todas las relaciones actuales.')) {
            return;
        }
        
        // Mostrar indicador de carga
        const $btn = $('#btn-recargar-excel');
        const textoOriginal = $btn.text();
        $btn.prop('disabled', true).text('🔄 Recargando...');
        
        // Crear FormData
        const formData = new FormData();
        formData.append('action', 'recargar_desde_excel');
        formData.append('nonce', window.wcProvinciasDistritos.nonce);
        
        // Enviar petición
        $.ajax({
            url: window.wcProvinciasDistritos.ajax_url,
            type: 'POST',
            data: formData,
            success: function(response) {
                if (response.success) {
                    mostrarMensajeExito('<span class="dashicons dashicons-yes-alt" style="margin-right: 5px; vertical-align: middle; color: #28a745;"></span>Relaciones recargadas desde Relacion.xlsx: ' + response.data.mensaje);
                    
                    // Recargar la página para mostrar los cambios
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    mostrarMensajeExito('<span class="dashicons dashicons-warning" style="margin-right: 5px; vertical-align: middle; color: #dc3545;"></span>Error: ' + (response.data || 'Error desconocido'));
                }
            },
            error: function(xhr, status, error) {
                mostrarMensajeExito('<span class="dashicons dashicons-warning" style="margin-right: 5px; vertical-align: middle; color: #dc3545;"></span>Error de conexión: ' + error);
            },
            complete: function() {
                $btn.prop('disabled', false).text(textoOriginal);
            }
        });
    }
    
    // ==================== FUNCIONES DEL MODAL DE EXCEL ====================
    
    // Abrir modal de Excel
    function abrirModalExcel() {
        $('#excel-upload-modal').addClass('show');
        // Resetear estado
        removerArchivo();
    }
    
    // Cerrar modal de Excel
    function cerrarModalExcel() {
        $('#excel-upload-modal').removeClass('show');
        // Resetear estado
        setTimeout(() => {
            removerArchivo();
        }, 300);
    }
    
    // Manejar selección de archivo
    function manejarSeleccionArchivo(archivo) {
        console.log('🔍 Debug - Archivo recibido:', archivo);
        
        if (!archivo) {
            console.log('❌ Debug - No hay archivo');
            return;
        }
        
        // Validar tipo de archivo
        const tiposPermitidos = ['application/vnd.openxmlformats-officedocument.spreadsheetml.sheet', 'application/vnd.ms-excel'];
        const extensionesPermitidas = ['.xlsx', '.xls'];
        
        const esTipoValido = tiposPermitidos.includes(archivo.type);
        const esExtensionValida = extensionesPermitidas.some(ext => archivo.name.toLowerCase().endsWith(ext));
        
        console.log('🔍 Debug - Tipo archivo:', archivo.type);
        console.log('🔍 Debug - Nombre archivo:', archivo.name);
        console.log('🔍 Debug - Es tipo válido:', esTipoValido);
        console.log('🔍 Debug - Es extensión válida:', esExtensionValida);
        
        if (!esTipoValido && !esExtensionValida) {
            mostrarMensajeExito('<span class="dashicons dashicons-warning" style="margin-right: 5px; vertical-align: middle; color: #dc3545;"></span>Error: Solo se permiten archivos Excel (.xlsx, .xls)');
            return;
        }
        
        // Validar tamaño (máximo 10MB)
        const maxSize = 10 * 1024 * 1024; // 10MB
        if (archivo.size > maxSize) {
            mostrarMensajeExito('<span class="dashicons dashicons-warning" style="margin-right: 5px; vertical-align: middle; color: #dc3545;"></span>Error: El archivo es demasiado grande. Máximo 10MB');
            return;
        }
        
        // Guardar archivo en variable global
        archivoSeleccionado = archivo;
        console.log('✅ Debug - Archivo guardado en variable global:', archivoSeleccionado);
        
        // Asegurar que el input tenga el archivo
        const fileInput = $('#excel-file-input')[0];
        if (fileInput) {
            // Crear un nuevo FileList con el archivo
            const dataTransfer = new DataTransfer();
            dataTransfer.items.add(archivo);
            fileInput.files = dataTransfer.files;
            console.log('✅ Debug - Archivo asignado al input:', fileInput.files[0]);
        }
        
        // Mostrar información del archivo
        mostrarInfoArchivo(archivo);
        
        // Habilitar botón de subida
        $('#btn-upload-excel').prop('disabled', false);
    }
    
    // Mostrar información del archivo seleccionado
    function mostrarInfoArchivo(archivo) {
        const nombre = archivo.name;
        const tamaño = formatearTamaño(archivo.size);
        
        $('#file-name').text(nombre);
        $('#file-size').text(tamaño);
        $('#file-info').show();
        $('#file-upload-area').hide();
    }
    
    // Formatear tamaño de archivo
    function formatearTamaño(bytes) {
        if (bytes === 0) return '0 Bytes';
        const k = 1024;
        const sizes = ['Bytes', 'KB', 'MB', 'GB'];
        const i = Math.floor(Math.log(bytes) / Math.log(k));
        return parseFloat((bytes / Math.pow(k, i)).toFixed(2)) + ' ' + sizes[i];
    }
    
    // Remover archivo seleccionado
    function removerArchivo() {
        // Limpiar variable global
        archivoSeleccionado = null;
        
        const fileInput = $('#excel-file-input')[0];
        if (fileInput) {
            fileInput.value = '';
            // Limpiar también el FileList
            const dataTransfer = new DataTransfer();
            fileInput.files = dataTransfer.files;
        }
        $('#file-info').hide();
        $('#file-upload-area').show();
        $('#btn-upload-excel').prop('disabled', true);
        $('#processing-status').hide();
        console.log('🧹 Debug - Archivo removido de variable global y input');
    }
    
    // Subir archivo Excel
    function subirArchivoExcel() {
        const fileInput = $('#excel-file-input')[0];
        let archivo = fileInput ? fileInput.files[0] : null;
        
        // Si no hay archivo en el input, usar la variable global como respaldo
        if (!archivo && archivoSeleccionado) {
            archivo = archivoSeleccionado;
            console.log('🔄 Debug - Usando archivo de variable global:', archivo);
        }
        
        console.log('🔍 Debug - File input:', fileInput);
        console.log('🔍 Debug - Files:', fileInput ? fileInput.files : 'No file input');
        console.log('🔍 Debug - Archivo del input:', fileInput ? fileInput.files[0] : null);
        console.log('🔍 Debug - Archivo global:', archivoSeleccionado);
        console.log('🔍 Debug - Archivo final:', archivo);
        
        if (!archivo) {
            mostrarMensajeExito('<span class="dashicons dashicons-warning" style="margin-right: 5px; vertical-align: middle; color: #dc3545;"></span>Error: No se ha seleccionado ningún archivo');
            return;
        }
        
        // Mostrar estado de procesamiento
        $('#processing-status').show();
        $('#btn-upload-excel').prop('disabled', true);
        
        // Crear FormData
        const formData = new FormData();
        formData.append('action', 'procesar_excel_upload');
        formData.append('nonce', window.wcProvinciasDistritos.nonce);
        formData.append('excel_file', archivo);
        
        // Enviar petición
        $.ajax({
            url: window.wcProvinciasDistritos.ajax_url,
            type: 'POST',
            data: formData,
            processData: false,
            contentType: false,
            success: function(response) {
                $('#processing-status').hide();
                
                if (response.success) {
                    // Verificar si hay errores para mostrar
                    if (response.data.errores && response.data.errores.length > 0) {
                        mostrarErroresDetallados(response.data.errores, response.data.mensaje);
                        // NO cerrar el modal automáticamente si hay errores
                        // NO recargar la página automáticamente si hay errores
                    } else {
                        mostrarMensajeExito('<span class="dashicons dashicons-yes-alt" style="margin-right: 5px; vertical-align: middle; color: #28a745;"></span>' + response.data.mensaje);
                        // Cerrar modal solo si no hay errores
                        cerrarModalExcel();
                        // Recargar la página solo si no hay errores
                        setTimeout(() => {
                            location.reload();
                        }, 2000);
                    }
                } else {
                    mostrarMensajeExito('❌ Error: ' + (response.data || 'Error desconocido'));
                    $('#btn-upload-excel').prop('disabled', false);
                }
            },
            error: function(xhr, status, error) {
                $('#processing-status').hide();
                $('#btn-upload-excel').prop('disabled', false);
                mostrarMensajeExito('❌ Error de conexión: ' + error);
            }
        });
    }
    
    // ==================== FUNCIÓN PARA MOSTRAR ERRORES DETALLADOS ====================
    
    // Mostrar errores detallados en modal
    function mostrarErroresDetallados(errores, mensajePrincipal) {
        console.log('⚠️ Debug - Mostrando errores detallados:', errores);
        
        // Ocultar el modal de Excel para que no interfiera
        $('#excel-upload-modal').hide();
        
        let contenidoErrores = `
            <div style="margin-bottom: 20px; padding: 15px; background: #f8f9fa; border-radius: 8px; border-left: 4px solid #dc3545;">
                <h4 style="margin: 0 0 10px 0; color: #dc3545;">📊 Resumen del Procesamiento</h4>
                <p style="margin: 0; color: #333; font-size: 14px;">${mensajePrincipal}</p>
            </div>
            
            <div style="margin-bottom: 20px;">
                <h4 style="margin: 0 0 15px 0; color: #333; font-size: 16px;">⚠️ Errores Encontrados (${errores.length}):</h4>
        `;
        
        errores.forEach((error, index) => {
            contenidoErrores += `
                <div style="margin-bottom: 15px; padding: 12px; background: #fff5f5; border: 1px solid #fed7d7; border-radius: 6px;">
                    <div style="display: flex; align-items: center; margin-bottom: 8px;">
                        <span style="background: #dc3545; color: white; padding: 4px 8px; border-radius: 4px; font-size: 12px; font-weight: 600; margin-right: 10px;">
                            ${index + 1}
                        </span>
                        <strong style="color: #dc3545; font-size: 14px;">${error.tipo || 'Error'}</strong>
                    </div>
                    <div style="margin-left: 0; color: #333; font-size: 13px;">
                        <p style="margin: 0 0 5px 0;"><strong>Descripción:</strong> ${error.mensaje || 'Error desconocido'}</p>
                        ${error.fila ? `<p style="margin: 0 0 5px 0;"><strong>Fila:</strong> ${error.fila}</p>` : ''}
                        ${error.provincia ? `<p style="margin: 0 0 5px 0;"><strong>Provincia:</strong> ${error.provincia}</p>` : ''}
                        ${error.distrito ? `<p style="margin: 0 0 5px 0;"><strong>Distrito:</strong> ${error.distrito}</p>` : ''}
                        ${error.detalle ? `<p style="margin: 0;"><strong>Detalle:</strong> ${error.detalle}</p>` : ''}
                    </div>
                </div>
            `;
        });
        
        contenidoErrores += `
            </div>
            
            <div style="padding: 15px; background: #e7f3ff; border-radius: 8px; border-left: 4px solid #007cba;">
                <h4 style="margin: 0 0 10px 0; color: #007cba; font-size: 14px;">💡 Sugerencias:</h4>
                <ul style="margin: 0; padding-left: 20px; color: #333; font-size: 13px;">
                    <li>Verifica que los nombres de provincias y distritos coincidan exactamente con los disponibles en el sistema</li>
                    <li>Revisa que no haya caracteres especiales o espacios extra en los nombres</li>
                    <li>Asegúrate de que cada distrito esté asignado a una provincia válida</li>
                    <li>Considera usar la interfaz manual para asignar distritos problemáticos</li>
                </ul>
            </div>
        `;
        
        // Mostrar el modal
        $('#contenido-errores-excel').html(contenidoErrores);
        $('#modal-errores-excel').show();
    }
    
    // Cerrar modal de errores
    function cerrarModalErrores() {
        $('#modal-errores-excel').hide();
        // También cerrar el modal de Excel y recargar la página
        cerrarModalExcel();
        setTimeout(() => {
            location.reload();
        }, 500);
    }
    
    // Solo cerrar modal de errores sin recargar
    function soloCerrarModalErrores() {
        $('#modal-errores-excel').hide();
        // Restaurar el modal de Excel
        $('#excel-upload-modal').show();
    }
    
    // Eventos para el modal de errores
    $(document).on('click', '#cerrar-modal-errores', function() {
        cerrarModalErrores();
    });
    
    // Solo cerrar modal sin recargar
    $(document).on('click', '#solo-cerrar-modal-errores', function() {
        soloCerrarModalErrores();
    });
    
    // Cerrar modal al hacer clic fuera de él
    $(document).on('click', '#modal-errores-excel', function(e) {
        if (e.target === this) {
            cerrarModalErrores();
        }
    });
    
    // ==================== FUNCIÓN PARA LIMPIAR TODAS LAS RELACIONES ====================
    
    function limpiarTodasLasRelaciones() {
        // Mostrar confirmación
        if (!confirm('⚠️ ¿Estás seguro de que quieres limpiar TODAS las relaciones?\n\nEsto eliminará todas las asignaciones de distritos a provincias.\n\nEsta acción NO se puede deshacer.')) {
            return;
        }
        
        // Mostrar confirmación adicional
        if (!confirm('🚨 ÚLTIMA CONFIRMACIÓN\n\n¿Realmente quieres eliminar TODAS las relaciones provincia-distrito?\n\nDespués de esto tendrás que volver a asignar todos los distritos manualmente.')) {
            return;
        }
        
        // Mostrar indicador de carga
        const $btn = $('#btn-limpiar-todo');
        const textoOriginal = $btn.text();
        $btn.prop('disabled', true).html('<span class="dashicons dashicons-update" style="margin-right: 5px; vertical-align: middle; animation: spin 1s linear infinite;"></span>Limpiando...');
        
        // Crear datos para enviar
        const datos = {
            action: 'limpiar_todas_las_relaciones',
            nonce: window.wcProvinciasDistritos.nonce
        };
        
        console.log('🧹 Debug - Iniciando limpieza de relaciones');
        console.log('🧹 Debug - Datos a enviar:', datos);
        
        // Enviar petición
        $.ajax({
            url: window.wcProvinciasDistritos.ajax_url,
            type: 'POST',
            data: datos,
            success: function(response) {
                console.log('🧹 Debug - Respuesta del servidor:', response);
                
                if (response.success) {
                    console.log('✅ Debug - Limpieza exitosa');
                    mostrarMensajeExito('<span class="dashicons dashicons-yes-alt" style="margin-right: 5px; vertical-align: middle; color: #28a745;"></span>' + response.data.mensaje);
                    
                    // Limpiar relaciones locales
                    relaciones = {};
                    
                    // Regenerar la interfaz
                    generarInterfazProvincias();
                    
                    // Limpiar campos hidden
                    actualizarCamposHiddenFormulario();
                    
                    // Recargar la página después de un momento
                    setTimeout(() => {
                        location.reload();
                    }, 2000);
                } else {
                    console.log('❌ Debug - Error en la respuesta:', response.data);
                    mostrarMensajeExito('<span class="dashicons dashicons-warning" style="margin-right: 5px; vertical-align: middle; color: #dc3545;"></span>Error: ' + (response.data || 'Error desconocido'));
                }
            },
            error: function(xhr, status, error) {
                console.log('❌ Debug - Error de AJAX:', {xhr, status, error});
                mostrarMensajeExito('<span class="dashicons dashicons-warning" style="margin-right: 5px; vertical-align: middle; color: #dc3545;"></span>Error de conexión: ' + error);
            },
            complete: function() {
                $btn.prop('disabled', false).text(textoOriginal);
            }
        });
    }
    
    // Inicializar cuando los datos estén listos
    // console.log('🔍 Verificando disponibilidad de datos...');
    // console.log('window.wcProvinciasDistritos:', window.wcProvinciasDistritos);
    
    if (window.wcProvinciasDistritos) {
        // console.log('✅ Datos disponibles, inicializando...');
        // console.log('📊 has_data:', window.wcProvinciasDistritos.has_data);
        // console.log('📋 provincias keys:', Object.keys(window.wcProvinciasDistritos.provincias || {}));
        // console.log('📋 distritos keys:', Object.keys(window.wcProvinciasDistritos.distritos || {}));
        inicializarInterfaz();
    } else {
        // console.log('❌ No se encontraron datos en window.wcProvinciasDistritos');
        container.html(`
            <div class="loading-message">
                <div class="loading-spinner"></div>
                <p>Error: No se pudieron cargar los datos del plugin</p>
                <p>Por favor, recarga la página o contacta al administrador.</p>
            </div>
        `);
    }
});