<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\View\View;

class RaffleController extends Controller
{
    public function index(): View
    {
        // Datos de ejemplo para el sorteo principal
        $featuredRaffle = [
            'name' => 'BMW S 1000 RR 2025',
            'draw_date' => 'June 30, 2025',
            'ticket_price' => 25.00,
            // Imagen de ejemplo para BMW S 1000 RR
            'image_url' => 'https://soymotero.net/wp-content/uploads/2022/09/zavj5xycsbdotkywxbiacvhjli.jpg',
            'tickets_sold' => 3245,
            'total_tickets' => 5000,
            'remaining_tickets' => 1755,
            'ends_in_days' => 15,
        ];

        // Datos de ejemplo para "Mis Sorteos"
        $myRaffles = [
            [
                'name' => 'MacBook Pro 16"',
                'ticket_number' => '#0472',
                'status' => 'Pending',
                // Imagen de ejemplo para MacBook Pro 16"
                'image_url' => 'https://nordicelectronics.dk/images/63rdbatch/Apple-MacBook-Pro-16-M4-Max-16-core-CPU-40-core-GPU-48GB-1TB-Space-Black-MX313DK-A-5-p.jpg',
            ],
            [
                'name' => 'PlayStation 5',
                'ticket_number' => '#2194',
                'status' => 'Not Won',
                // Imagen de ejemplo para PlayStation 5
                'image_url' => 'https://comprarmag.com/wp-content/uploads/2024/06/3061f58f-997b-05bf-2d65-c57a897ba39a.png',
            ],
        ];

        // Datos de ejemplo para "Sorteos Pasados"
        $pastRaffles = [
            [
                'name' => 'BMW S 1000 RR 2020',
                'winner_name' => 'Michael T.',
                // Avatar generado para Michael T.
                'winner_avatar_url' => 'https://ui-avatars.com/api/?name=Michael+T&size=40&background=random',
                // Imagen de ejemplo para Tesla Model 3
                'image_url' => 'https://www.moto1pro.com/sites/default/files/bmw-s-1000-rr-2020.jpg',
            ],
            [
                'name' => 'iPhone 15 Pro Max',
                'winner_name' => 'Sarah K.',
                // Avatar generado para Sarah K.
                'winner_avatar_url' => 'https://ui-avatars.com/api/?name=Sarah+K&size=40&background=random',
                // Imagen de ejemplo para iPhone 15 Pro Max
                'image_url' => 'https://store.storeimages.cdn-apple.com/4982/as-images.apple.com/is/iphone-15-pro-finish-select-202309-6-7inch-naturaltitanium?wid=5120&hei=2880&fmt=p-jpg&qlt=80&.v=1692845702708',
            ],
        ];

        return view('raffles.index', compact('featuredRaffle', 'myRaffles', 'pastRaffles'));
    }

public function show($id): View
    {
        $raffleDetails = [
            'id' => $id,
            'name' => 'BMW Sport Motorcycle',
            'year' => '2025',
            'is_premium' => true,
            'days_remaining' => 15,
            'image_url' => 'https://soymotero.net/wp-content/uploads/2022/09/zavj5xycsbdotkywxbiacvhjli.jpg',
            'short_description' => 'Brand new BMW S 1000 RR with premium features and accessories',
            'draw_date_formatted' => 'June 1, 2025',
            'ticket_price' => 25.00,
            'total_tickets' => 1000,
            'sold_tickets' => 650, // Para la barra de progreso
            'features' => [
                [
                    'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-green-500"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>',
                    'text' => '100% Secure'
                ],
                [
                    'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-yellow-500"><path stroke-linecap="round" stroke-linejoin="round" d="M16.5 10.5V6.75a4.5 4.5 0 10-9 0v3.75m-.75 11.25h10.5a2.25 2.25 0 002.25-2.25v-6.75a2.25 2.25 0 00-2.25-2.25H6.75a2.25 2.25 0 00-2.25 2.25v6.75a2.25 2.25 0 002.25 2.25z" /></svg>', // Un icono de candado diferente o insignia
                    'text' => 'Verified Raffle'
                ],
                [
                    'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-blue-500"><path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106A48.354 48.354 0 0012 5.25c-2.292 0-4.515.384-6.625.987-.565.058-.987.538-.987 1.106v.958m12 3.823v2.625c0 .621-.504 1.125-1.125 1.125H4.5A1.125 1.125 0 013.375 15v-2.625m13.125 0V11.25a2.25 2.25 0 00-2.25-2.25H5.25A2.25 2.25 0 003 11.25v.625" /></svg>',
                    'text' => 'Free Delivery'
                ],
                [
                    'icon_svg' => '<svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-5 h-5 text-gray-500"><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 14.25v-2.625a3.375 3.375 0 00-3.375-3.375h-1.5A1.125 1.125 0 0113.5 7.125v-1.5a3.375 3.375 0 00-3.375-3.375H8.25m2.25 0V5.25m0 0A2.25 2.25 0 008.25 3m-3.75 0A2.25 2.25 0 008.25 5.25m0 0V21m0 0h6.75m-6.75 0H8.25m0 0v-2.25m0 2.25c0 1.328.788 2.53 2.024 2.978V15.04A2.51 2.51 0 0010.275 13m0-3.375V5.625c0-1.011.626-1.865 1.514-2.175M15.375 3c-.214 0-.423.02-.631.056M15.375 21V9.356c0-1.011-.626-1.865-1.514-2.175M15.375 3V5.25m0 0A2.25 2.25 0 0117.625 3m3.75 0A2.25 2.25 0 0117.625 5.25m0 0V21m0 0h-6.75m6.75 0h-1.875m0 0v-2.25m0 2.25c0 1.328-.788 2.53-2.024 2.978V15.04A2.51 2.51 0 0113.725 13m0-3.375V5.625c0-1.011-.626-1.865-1.514-2.175M8.25 3v2.25m0 0c0 .921.402 1.762 1.047 2.319M8.25 3c.214 0 .423.02.631.056m0 0A2.25 2.25 0 006.375 3m-3.75 0A2.25 2.25 0 006.375 5.25m0 0V21" /></svg>', // Icono de balanza
                    'text' => 'Legal Raffle'
                ],
            ],
            'prize_details_long' => 'Win the ultimate thrill machine – a brand new 2025 BMW S 1000 RR sport motorcycle. This premium bike features cutting-edge technology, 205 HP engine, and comes with full manufacturer warranty. The winner will receive the motorcycle with all taxes paid.',
            'all_tickets' => $this->generateAllTickets(1000, 650),
        ];

        $ticketPrice = $raffleDetails['ticket_price'];

        return view('raffles.show', compact('raffleDetails', 'ticketPrice'));
    }

    private function generateAllTickets(int $totalTickets, int $numSold): array
    {
        // ... (código de generateAllTickets sin cambios) ...
        $tickets = [];
        $soldIndexes = [];

        if ($numSold > 0 && $numSold <= $totalTickets) {
            while(count($soldIndexes) < $numSold) {
                $randomIndex = rand(1, $totalTickets);
                if (!in_array($randomIndex, $soldIndexes)) {
                    $soldIndexes[] = $randomIndex;
                }
            }
        }

        for ($i = 1; $i <= $totalTickets; $i++) {
            $number_length = strlen((string)$totalTickets);
            $number = str_pad($i, $number_length, '0', STR_PAD_LEFT);

            $tickets[] = [
                'id' => $number,
                'number' => $number,
                'status' => in_array($i, $soldIndexes) ? 'sold' : 'available',
            ];
        }
        return $tickets;
    }
}
