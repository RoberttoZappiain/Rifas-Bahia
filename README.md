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

## 💻 Código Fuente (`confirmation.blade.php`)

Copia y pega el siguiente código en tu archivo de vista:

```html
@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-gray-50 flex items-center justify-center p-4">
    
    <div class="w-full max-w-md bg-white rounded-3xl shadow-xl overflow-hidden relative">
        
        <div class="absolute top-0 left-0 w-full h-full pointer-events-none opacity-10" 
             style="background-image: url('[https://cdn.confetti.svg](https://cdn.confetti.svg)'); background-size: cover;">
        </div>

        <div class="relative z-10 p-6 text-center">
            
            <div class="flex justify-center mb-6">
                <div class="h-24 w-24 bg-green-500 rounded-full flex items-center justify-center shadow-lg shadow-green-200">
                    <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" class="w-12 h-12 text-white">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 12.75l6 6 9-13.5" />
                    </svg>
                </div>
            </div>

            <h1 class="text-2xl font-bold text-gray-900 mb-2">Your participation is confirmed!</h1>
            <p class="text-gray-500 mb-8">Thank you for joining the raffle.</p>

            <div class="bg-sky-100 rounded-2xl p-6 text-left mb-6">
                <div class="flex justify-between items-center mb-4">
                    <h3 class="text-sky-900 font-bold text-lg">Your Tickets</h3>
                    <span class="bg-white text-sky-600 text-xs font-bold px-3 py-1 rounded-full shadow-sm border border-sky-200">
                        {{ count($tickets) }} tickets
                    </span>
                </div>

                <div class="space-y-3 mb-6 max-h-60 overflow-y-auto pr-2 scrollbar-thin scrollbar-thumb-sky-200">
                    @foreach($tickets as $ticket)
                    <div class="flex items-center space-x-3 bg-white/60 p-2 rounded-xl border border-sky-50">
                        <div class="h-10 w-10 bg-yellow-500 rounded-full flex items-center justify-center shrink-0 text-white font-bold text-xs shadow-sm">
                            #{{ $ticket->number }}
                        </div>
                        <div>
                            <p class="text-sky-900 font-bold text-sm">Ticket #{{ $ticket->number }}</p>
                            <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Confirmed</p>
                        </div>
                    </div>
                    @endforeach
                </div>

                <div class="border-t border-sky-200 my-4"></div>

                <div class="space-y-2 text-sky-800 text-sm font-medium">
                    <div class="flex items-center space-x-2">
                        <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-sky-600">
                           <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z" /> 
                           </svg>
                        <span class="truncate">{{ $raffle->name }}</span>
                    </div>
                    <div class="flex items-center space-x-2">
                        <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-sky-600">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6.75 3v2.25M17.25 3v2.25M3 18.75V7.5a2.25 2.25 0 012.25-2.25h13.5A2.25 2.25 0 0121 7.5v11.25m-18 0A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75m-18 0v-7.5A2.25 2.25 0 015.25 9h13.5A2.25 2.25 0 0121 11.25v7.5" />
                        </svg>
                        <span>Draw Date: {{ $raffle->draw_date->format('F j, Y') }}</span>
                    </div>
                </div>
            </div>

            <div class="border border-gray-200 rounded-xl p-4 mb-8 flex items-start space-x-3 bg-gray-50/50">
                <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 text-gray-400 shrink-0">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                </svg>
                <p class="text-sm text-gray-600 text-left leading-relaxed">
                    Your tickets have been sent to <strong class="text-gray-900">{{ $user->email }}</strong>
                </p>
            </div>

            <div class="space-y-3">
                <a href="#" class="w-full flex items-center justify-center space-x-2 bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3.5 px-4 rounded-xl transition duration-200 shadow-md shadow-blue-200 hover:shadow-lg">
                    <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" />
                    </svg>
                    <span>View My Raffles</span>
                </a>

                <button class="w-full flex items-center justify-center space-x-2 bg-transparent text-blue-600 hover:bg-blue-50 font-medium py-3 px-4 rounded-xl transition duration-200">
                    <svg xmlns="[http://www.w3.org/2000/svg](http://www.w3.org/2000/svg)" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M7.217 10.907a2.25 2.25 0 100 2.186m0-2.186c.18.324.287.696.345 1.084m-.345-1.084c-.18.324-.287.696-.345 1.084m0 0a2.25 2.25 0 100 2.186m0-2.186c.18.324.287.696.345 1.084m.345-1.084a2.25 2.25 0 100-2.186m0 0c0-1.103-.81-2.014-1.884-2.153m0 0c1.074-.139 1.884-1.05 1.884-2.153m0 0a2.25 2.25 0 100-2.186m0 2.186c0 1.103-.81 2.014-1.884 2.153" />
                    </svg>
                    <span>Share this raffle with friends</span>
                </button>
            </div>

        </div>
    </div>
</div>
@endsection
