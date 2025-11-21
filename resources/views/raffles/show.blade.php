{{-- resources/views/raffles/show.blade.php --}}

@extends('layouts.app')

@section('content')

    <div x-data="ticketSelectionHandler({{ Js::from($raffleDetails['all_tickets']) }}, {{ $ticketPrice }})">

        {{-- Cabecera de la Vista --}}
        <div class="bg-white dark:bg-gray-900 shadow-sm sticky top-0 z-10 sm:relative">
            <div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8">
                <div class="flex items-center justify-between h-16">
                    <a href="{{ route('raffles.index') }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                    </a>
                    <h1 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Raffle Details</h1>
                    <div class="flex items-center space-x-2">
                        <button class="text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                           <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8.684 13.342C8.886 12.938 9 12.482 9 12s-.114-.938-.316-1.342m0 2.684a3 3 0 110-2.684m0 2.684l6.632 3.316m-6.632-6l6.632-3.316m0 0a3 3 0 105.367-2.684 3 3 0 00-5.367-2.684zm0 9.316a3 3 0 105.367 2.684 3 3 0 00-5.367-2.684z"></path></svg>
                        </button>
                        <button class="text-gray-600 dark:text-gray-400 hover:text-red-500 dark:hover:text-red-400">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4.318 6.318a4.5 4.5 0 000 6.364L12 20.364l7.682-7.682a4.5 4.5 0 00-6.364-6.364L12 7.636l-1.318-1.318a4.5 4.5 0 00-6.364 0z"></path></svg>
                        </button>
                    </div>
                </div>
            </div>
        </div>

        {{-- Contenido Principal --}}
        <div class="max-w-2xl mx-auto pb-40 bg-white dark:bg-gray-800">
            {{-- Sección de Imagen del Premio --}}
            <div class="relative">
                 <img src="{{ $raffleDetails['image_url'] }}" alt="{{ $raffleDetails['name'] }}" class="w-full h-64 object-cover">
                @if($raffleDetails['is_premium'])
                <span class="absolute top-4 left-4 bg-yellow-400 text-yellow-800 text-xs font-semibold px-2.5 py-1 rounded">PREMIUM</span>
                @endif
                <span class="absolute bottom-4 left-4 bg-black bg-opacity-50 text-white text-xs font-semibold px-2.5 py-1 rounded">Ends in {{ $raffleDetails['days_remaining'] }} days</span>
            </div>

            <div class="p-4 space-y-6">
                {{-- Título y Descripción Corta --}}
                <div>
                    <h2 class="text-2xl font-bold text-gray-900 dark:text-gray-100">Win a {{ $raffleDetails['year'] }} {{ $raffleDetails['name'] }}</h2>
                    <p class="mt-1 text-sm text-gray-600 dark:text-gray-400">{{ $raffleDetails['short_description'] }}</p>
                </div>

                {{-- Fecha de Sorteo y Precio del Ticket --}}
                <div class="flex justify-between items-center text-sm">
                    <div class="text-gray-700 dark:text-gray-300">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Draw Date</span>
                        {{ $raffleDetails['draw_date_formatted'] }}
                    </div>
                    <div class="text-blue-600 dark:text-blue-400 text-right">
                        <span class="block text-xs text-gray-500 dark:text-gray-400">Ticket Price</span>
                        <span class="font-semibold text-lg" x-text="formatCurrency(ticketPrice)"></span>
                    </div>
                </div>

                {{-- Barra de Progreso de Tickets --}}
                @php
                    $percentageSold = ($raffleDetails['total_tickets'] > 0 ? ($raffleDetails['sold_tickets'] / $raffleDetails['total_tickets']) * 100 : 0);
                    $remainingTickets = $raffleDetails['total_tickets'] - $raffleDetails['sold_tickets'];
                @endphp
                <div>
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mb-1">
                        <span>Tickets Available: {{ number_format($raffleDetails['total_tickets']) }} total</span>
                        <span>{{ round($percentageSold) }}% sold</span>
                    </div>
                    <div class="w-full bg-gray-200 dark:bg-gray-700 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ $percentageSold }}%;"></div>
                    </div>
                    <div class="flex justify-between text-xs text-gray-500 dark:text-gray-400 mt-1">
                        <span>{{ number_format($raffleDetails['sold_tickets']) }} sold</span>
                        <span>{{ number_format($remainingTickets) }} remaining</span>
                    </div>
                </div>

                {{-- Iconos de Características --}}
                <div class="grid grid-cols-4 gap-x-1 sm:gap-x-2 text-center">
                    @foreach($raffleDetails['features'] as $feature)
                    <div class="flex flex-col items-center space-y-1 py-2">
                        {!! $feature['icon_svg'] !!}
                        <span class="text-xs text-gray-600 dark:text-gray-400 leading-tight">{{ $feature['text'] }}</span>
                    </div>
                    @endforeach
                </div>

                {{-- Sección de Selección de Números de Ticket --}}
                <div class="border-t border-gray-200 dark:border-gray-700 pt-6">
                   <div class="relative overflow-hidden shadow-transition border-t border-gray-200 dark:border-gray-700 pt-6">
                    <h3 class="text-md font-semibold text-gray-900 dark:text-gray-100 mb-1">Select Your Ticket Numbers</h3>
                    <div class="flex items-center space-x-4 text-xs text-gray-500 dark:text-gray-400 mb-3">
                        <div class="flex items-center"><span class="w-3 h-3 bg-green-500 rounded-sm mr-1.5"></span>Available</div>
                        <div class="flex items-center"><span class="w-3 h-3 bg-red-500 rounded-sm mr-1.5"></span>Sold</div>
                        <div class="flex items-center"><span class="w-3 h-3 bg-yellow-400 rounded-sm mr-1.5"></span>Selected</div>
                    </div>

                    <div class="relative overflow-hidden">
                        <div class="grid grid-cols-5 gap-1 sm:gap-2"
                            :key="currentPage"
                            :class="[
                                'transition duration-300 ease-in-out transform',
                                slideDirection === 'forward'
                                    ? 'enter-from:translate-x-full enter-to:translate-x-0 leave-from:translate-x-0 leave-to:-translate-x-full'
                                    : 'enter-from:-translate-x-full enter-to:translate-x-0 leave-from:translate-x-0 leave-to:translate-x-full',
                                'enter-from:opacity-0 enter-to:opacity-100 leave-from:opacity-100 leave-to:opacity-0'
                            ]"
                            x-transition:enter
                            x-transition:leave>

                            <template x-for="ticket in currentSetOfTickets" :key="ticket.id">
                                <button type="button"
                                        @click="toggleTicket(ticket)"
                                        :disabled="ticket.status === 'sold'"
                                        :class="{
                                            'bg-green-500 hover:bg-green-600 text-white': ticket.status === 'available' && !isSelected(ticket.id),
                                            'bg-red-500 cursor-not-allowed text-red-200 opacity-70': ticket.status === 'sold',
                                            'bg-yellow-400 hover:bg-yellow-500 text-yellow-800': isSelected(ticket.id)
                                        }"
                                        class="font-semibold py-2 sm:py-2.5 rounded-md text-xs sm:text-sm transition-colors duration-150 ease-in-out text-center">
                                    <span x-text="ticket.number" class="block"></span>
                                </button>
                            </template>

                            <template x-if="currentSetOfTickets.length > 0 && currentSetOfTickets.length < itemsPerPage">
                                <template x-for="i in (itemsPerPage - currentSetOfTickets.length)" :key="'empty-' + i">
                                    <div class="py-2 sm:py-2.5 rounded-md"></div> {{-- Placeholder para mantener altura uniforme --}}
                                </template>
                            </template>
                        </div>
                    </div>

                    <div class="flex justify-between mt-4">
                        <button type="button" @click="previousPage()" x-show="canGoPreviousPage"
                                class="text-blue-600 dark:text-blue-400 text-sm font-semibold py-2 px-4 rounded-md hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors duration-150 ease-in-out flex items-center">
                            <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                            Anterior
                        </button>

                        <div x-show="!canGoPreviousPage && canGoNextPage" class="flex-grow"></div>

                        <button type="button" @click="nextPage()" x-show="canGoNextPage"
                                class="text-blue-600 dark:text-blue-400 text-sm font-semibold py-2 px-4 rounded-md hover:bg-blue-50 dark:hover:bg-gray-700 transition-colors duration-150 ease-in-out flex items-center">
                            Siguiente
                            <svg class="inline w-4 h-4 ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path></svg>
                        </button>
                    </div>
                </div>
                </div>

                {{-- Resumen de Selección de Ticket --}}
                <div class="border-t border-gray-200 dark:border-gray-700 pt-6 space-y-4">
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-1">Your selected numbers:</p>
                        <div class="flex flex-wrap gap-2 items-center">
                            <template x-if="selectedTicketNumbers.length === 0">
                                <span class="text-xs text-gray-500 dark:text-gray-400">No numbers selected.</span>
                            </template>
                            <template x-for="ticketNum in selectedTicketNumbers" :key="ticketNum">
                                <span class="bg-yellow-400 text-yellow-800 text-xs font-semibold px-2 py-1 rounded" x-text="ticketNum"></span>
                            </template>
                            <button @click="addRandomAvailableTicket()" type="button" class="text-blue-600 dark:text-blue-400 text-xs font-semibold border border-blue-500 dark:border-blue-400 rounded px-2 py-0.5 hover:bg-blue-50 dark:hover:bg-gray-700">+ Add More</button>
                        </div>
                    </div>
                    <div>
                        <p class="text-sm font-medium text-gray-900 dark:text-gray-100 mb-1">Or select quantity:</p>
                        <div class="flex items-center justify-between">
                            <div class="flex items-center">
                                <button @click="decrementQuantity()" type="button" class="p-1.5 border border-gray-300 dark:border-gray-600 rounded-l-md text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M20 12H4"></path></svg>
                                </button>
                                <input type="text" :value="selectedTicketNumbers.length" readonly class="w-10 text-center border-t border-b border-gray-300 dark:border-gray-600 bg-white dark:bg-gray-800 text-gray-900 dark:text-gray-100 text-sm">
                                <button @click="incrementQuantity()" type="button" class="p-1.5 border border-gray-300 dark:border-gray-600 rounded-r-md text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path></svg>
                                </button>
                            </div>
                            <div class="text-right">
                                <span class="text-sm text-gray-500 dark:text-gray-400">Total:</span>
                                <span class="text-xl font-bold text-gray-900 dark:text-gray-100" x-text="formatCurrency(totalPrice)"></span>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Detalles del Premio --}}
                <div x-data="{ open: false }" class="border-t border-gray-200 dark:border-gray-700 pt-6">
                    <h3 class="text-md font-semibold text-gray-900 dark:text-gray-100 mb-2">Prize Details</h3>
                    <div class="text-sm text-gray-600 dark:text-gray-400 space-y-2">
                        <p :class="open ? '' : 'line-clamp-3'">{{ $raffleDetails['prize_details_long'] }}</p>
                    </div>
                    <button @click="open = !open" type="button" class="mt-2 text-blue-600 dark:text-blue-400 text-sm font-semibold hover:underline">
                        <span x-show="!open">Read More</span>
                        <span x-show="open">Read Less</span>
                        <svg x-show="!open" class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path></svg>
                        <svg x-show="open" class="inline w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 15l7-7 7 7"></path></svg>
                    </button>
                </div>
            </div>
        </div>

        {{-- Barra de Acción Fija en la parte inferior --}}
        <div class="fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 p-4 shadow-top-md z-20">
            <div class="max-w-2xl mx-auto flex justify-between items-center">
                <div>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Your Selection</p>
                    <p class="font-semibold text-gray-900 dark:text-gray-100">
                        <span x-text="selectedTicketNumbers.length"></span> Tickets • <span x-text="formatCurrency(totalPrice)"></span>
                    </p>
                </div>
                <button type="button" class="bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-6 rounded-lg text-sm shadow-md">
                    Proceed to Payment
                </button>
            </div>
        </div>

    </div> {{-- Fin del DIV con X-DATA --}}

    <style>
        .shadow-top-md {
            box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.1), 0 -2px 4px -1px rgba(0, 0, 0, 0.06);
        }
        .dark .shadow-top-md {
             box-shadow: 0 -4px 6px -1px rgba(255, 255, 255, 0.05), 0 -2px 4px -1px rgba(255, 255, 255, 0.03);
        }
        .shadow-transition {
        box-shadow: inset 20px 0 20px -20px rgba(0, 0, 0, 0.05);
        }
    </style>

