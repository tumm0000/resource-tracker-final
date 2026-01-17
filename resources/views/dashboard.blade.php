@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-neutral-100" x-data="{ openModal: false, activeBooking: {} }">
    <section class="bg-voodoo py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-2">Bookings Dashboard</h1>
            <p class="text-lg text-white/90">Manage all reservations</p>
        </div>
    </section>

    <section class="py-12 lg:py-16">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="bg-white rounded-2xl shadow-lg overflow-hidden">
                <table class="w-full">
                    <thead class="bg-neutral-100">
                        <tr>
                            <th class="px-6 py-4 text-left text-xs font-medium text-voodoo uppercase">Name</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-voodoo uppercase">Item</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-voodoo uppercase">Status</th>
                            <th class="px-6 py-4 text-left text-xs font-medium text-voodoo uppercase">Action</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-neutral-200">
                        @foreach($bookings as $booking)
                        <tr class="hover:bg-neutral-50">
                            <td class="px-6 py-4 text-sm">{{ $booking->user->name }}</td>
                            <td class="px-6 py-4 text-sm">{{ $booking->resource->name }}</td>
                            <td class="px-6 py-4">
                                <span class="px-3 py-1 rounded-full text-xs font-bold 
                                    {{ $booking->status === 'active' ? 'bg-green-100 text-green-800' : 'bg-red-100 text-red-800' }}">
                                    {{ ucfirst($booking->status) }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-sm">
                                <div class="flex gap-2">
                                    <button @click="openModal = true; activeBooking = { name: '{{ $booking->resource->name }}', user: '{{ $booking->user->name }}', date: '{{ $booking->created_at->format('d-m-Y') }}' }" 
                                            class="bg-rum text-white px-4 py-2 rounded-lg hover:bg-rum/80">Show</button>
                                    
                                    @if($booking->can_cancel)
                                        <form action="{{ route('bookings.cancel', $booking->id) }}" method="POST" onsubmit="return confirm('Are you sure?')">
                                            @csrf @method('PATCH')
                                            <button class="bg-red-600 text-white px-4 py-2 rounded-lg hover:bg-red-700">Cancel</button>
                                        </form>
                                    @else
                                        <button disabled class="bg-neutral-300 text-neutral-500 px-4 py-2 rounded-lg cursor-not-allowed">Cancel</button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>

    <div x-show="openModal" class="fixed inset-0 z-50 flex items-center justify-center bg-black/50" x-cloak>
        <div class="bg-white rounded-2xl p-8 max-w-sm w-full mx-4 shadow-2xl">
            <h2 class="text-2xl font-bold text-voodoo mb-4">Booking Info</h2>
            <div class="space-y-3 text-neutral-600">
                <p><strong>Item:</strong> <span x-text="activeBooking.name"></span></p>
                <p><strong>User:</strong> <span x-text="activeBooking.user"></span></p>
                <p><strong>Reserved on:</strong> <span x-text="activeBooking.date"></span></p>
                <p><strong>Location:</strong> Fontys Building R1</p>
            </div>
            <button @click="openModal = false" class="mt-8 w-full bg-voodoo text-white py-3 rounded-xl font-bold">Close</button>
        </div>
    </div>
</div>
@endsection