@extends('layouts.app') {{-- O tu layout principal --}}

@section('content')
<div id="checkout-wrapper" class="bg-gray-100 dark:bg-gray-900 min-h-screen relative">
    {{-- Cabecera Fija de Checkout --}}
    <div class="bg-white dark:bg-gray-800 shadow-sm sticky top-0 z-20 sm:relative">
        <div class="max-w-md mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ url()->previous() }}" class="text-gray-600 dark:text-gray-400 hover:text-gray-800 dark:hover:text-gray-200">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path></svg>
                </a>
                <h1 class="text-lg font-semibold text-gray-900 dark:text-gray-100">Checkout</h1>
                <div class="flex items-center text-xs text-green-600 dark:text-green-400 font-medium">
                    <svg class="w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path></svg>
                    Secure Payment
                </div>
            </div>
        </div>
    </div>

    {{-- Contenido Principal del Checkout --}}
    <div id="main-content" class="max-w-md mx-auto pt-2 px-4 sm:px-6 lg:px-8">

        {{-- Order Summary --}}
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-4 md:p-6 mb-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Order Summary</h2>
            <div class="flex items-start space-x-4 mb-4">
                <img src="{{ $orderSummary['raffle_image_url'] }}" alt="{{ $orderSummary['raffle_name'] }}" class="w-16 h-16 object-cover rounded-md flex-shrink-0">
                <div>
                    <h3 class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $orderSummary['raffle_name'] }}</h3>
                    <p class="text-xs text-gray-500 dark:text-gray-400">Draw Date: {{ $orderSummary['draw_date'] }}</p>
                </div>
            </div>
            <div class="mb-3">
                <div class="flex justify-between items-center">
                    <p class="text-sm text-gray-700 dark:text-gray-300">Selected Tickets:</p>
                    <p class="text-sm font-medium text-gray-900 dark:text-gray-100">{{ $orderSummary['ticket_count'] }} tickets</p>
                </div>
                <div class="flex flex-wrap gap-1 mt-1">
                    @foreach($orderSummary['selected_tickets'] as $ticketNumber)
                        <span class="bg-yellow-400 text-yellow-800 text-xs font-semibold px-2 py-0.5 rounded">{{ $ticketNumber }}</span>
                    @endforeach
                </div>
            </div>
            <div class="flex items-center text-blue-600 dark:text-blue-400 hover:underline text-xs font-medium mb-4 cursor-pointer">
                <svg class="w-3 h-3 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536m-2.036-5.036a2.5 2.5 0 113.536 3.536L6.5 21.036H3v-3.572L16.732 3.732z"></path></svg>
                Edit Selection
            </div>
            <div class="border-t border-gray-200 dark:border-gray-700 pt-3">
                <div class="flex justify-between text-sm text-gray-700 dark:text-gray-300 mb-1">
                    <span>Price per ticket:</span>
                    <span>${{ number_format($orderSummary['price_per_ticket'], 2) }}</span>
                </div>
                <div class="flex justify-between text-lg font-semibold text-gray-900 dark:text-gray-100">
                    <span>Total:</span>
                    <span>${{ number_format($orderSummary['total_price'], 2) }}</span>
                </div>
            </div>
        </div>

        {{-- Your Information --}}
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-4 md:p-6 mb-6">
    <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Your Information</h2>
    <div class="space-y-4">

        {{-- Full Name --}}
        <div>
            <label for="full_name" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Full Name *</label>
            <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 focus-within:ring-2 focus-within:ring-blue-500">
                <span class="px-3 text-gray-400 dark:text-gray-300">
                    <i class="fas fa-user"></i>
                </span>
                <input type="text" name="full_name" id="full_name"
                       class="w-full py-2.5 pr-3 bg-transparent focus:outline-none text-sm text-gray-900 dark:text-gray-200 placeholder-gray-400 dark:placeholder-gray-500"
                       placeholder="Enter your full name" required>
            </div>
        </div>

        {{-- Email --}}
        <div>
            <label for="email" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email Address *</label>
            <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 focus-within:ring-2 focus-within:ring-blue-500">
                <span class="px-3 text-gray-400 dark:text-gray-300">
                    <i class="fas fa-envelope"></i>
                </span>
                <input type="email" name="email" id="email"
                       class="w-full py-2.5 pr-3 bg-transparent focus:outline-none text-sm text-gray-900 dark:text-gray-200 placeholder-gray-400 dark:placeholder-gray-500"
                       placeholder="email@example.com" required>
            </div>
            <p class="mt-1 text-xs text-gray-500 dark:text-gray-400">We'll send your ticket confirmation to this email</p>
        </div>

        {{-- WhatsApp --}}
        <div>
            <label for="whatsapp" class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">WhatsApp Number (Optional)</label>
            <div class="flex items-center border border-gray-300 dark:border-gray-600 rounded-md bg-white dark:bg-gray-700 focus-within:ring-2 focus-within:ring-green-500">
                <span class="px-3 text-green-500 dark:text-green-400">
                    <i class="fab fa-whatsapp"></i>
                </span>
                <input type="tel" name="whatsapp" id="whatsapp"
                       class="w-full py-2.5 pr-3 bg-transparent focus:outline-none text-sm text-gray-900 dark:text-gray-200 placeholder-gray-400 dark:placeholder-gray-500"
                       placeholder="+1 (___) ___-____">
            </div>
        </div>

    </div>
