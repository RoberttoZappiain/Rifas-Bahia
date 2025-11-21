<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;
use Illuminate\Support\Facades\Auth; // Para obtener datos del usuario autenticado

class CheckoutController extends Controller
{
    public function index(): View
    {
        // En una aplicación real, estos datos vendrían de la sesión,
        // de la base de datos, o de la página anterior.
        // También necesitarías la información de la rifa específica.
        $orderSummary = [
            'raffle_name' => 'BMW 2025 Sport Motorcycle Raffle',
            // Necesitarás una imagen miniatura para el checkout
            'raffle_image_url' => 'https://soymotero.net/wp-content/uploads/2022/09/zavj5xycsbdotkywxbiacvhjli.jpg',
            'draw_date' => 'June 1, 2025',
            'selected_tickets' => ['004', '009', '017'], // Ejemplo de tickets seleccionados
            'ticket_count' => 3,
            'price_per_ticket' => 5.00,
            'total_price' => 15.00,
        ];


        // Aquí podrías pre-rellenar más datos del usuario si los tienes.

        return view('checkout.index', compact('orderSummary'));
    }
}
