@extends('layouts.app')

@section('content')
<div class="bg-white min-h-screen text-gray-900 font-sans">

    {{-- Header --}}
    <div class="flex items-center justify-between px-6 py-2 border-b">
        <h1 class="text-blue-900 font-bold text-2xl">Riffas Bahia ®</h1>
        <div class="flex items-center py-5">
            <i class="far fa-bell text-gray-500 text-1xl"></i>
            <i class="far fa-user-circle text-gray-500 text-1xl ml-4"></i> <!-- Separación manual -->
        </div>
    </div>

    {{-- Featured Raffle --}}
   <div class="relative">
    <img src="{{ $featuredRaffle['image_url'] }}" alt="{{ $featuredRaffle['name'] }}" class="w-full h-40 object-cover rounded-b-xl">

    <div class="absolute inset-0 bg-gradient-to-t from-black/80 to-transparent px-6 py-8 flex flex-col justify-end text-white">
        <h2 class="text-2xl md:text-3xl font-extrabold drop-shadow">
            {{ $featuredRaffle['name'] }}
        </h2>
        <p class="text-base md:text-lg flex items-center gap-2 mt-2 drop-shadow">
            <i class="far fa-calendar-alt text-xl"></i>
            Draw: {{ $featuredRaffle['draw_date'] }}
        </p>
    </div>
</div>

    <div class="px-6 py-6 space-y-6">
        <div class="flex justify-between items-center">
            <div>
                <p class="text-sm text-gray-500">Ticket Price</p>
                <p class="text-xl font-bold">${{ number_format($featuredRaffle['ticket_price'], 2) }}</p>
            </div>
            <button class="bg-blue-600 text-white px-6 py-3 rounded-xl font-semibold text-sm">Enter Now</button>
        </div>

        <div class="flex items-center justify-center gap-3 text-blue-600 font-medium">
            <i class="fas fa-ticket-alt text-xl"></i>
            <a href="#" class="underline text-lg">Check My Number</a>
        </div>

        <div>
            <div class="flex justify-between text-sm">
                <span>Tickets Sold: {{ number_format($featuredRaffle['tickets_sold']) }}/{{ number_format($featuredRaffle['total_tickets']) }}</span>
                <span>{{ round(($featuredRaffle['tickets_sold'] / $featuredRaffle['total_tickets']) * 100) }}%</span>
            </div>
            <div class="w-full bg-gray-200 h-3 rounded-full mt-2">
                <div class="bg-blue-600 h-3 rounded-full" style="width: {{ ($featuredRaffle['tickets_sold'] / $featuredRaffle['total_tickets']) * 100 }}%"></div>
            </div>
            <div class="flex justify-between text-xs text-gray-500 mt-2">
                <span>Remaining: {{ number_format($featuredRaffle['remaining_tickets']) }} tickets</span>
                <span>Ends in: {{ $featuredRaffle['ends_in_days'] }} days</span>
            </div>
        </div>

        {{-- My Raffles --}}
        <div>
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-xl">My Raffles</h3>
                <a href="#" class="text-sm text-blue-600">View All</a>
            </div>
            <div class="space-y-4">
                @foreach ($myRaffles as $raffle)
                <div class="flex items-center bg-gray-100 rounded-xl p-4">
                    <img src="{{ $raffle['image_url'] }}" alt="{{ $raffle['name'] }}" class="w-16 h-16 rounded-xl object-cover">
                    <div class="ml-4 flex-1">
                        <p class="font-medium text-base">{{ $raffle['name'] }}</p>
                        <p class="text-sm text-gray-500">Ticket {{ $raffle['ticket_number'] }}</p>
                    </div>
                    @if ($raffle['status'] === 'Pending')
                        <span class="text-yellow-500 text-sm flex items-center gap-2"><i class="fas fa-hourglass-half text-lg"></i> Pending</span>
                    @else
                        <span class="text-red-500 text-sm flex items-center gap-2"><i class="fas fa-times-circle text-lg"></i> Not Won</span>
                    @endif
                </div>
                @endforeach
            </div>
        </div>

        {{-- Past Raffles --}}
        <div class="mt-6">
            <div class="flex justify-between items-center mb-4">
                <h3 class="font-semibold text-xl">Past Raffles</h3>
                <a href="#" class="text-sm text-blue-600">View All</a>
            </div>
            <div class="space-y-4">
                @foreach ($pastRaffles as $past)
                <div class="flex items-center bg-gray-100 rounded-xl p-4">
                    <img src="{{ $past['image_url'] }}" alt="{{ $past['name'] }}" class="w-16 h-16 rounded-xl object-cover">
                    <div class="ml-4 flex-1">
                        <p class="font-medium text-base">{{ $past['name'] }}</p>
                        <div class="flex items-center text-sm text-gray-500">
                            <img src="{{ $past['winner_avatar_url'] }}" alt="{{ $past['winner_name'] }}" class="w-6 h-6 rounded-full mr-2">
                            <span>Won by {{ $past['winner_name'] }}</span>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
    </div>
</div>
@endsection
