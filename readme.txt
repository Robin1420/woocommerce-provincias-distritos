=== WooCommerce Provincias y Distritos ===
Contributors: Robinzon Sanchez
Tags: woocommerce, checkout, provincias, distritos, peru, ajax, dynamic-fields
Requires at least: 5.6
Tested up to: 6.4
WC requires at least: 4.0
WC tested up to: 8.0
Stable tag: 1.0.0
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Plugin profesional para gestionar relaciones entre provincias y distritos con interfaz moderna e intuitiva.

== Description ==

**🌟 Plugin Profesional de Provincias y Distritos para WooCommerce**

Este plugin ofrece una solución completa y moderna para gestionar las relaciones entre provincias y distritos en tu tienda WooCommerce, con una interfaz de usuario elegante y funcionalidades avanzadas.

**✨ Características Principales:**

🎯 **Interfaz Moderna e Intuitiva**
* Diseño de tarjetas elegante con gradientes y animaciones
* Modal popup para selección de distritos
* Buscador en tiempo real para filtrar distritos
* Mensajes informativos y de confirmación

🔧 **Funcionalidades Avanzadas**
* **Exclusividad de distritos**: Un distrito solo puede pertenecer a una provincia
* **Reasignación automática**: Los distritos se mueven automáticamente entre provincias
* **Actualización en tiempo real**: Interfaz que se actualiza instantáneamente
* **Validación inteligente**: Solo muestra opciones válidas y disponibles

🚀 **Experiencia de Usuario Mejorada**
* Tags visuales para distritos asignados con eliminación individual
* Contador dinámico de distritos por provincia
* Mensajes de éxito personalizados para cada acción
* Detección automática de configuración faltante

💻 **Tecnología Moderna**
* JavaScript optimizado con jQuery
* CSS responsive con animaciones suaves
* AJAX para carga dinámica sin recargar página
* Compatible con WordPress y WooCommerce más recientes

**🎮 Cómo Funciona:**

1. **Configuración Visual**: Cada provincia se muestra en una tarjeta elegante
2. **Selección Intuitiva**: Clic en "Agregar Distritos" abre un popup modal
3. **Búsqueda Rápida**: Encuentra distritos instantáneamente con el buscador
4. **Gestión Fácil**: Elimina distritos individualmente con un clic
5. **Guardado Automático**: Los cambios se aplican automáticamente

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

No, el plugin implementa **exclusividad de distritos**. Cada distrito solo puede pertenecer a una provincia. Si reasignas un distrito, se moverá automáticamente de la provincia anterior a la nueva.

= 🔍 ¿Cómo funciona el buscador de distritos? =

El buscador filtra distritos en **tiempo real** mientras escribes. Solo muestra distritos **disponibles** (no asignados a otras provincias) más los ya asignados a la provincia actual.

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

== Screenshots ==

1. **Interfaz Principal**: Vista de tarjetas modernas con provincias y distritos asignados
2. **Modal de Selección**: Popup elegante para seleccionar distritos con buscador
3. **Mensajes Informativos**: Sistema de notificaciones para confirmar acciones
4. **Vista Móvil**: Interfaz adaptada para dispositivos móviles
5. **Configuración de Campos**: Ejemplo de configuración en Checkout Field Editor

== Changelog ==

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

= 1.0.0 =
Primera versión estable con interfaz moderna y funcionalidades completas. Instala WooCommerce Checkout Field Editor para mejor experiencia.