<script>
function ticketSelectionHandler(allTicketsData, ticketPrice) {
    if (!Array.isArray(allTicketsData)) {
        console.warn("No se proporcionaron tickets válidos.");
        allTicketsData = [];
    }

    return {
        allTickets: allTicketsData.map(ticket => ({ ...ticket, isSelected: false })),
        selectedTicketNumbers: [],
        ticketPrice: parseFloat(ticketPrice) || 0,

        // Slide de tickets
        itemsPerPage: 20,
        currentPage: 0,
        slideDirection: 'forward',

        init() {
            console.log('Alpine INIT: Tickets cargados:', this.allTickets.length);
        },

        // Pagina actual de 20 tickets
        get currentSetOfTickets() {
            const start = this.currentPage * this.itemsPerPage;
            const end = start + this.itemsPerPage;
            return this.allTickets.slice(start, end);
        },

        get canGoNextPage() {
            return (this.currentPage + 1) * this.itemsPerPage < this.allTickets.length;
        },

        get canGoPreviousPage() {
            return this.currentPage > 0;
        },

        nextPage() {
            if (this.canGoNextPage) {
                this.slideDirection = 'forward';
                this.currentPage++;
            }
        },

        previousPage() {
            if (this.canGoPreviousPage) {
                this.slideDirection = 'backward';
                this.currentPage--;
            }
        },

        toggleTicket(ticket) {
            if (!ticket || ticket.status === 'sold') return;

            const ticketId = ticket.id;
            const index = this.selectedTicketNumbers.indexOf(ticketId);

            if (index > -1) {
                this.selectedTicketNumbers.splice(index, 1);
            } else {
                this.selectedTicketNumbers.push(ticketId);
            }
        },

        isSelected(ticketId) {
            return this.selectedTicketNumbers.includes(ticketId);
        },

        addRandomAvailableTicket() {
            const available = this.allTickets.filter(t =>
                t.status === 'available' && !this.isSelected(t.id)
            );
            if (available.length > 0) {
                const random = available[Math.floor(Math.random() * available.length)];
                this.toggleTicket(random);
            }
        },

        incrementQuantity() {
            this.addRandomAvailableTicket();
        },

        decrementQuantity() {
            if (this.selectedTicketNumbers.length > 0) {
                const lastId = this.selectedTicketNumbers.pop();
            }
        },

        get totalPrice() {
            return this.selectedTicketNumbers.length * this.ticketPrice;
        },

        formatCurrency(value) {
            const num = parseFloat(value);
            return isNaN(num) ? '$0.00' : '$' + num.toFixed(2);
        }
    };
}
</script>
@endsection