</div>

        {{-- Payment Method --}}
        <div class="bg-white dark:bg-gray-800 shadow-md rounded-lg p-4 md:p-6">
            <h2 class="text-lg font-semibold text-gray-900 dark:text-gray-100 mb-4">Payment Method</h2>
            {{-- Pestañas --}}
            <div class="mb-4 border-b border-gray-200 dark:border-gray-700">
                <nav class="-mb-px flex space-x-4 sm:space-x-8" aria-label="Tabs">
                        {{-- Botón: Transferencia Bancaria --}}
                        <button type="button" class="inline-flex items-center py-3 px-4 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-blue-600 hover:border-blue-500 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:border-blue-400 transition-colors">
                            <i class="fas fa-university mr-2 text-blue-500"></i>
                            Bank Transfer
                        </button>
                        {{-- Botón: OXXO Pay --}}
                        <button type="button" class="inline-flex items-center py-3 px-4 border-b-2 border-transparent text-sm font-medium text-gray-500 hover:text-blue-600 hover:border-blue-500 dark:text-gray-400 dark:hover:text-blue-400 dark:hover:border-blue-400 transition-colors">
                            <i class="fas fa-store mr-2 text-yellow-500"></i>
                            OXXO Pay
                        </button>
                </nav>
            </div>

            {{-- Contenido de Pestañas --}}
            <div>

                {{-- Pestaña Transferencia Bancaria --}}
                <div x-show="activeTab === 'bank'"  x-cloak class="space-y-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Make a bank transfer using the following details. Once done, upload your proof of payment below.
                    </p>
                    <div class="bg-gray-100 dark:bg-gray-700 rounded-lg p-4 text-sm text-gray-800 dark:text-gray-200">
                        <p><strong>Bank Name:</strong> Banorte</p>
                        <p><strong>Account Number:</strong> 0123456789</p>
                        <p><strong>CLABE:</strong> 123456789012345678</p>
                        <p><strong>Account Holder:</strong> Raffles S.A. de C.V.</p>
                    </div>


                {{-- Pestaña OXXO Pay --}}
                <div x-show="activeTab === 'oxxo'"  x-cloak class="space-y-4">
                    <p class="text-sm text-gray-600 dark:text-gray-400">
                        Use the following reference number to pay at any OXXO store. Save your receipt and upload a photo below.
                    </p>
                    <div class="bg-yellow-100 dark:bg-yellow-800 rounded-lg p-4 text-center text-lg font-semibold text-yellow-900 dark:text-yellow-200">
                        2374 9871 1123 4443
                    </div>
                    <p class="text-xs text-gray-500 dark:text-gray-400 text-center">
                        This reference is valid for 72 hours. Payments take up to 48h to be confirmed.
                    </p>

                </div>
                       <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Send comprobant via WhatsApp</label>
                            <a href="https://wa.me/521XXXXXXXXXX?text=Hola,%20adjunto%20mi%20comprobante%20de%20transferencia%20para%20la%20rifa."
                            target="_blank"
                            class="inline-flex w-full items-center px-4 py-2 bg-green-500 hover:bg-green-600 text-white text-sm font-semibold rounded-lg shadow-md transition duration-150">
                                <i class="fab fa-whatsapp text-lg mr-2"></i>
                                Enviar vía WhatsApp
                            </a>
                        </div>
            </div>
        </div>
    </div>

    {{-- Barra de Acción Fija Inferior --}}
<div id="fixed-bottom-bar" class="fixed bottom-0 left-0 right-0 bg-white dark:bg-gray-800 border-t border-gray-200 dark:border-gray-700 p-4 shadow-top-md z-20">            <div class="flex justify-between items-center mb-2 text-sm">
                <span class="text-gray-700 dark:text-gray-300">Total Amount</span>
                <span class="font-semibold text-gray-900 dark:text-gray-100">${{ number_format($orderSummary['total_price'], 2) }}</span>
            </div>
            <div class="flex justify-between items-center text-xs text-gray-500 dark:text-gray-400 mb-3">
                <span>{{ $orderSummary['ticket_count'] }} Tickets</span>
                <span>Draw: {{ $orderSummary['draw_date'] }}</span>
            </div>
            <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white font-semibold py-3 px-4 rounded-lg shadow-md flex items-center justify-center text-sm">
                <svg class="w-5 h-5 mr-2 -ml-1" fill="none" stroke="currentColor" viewBox="0 0 24 24" xmlns="http://www.w3.org/2000/svg"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                Confirm and Join Raffle
            </button>
            <p class="mt-2 text-center text-xs text-gray-500 dark:text-gray-400">You'll receive your numbers by email</p>
        </div>
    </div>
</div>

{{-- Estilos para la sombra del footer --}}
<style>
    .shadow-top-md {
        box-shadow: 0 -4px 6px -1px rgba(0, 0, 0, 0.1), 0 -2px 4px -1px rgba(0, 0, 0, 0.06);
    }
    .dark .shadow-top-md {
         box-shadow: 0 -4px 6px -1px rgba(255, 255, 255, 0.05), 0 -2px 4px -1px rgba(255, 255, 255, 0.03);
    }
</style>
@endsection

@push('scripts') {{-- O donde cargues tus scripts de Alpine --}}
<script>
    function adjustPaddingForBottomBar() {
        const bar = document.getElementById('fixed-bottom-bar');
        const wrapper = document.getElementById('main-content'); // CAMBIO A main-content

        if (bar && wrapper) {
            const barHeight = bar.offsetHeight;
            wrapper.style.paddingBottom = `${barHeight + 32}px`; // +32 para espacio extra visible
        }
    }

    window.addEventListener('load', adjustPaddingForBottomBar);
    window.addEventListener('resize', adjustPaddingForBottomBar);

    const observerTarget = document.getElementById('fixed-bottom-bar');
    if (observerTarget) {
        new ResizeObserver(() => adjustPaddingForBottomBar()).observe(observerTarget);
    }
</script>
@endpush
