=== WooCommerce Provincias y Distritos ===
Contributors: Robinzon Sanchez
Tags: woocommerce, checkout, provincias, distritos, peru, ajax, dynamic-fields
Requires at least: 5.6
Tested up to: 6.4
WC requires at least: 4.0
WC tested up to: 8.0
Stable tag: 2.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Plugin profesional para gestionar relaciones entre provincias y distritos con interfaz moderna e intuitiva.

== Description ==

**🌟 Plugin Profesional de Provincias y Distritos para WooCommerce**

Este plugin ofrece una solución completa y moderna para gestionar las relaciones entre provincias y distritos en tu tienda WooCommerce, con una interfaz de usuario elegante y funcionalidades avanzadas.

**✨ Características Principales:**

🎯 **Interfaz Moderna e Intuitiva**
* Diseño de tabla profesional con colores elegantes
* Modal popup para selección de distritos
* Buscador en tiempo real para filtrar distritos
* Mensajes informativos y de confirmación
* Iconos profesionales de WordPress Dashicons

🔧 **Funcionalidades Avanzadas**
* **Flexibilidad de distritos**: Los distritos pueden pertenecer a múltiples provincias
* **Carga masiva desde Excel**: Importa miles de relaciones desde archivos .xlsx/.xls
* **Modal de errores detallados**: Revisa problemas específicos durante la carga
* **Limpieza masiva**: Elimina todas las relaciones con un solo clic
* **Actualización en tiempo real**: Interfaz que se actualiza instantáneamente

🚀 **Experiencia de Usuario Mejorada**
* Tags visuales para distritos asignados con eliminación individual
* Contador dinámico de distritos por provincia
* Mensajes de éxito personalizados para cada acción
* Detección automática de configuración faltante
* Control total sobre cuándo recargar la página

💻 **Tecnología Moderna**
* JavaScript optimizado con jQuery
* CSS responsive con animaciones suaves
* AJAX para carga dinámica sin recargar página
* Procesamiento de archivos Excel con SimpleXLSX
* Compatible con WordPress y WooCommerce más recientes

**🎮 Cómo Funciona:**

1. **Configuración Visual**: Cada provincia se muestra en una tabla profesional
2. **Selección Intuitiva**: Clic en "Agregar Distritos" abre un popup modal
3. **Búsqueda Rápida**: Encuentra distritos instantáneamente con el buscador
4. **Gestión Fácil**: Elimina distritos individualmente con un clic
5. **Carga Masiva**: Importa miles de relaciones desde archivos Excel
6. **Guardado Automático**: Los cambios se aplican automáticamente

== Installation ==

**📥 Instalación Rápida:**

1. **Subir Plugin**: Sube el archivo ZIP desde el administrador de WordPress
2. **Activar**: Activa el plugin desde la página de plugins
3. **Configurar Campos**: Instala "WooCommerce Checkout Field Editor" 
4. **Crear Campos**: Crea campos `billing_provincia` y `billing_distrito`
5. **Configurar Relaciones**: Ve a WooCommerce > Provincias y Distritos

**⚙️ Configuración Requerida:**

Para que el plugin funcione correctamente necesitas:
* WooCommerce instalado y activado
* WooCommerce Checkout Field Editor (recomendado)
* Campos de checkout configurados:
  - `billing_provincia` (tipo: Select con opciones)
  - `billing_distrito` (tipo: Select con opciones)

== Frequently Asked Questions ==

= 🎯 ¿Cómo configuro las relaciones entre provincias y distritos? =

1. Ve a **WooCommerce > Provincias y Distritos**
2. Haz clic en **"Agregar Distritos"** en cualquier provincia
3. Selecciona los distritos que pertenecen a esa provincia
4. Usa el **buscador** para encontrar distritos rápidamente
5. Haz clic en **"Guardar Cambios"** para aplicar

= 🔧 ¿Qué plugins necesito tener instalados? =

**Requeridos:**
* WooCommerce (plugin principal)

**Recomendados:**
* WooCommerce Checkout Field Editor (para gestionar campos personalizados)

= 🚫 ¿Puede un distrito pertenecer a múltiples provincias? =

Sí, el plugin permite **flexibilidad de distritos**. Los distritos pueden pertenecer a múltiples provincias según tus necesidades. Esto es especialmente útil para distritos que geográficamente pueden pertenecer a diferentes regiones administrativas.

= 🔍 ¿Cómo funciona el buscador de distritos? =

El buscador filtra distritos en **tiempo real** mientras escribes. Muestra todos los distritos disponibles, ya que ahora los distritos pueden pertenecer a múltiples provincias.

= 💾 ¿Cuándo se guardan los cambios? =

Los cambios se guardan en **dos momentos**:
1. **Automáticamente** al cerrar el popup modal
2. **Manualmente** al hacer clic en "Guardar Cambios" en la página principal

= ❌ ¿Qué hago si no aparecen datos? =

El plugin mostrará un mensaje detallado con los pasos para configurar:
1. Instalar WooCommerce Checkout Field Editor
2. Crear campos `billing_provincia` y `billing_distrito`
3. Agregar opciones a cada campo
4. Recargar la página de configuración

= 📱 ¿Es compatible con dispositivos móviles? =

Sí, la interfaz es **completamente responsive** y se adapta perfectamente a tablets y móviles con un diseño optimizado.

= 📊 ¿Cómo funciona la carga masiva desde Excel? =

