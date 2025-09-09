jQuery(document).ready(function($) {
    // Solo ejecutar en la página de checkout
    if (!$('body').hasClass('woocommerce-checkout')) {
        return;
    }

    const $provincia = $('#billing_provincia');
    const $distrito = $('#billing_distrito');

    // Función para cargar los distritos
    function cargarDistritos(provincia) {
        if (!provincia) {
            $distrito.empty().append('<option value="">Seleccione un distrito</option>');
            return;
        }

        // Mostrar indicador de carga
        $distrito.attr('disabled', true).empty().append('<option value="">Cargando distritos...</option>');

        // Obtener distritos vía AJAX
        $.ajax({
            url: wcProvinciasDistritosFrontend.ajax_url,
            type: 'POST',
            data: {
                action: 'get_distritos_por_provincia',
                nonce: wcProvinciasDistritosFrontend.nonce,
                provincia: provincia
            },
            success: function(response) {
                if (response.success) {
                    $distrito.empty();
                    
                    // Agregar opciones al select
                    $.each(response.data, function(key, value) {
                        $distrito.append($('<option>', {
                            value: key,
                            text: value
                        }));
                    });
                    
                    // Restaurar valor seleccionado si existe
                    const selected = $distrito.data('selected');
                    if (selected) {
                        $distrito.val(selected);
                    }
                } else {
                    $distrito.empty().append('<option value="">Error al cargar distritos</option>');
                }
            },
            error: function() {
                $distrito.empty().append('<option value="">Error al cargar distritos</option>');
            },
            complete: function() {
                $distrito.attr('disabled', false);
                $distrito.trigger('change');
            }
        });
    }

    // Guardar el valor seleccionado actual
    $distrito.data('selected', $distrito.val());

    // Cargar distritos al cambiar la provincia
    $provincia.on('change', function() {
        cargarDistritos($(this).val());
    });

    // Cargar distritos al cargar la página si ya hay una provincia seleccionada
    if ($provincia.val()) {
        cargarDistritos($provincia.val());
    }
});