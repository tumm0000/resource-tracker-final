@extends('layouts.app')

@section('content')
<div class="min-h-screen">

    <section class="bg-voodoo py-20 lg:py-32">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="max-w-4xl mx-auto text-center">
                <h2 class="font-bold text-white tracking-wide mb-3">Available</h2>
                <h1 class="font-heading text-5xl md:text-6xl lg:text-7xl text-white mb-6 text-balance">
                    Book what you need
                </h1>
                <p class="text-lg md:text-xl text-white/90 mb-8 max-w-3xl mx-auto leading-relaxed">
                    Find and reserve equipment for your projects in minutes
                </p>
                <div class="flex flex-wrap items-center justify-center gap-4">
                    <a href="#resources" class="bg-white text-voodoo px-8 py-3 rounded-lg font-medium hover:bg-lavender-gray transition-colors">
                        Browse
                    </a>
                    @guest
                        <a href="/login" class="bg-rum text-white px-8 py-3 rounded-lg font-medium hover:bg-rum/80 transition-colors">
                            Login
                        </a>
                    @endguest
                </div>
            </div>
        </div>
    </section>

    <section id="resources" class="bg-neutral-100 py-20 lg:py-32">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">
            <div class="text-center mb-12">
                <h2 class="text-sm font-medium text-voodoo/70 uppercase tracking-wide mb-3">Equipment</h2>
                <h3 class="font-heading text-4xl md:text-5xl font-bold text-voodoo">Resources</h3>
                <p class="text-base text-rum mt-4">Browse our current inventory at Fontys</p>
            </div>

            <div class="grid md:grid-cols-3 gap-8 mt-16" id="resources-grid">
                @forelse($resources as $index => $resource)
                    {{-- De eerste 6 zijn zichtbaar, de rest krijgt de 'hidden' class voor de toggle --}}
                    <div class="bg-neutral-200 rounded-2xl overflow-hidden shadow-sm hover:shadow-md transition-shadow {{ $index >= 6 ? 'hidden additional-resource' : '' }}">
                        <div class="bg-neutral-300 h-64 flex items-center justify-center">
                            {{-- Dynamisch icoon op basis van de naam --}}
                            @if(str_contains(strtolower($resource->name), 'laptop'))
                                <svg class="w-20 h-20 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 17.25v1.007a3 3 0 01-.879 2.122L7.5 21h9l-.621-.621A3 3 0 0115 18.257V17.25m6-12V15a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 15V5.25m18 0A2.25 2.25 0 0018.75 3H5.25A2.25 2.25 0 003 5.25m18 0V12a2.25 2.25 0 01-2.25 2.25H5.25A2.25 2.25 0 013 12V5.25"/></svg>
                            @elseif(str_contains(strtolower($resource->name), 'room') || str_contains(strtolower($resource->name), 'kamer'))
                                <svg class="w-20 h-20 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75M8.25 21h8.25"/></svg>
                            @else
                                <svg class="w-20 h-20 text-neutral-500" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/></svg>
                            @endif
                        </div>
                        
                        <div class="p-6 text-center">
                            <h4 class="font-heading text-xl font-bold text-neutral-900 mb-2">{{ $resource->name }}</h4>
                            
                            <div class="mb-4">
                                @if($resource->is_available)
                                    <span class="text-xs font-bold uppercase tracking-wider text-green-600 bg-green-100 px-3 py-1 rounded-full">Available</span>
                                @else
                                    <span class="text-xs font-bold uppercase tracking-wider text-red-600 bg-red-100 px-3 py-1 rounded-full">Reserved</span>
                                @endif
                            </div>

                            <a href="{{ route('resource.show', $resource->id) }}" class="inline-block w-full bg-voodoo text-white px-6 py-2 rounded-lg font-medium hover:bg-rum transition-colors">
                                View Details
                            </a>
                        </div>
                    </div>
                @empty
                    <div class="col-span-3 text-center py-12">
                        <p class="text-neutral-600">No resources found in the database.</p>
                    </div>
                @endforelse
            </div>

            @if(count($resources) > 6)
                <div class="text-center mt-12">
                    <button id="view-all-btn" onclick="toggleResources()" class="bg-voodoo text-white px-8 py-3 rounded-lg font-medium hover:bg-rum transition-colors shadow-lg">
                        View All
                    </button>
                </div>
            @endif

            <script>
                function toggleResources() {
                    const additionalResources = document.querySelectorAll('.additional-resource');
                    const viewAllBtn = document.getElementById('view-all-btn');
                    
                    if (additionalResources.length === 0) return;
                    
                    if (additionalResources[0].classList.contains('hidden')) {
                        additionalResources.forEach(res => res.classList.remove('hidden'));
                        viewAllBtn.textContent = 'Show Less';
                    } else {
                        additionalResources.forEach(res => res.classList.add('hidden'));
                        viewAllBtn.textContent = 'View All';
                        document.getElementById('resources').scrollIntoView({ behavior: 'smooth' });
                    }
                }
            </script>
        </div>
    </section>
</div>
@endsection