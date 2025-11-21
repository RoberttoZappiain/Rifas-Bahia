# Vista de Confirmación de Compra (Raffle Confirmation)

Este archivo documenta la implementación de la vista de confirmación de compra de boletos para una rifa (`confirmation.blade.php`). La interfaz está construida utilizando **Laravel Blade** y clases de utilidad de **Tailwind CSS**, siguiendo un enfoque *mobile-first*.

## 🛠 Requisitos Técnicos

* **Framework:** Laravel 8+ (Blade)
* **CSS:** Tailwind CSS v3+
* **Iconos:** Heroicons (SVG en línea incluidos en el código)

## 📦 Datos Requeridos (Variables)

El controlador debe pasar las siguientes variables a la vista:

| Variable | Tipo | Descripción | Propiedades Usadas |
| :--- | :--- | :--- | :--- |
| `$tickets` | `Collection` / `Array` | Lista de boletos comprados. | `->number` |
| `$raffle` | `Object` / `Model` | Información de la rifa. | `->name`, `->draw_date` (Carbon) |
| `$user` | `Object` / `Model` | Usuario comprador. | `->email` |

## 🎨 Estructura Visual

1.  **Header de Éxito:** Círculo verde con check, título principal y subtítulo de agradecimiento.
2.  **Tarjeta de Boletos:** Fondo `bg-sky-100`, lista de boletos con badges amarillos (`bg-yellow-500`) y detalles de la rifa (nombre y fecha).
3.  **Notificación:** Caja con borde indicando el envío al email del usuario.
4.  **Acciones:** Botón primario (Ver rifas) y secundario (Compartir).

