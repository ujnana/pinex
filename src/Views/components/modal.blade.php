<div>
    @if($show)
        <div 
            class="fixed inset-0 z-50 overflow-y-auto"
            x-data="{ show: @entangle('show') }"
            x-show="show"
            x-transition:enter="ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0"
            @if($closeOnEscape)
                @keydown.escape.window="$wire.close()"
            @endif
        >
            {{-- Backdrop --}}
            <div 
                class="fixed inset-0 bg-black bg-opacity-50 transition-opacity"
                @if($closeOnBackdrop)
                    wire:click="close"
                @endif
            ></div>

            {{-- Modal Content --}}
            <div class="flex min-h-full items-center justify-center p-4">
                <div 
                    class="relative bg-white rounded-lg shadow-xl max-w-lg w-full transform transition-all"
                    x-transition:enter="ease-out duration-300"
                    x-transition:enter-start="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    x-transition:enter-end="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave="ease-in duration-200"
                    x-transition:leave-start="opacity-100 translate-y-0 sm:scale-100"
                    x-transition:leave-end="opacity-0 translate-y-4 sm:translate-y-0 sm:scale-95"
                    @click.stop
                >
                    {{-- Header --}}
                    @if($title || isset($header))
                        <div class="px-6 py-4 border-b border-gray-200">
                            @if(isset($header))
                                {{ $header }}
                            @else
                                <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                            @endif
                            
                            <button 
                                wire:click="close"
                                class="absolute top-4 right-4 text-gray-400 hover:text-gray-600 transition-colors"
                            >
                                <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                                </svg>
                            </button>
                        </div>
                    @endif

                    {{-- Body --}}
                    <div class="px-6 py-4">
                        {{ $slot }}
                    </div>

                    {{-- Footer --}}
                    @if(isset($footer))
                        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50 rounded-b-lg">
                            {{ $footer }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    @endif
</div>
