@extends('layouts.app')

@section('content')
<div class="min-h-screen bg-neutral-100">

    @if($resource)
        <section class="bg-voodoo py-12 lg:py-16">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                
                @if(session('success'))
                    <div class="mb-6 p-4 bg-green-500 text-white rounded-xl shadow-lg flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                        </svg>
                        {{ session('success') }}
                    </div>
                @endif

                @if(session('error'))
                    <div class="mb-6 p-4 bg-red-500 text-white rounded-xl shadow-lg flex items-center gap-3">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                        {{ session('error') }}
                    </div>
                @endif

                <div class="flex items-center gap-4 mb-4">
                    <a href="{{ route('resources') }}" class="text-white/80 hover:text-white transition-colors flex items-center gap-2">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18"/>
                        </svg>
                        Back to Overview
                    </a>
                </div>

                <div class="flex flex-col md:flex-row items-start gap-8">
                    
                    <div class="w-full md:w-1/3">
                        <div class="bg-neutral-300 rounded-3xl h-64 md:h-80 flex items-center justify-center shadow-inner">
                            <svg class="w-32 h-32 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                            </svg>
                        </div>
                    </div>
                    
                    <div class="flex-1">
                        <h1 class="font-heading text-4xl md:text-5xl font-bold text-white mb-4">
                            {{ $resource->name }}
                        </h1>
                        
                        <div class="flex items-center gap-4 mb-6">
                            <span class="px-4 py-2 {{ $resource->is_available ? 'bg-green-500' : 'bg-red-500' }} text-white rounded-lg text-sm font-bold shadow-sm">
                                {{ $resource->is_available ? 'Available' : 'Currently Reserved' }}
                            </span>
                            
                            @if($resource->status)
                                <span class="px-4 py-2 bg-white/20 text-white rounded-lg text-sm backdrop-blur-sm">
                                    Condition: {{ $resource->status }}
                                </span>
                            @endif
                        </div>
                        
                        <p class="text-white/80 mb-8 text-lg max-w-xl leading-relaxed">
                            You are about to book the <strong>{{ $resource->name }}</strong>. 
                            The standard lending period is <strong>1 month</strong>. Please ensure the item is returned on time.
                        </p>
                        
                        @if($resource->is_available)
                            {{-- Boeking Formulier gekoppeld aan de BookingController --}}
                            <form action="{{ route('bookings.store') }}" method="POST" onsubmit="return confirm('Confirm reservation for 1 month? By clicking OK, your booking for {{ $resource->name }} will start immediately.')">
                                @csrf
                                <input type="hidden" name="resource_id" value="{{ $resource->id }}">
                                
                                <button type="submit" class="inline-flex items-center gap-3 bg-white text-voodoo px-10 py-4 rounded-xl font-bold hover:bg-lavender-gray transition-all transform hover:scale-105 shadow-xl text-lg">
                                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                                    </svg>
                                    Confirm Reservation
                                </button>
                            </form>
                        @else
                            <div class="inline-flex items-center gap-3 bg-white/10 text-white/50 px-10 py-4 rounded-xl font-bold cursor-not-allowed border border-white/20">
                                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                                </svg>
                                Item currently reserved
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </section>

        <section class="py-12 lg:py-16">
            <div class="max-w-7xl mx-auto px-6 lg:px-8">
                <div class="grid md:grid-cols-3 gap-8">
                    
                    <div class="bg-white rounded-2xl p-8 shadow-sm col-span-2">
                        <h2 class="font-heading text-2xl font-bold text-voodoo mb-4">Lending Rules</h2>
                        <div class="space-y-4 text-neutral-600">
                            <p>
                                Every resource at Fontys can be borrowed for a maximum of <strong>30 days</strong>. If you need it longer, please visit the desk for an extension.
                            </p>
                            <ul class="space-y-3">
                                <li class="flex items-center gap-2 text-sm">
                                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                    Automatic return date set to: {{ now()->addMonth()->format('d M Y') }}
                                </li>
                                <li class="flex items-center gap-2 text-sm">
                                    <svg class="w-4 h-4 text-green-500" fill="currentColor" viewBox="0 0 20 20"><path d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"/></svg>
                                    Damages must be reported within 24 hours.
                                </li>
                            </ul>
                        </div>
                    </div>

                    <div class="bg-voodoo text-white rounded-2xl p-8 shadow-lg">
                        <h3 class="font-bold text-xl mb-4">Resource Details</h3>
                        <div class="space-y-4 text-sm opacity-90">
                            <div class="flex justify-between border-b border-white/10 pb-2">
                                <span>Unique ID</span>
                                <span class="font-mono">#FNT-{{ str_pad($resource->id, 4, '0', STR_PAD_LEFT) }}</span>
                            </div>
                            <div class="flex justify-between border-b border-white/10 pb-2">
                                <span>Category</span>
                                <span>Hardware</span>
                            </div>
                            <div class="flex justify-between">
                                <span>Pick-up point</span>
                                <span>Building R1, Desk 2</span>
                            </div>
                        </div>
                    </div>

                </div>
            </div>
        </section>
    @endif
</div>
@endsection