1. Haz clic en **"Cargar desde Excel"**
2. Selecciona tu archivo .xlsx o .xls
3. El archivo debe tener columnas: **Departamento** (A) y **Distrito** (B)
4. El sistema procesará automáticamente todas las relaciones
5. Si hay errores, aparecerá un modal detallado para revisarlos

= ⚠️ ¿Qué hago si hay errores en la carga de Excel? =

El plugin mostrará un **modal de errores detallados** con:
* Resumen del procesamiento
* Lista específica de cada error encontrado
* Número de fila donde ocurrió el problema
* Sugerencias para solucionarlo
* Opciones para cerrar y recargar o solo cerrar

= 🗑️ ¿Cómo elimino todas las relaciones de una vez? =

Usa el botón **"Limpiar Todo"** para eliminar todas las relaciones existentes. El sistema te pedirá confirmación doble antes de proceder y te mostrará estadísticas de lo que se eliminó.

= 🎨 ¿Por qué se cambiaron los emojis por iconos? =

Los iconos de WordPress Dashicons ofrecen un aspecto más profesional y consistente con el admin de WordPress, mejor compatibilidad entre navegadores y mayor accesibilidad.

== Screenshots ==

1. **Interfaz Principal**: Vista de tabla profesional con provincias y distritos asignados
2. **Modal de Selección**: Popup elegante para seleccionar distritos con buscador
3. **Carga Masiva Excel**: Modal para subir archivos Excel con instrucciones detalladas
4. **Modal de Errores**: Vista detallada de errores durante la carga de Excel
5. **Mensajes Informativos**: Sistema de notificaciones para confirmar acciones
6. **Vista Móvil**: Interfaz adaptada para dispositivos móviles
7. **Configuración de Campos**: Ejemplo de configuración en Checkout Field Editor

== Changelog ==

= 2.0.0 =
**🚀 Actualización Mayor - Carga Masiva Excel y Mejoras Profesionales**

**✨ Nuevas Características:**
* **Carga masiva desde Excel**: Importa miles de relaciones desde archivos .xlsx/.xls
* **Modal de errores detallados**: Revisa problemas específicos durante la carga de Excel
* **Limpieza masiva**: Botón "Limpiar Todo" para eliminar todas las relaciones
* **Flexibilidad de distritos**: Los distritos pueden pertenecer a múltiples provincias
* **Control de recarga**: Control total sobre cuándo recargar la página

**🎨 Mejoras de Diseño:**
* **Interfaz de tabla profesional**: Reemplazó las tarjetas por una tabla elegante
* **Iconos WordPress Dashicons**: Reemplazó emojis por iconos profesionales
* **Colores consistentes**: Paleta de colores negra y gris más profesional
* **Modal de errores mejorado**: Z-index optimizado para evitar superposiciones
* **Botones contextuales**: "Cerrar y Recargar" vs "Solo Cerrar"

**⚡ Optimizaciones Técnicas:**
* **Procesamiento Excel robusto**: Manejo de archivos grandes con SimpleXLSX
* **Validación mejorada**: Mejor detección de errores en archivos Excel
* **Manejo de memoria**: Límites aumentados para archivos grandes
* **Logs detallados**: Mejor debugging y seguimiento de errores
* **AJAX optimizado**: Mejor manejo de respuestas y estados de carga

**🔧 Funcionalidades del Admin:**
* **Instrucciones detalladas**: Guía completa para carga de Excel
* **Ejemplo de formato**: Tabla de ejemplo mostrando estructura correcta
* **Estadísticas de procesamiento**: Contadores de filas procesadas, provincias y distritos
* **Confirmaciones dobles**: Para acciones destructivas como limpiar todo
* **Gestión de estados**: Mejor control del flujo de trabajo

= 1.0.0 =
**🎉 Lanzamiento Inicial - Interfaz Moderna y Funcionalidades Avanzadas**

**✨ Nuevas Características:**
* Interfaz de usuario moderna con diseño de tarjetas
* Modal popup para selección de distritos
* Buscador en tiempo real para filtrar distritos
* Exclusividad de distritos (un distrito = una provincia)
* Reasignación automática de distritos entre provincias
* Tags visuales para distritos con eliminación individual
* Mensajes de éxito personalizados para cada acción
* Detección automática de configuración faltante
* Diseño responsive para dispositivos móviles

**🎨 Mejoras de Diseño:**
* Gradientes modernos y animaciones suaves
* Efectos hover elegantes en botones y tarjetas
* Iconos informativos para mejor comprensión
* Colores consistentes con el admin de WordPress
* Tipografía optimizada para mejor legibilidad

**⚡ Optimizaciones Técnicas:**
* JavaScript optimizado con manejo de eventos eficiente
* CSS modular con variables personalizadas
* AJAX para operaciones sin recarga de página
* Validación inteligente de datos
* Manejo robusto de errores y estados de carga

**🔧 Funcionalidades del Admin:**
* Contador dinámico de distritos por provincia
* Actualización en tiempo real de la interfaz
* Sistema de notificaciones temporales
* Instrucciones claras para configuración
* Compatibilidad con múltiples plugins de checkout

== Upgrade Notice ==

= 2.0.0 =
Actualización mayor con carga masiva desde Excel, modal de errores detallados y interfaz profesional. Recomendado para usuarios que manejan grandes volúmenes de datos.

= 1.0.0 =
Primera versión estable con interfaz moderna y funcionalidades completas. Instala WooCommerce Checkout Field Editor para mejor experiencia.