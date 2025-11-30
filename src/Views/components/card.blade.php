<div {{ $attributes->merge(['class' => $this->classes]) }}>
    {{-- Header --}}
    @if(isset($header))
        <div class="px-6 py-4 border-b border-gray-200">
            {{ $header }}
        </div>
    @endif

    {{-- Body --}}
    <div class="px-6 py-4">
        {{ $slot }}
    </div>

    {{-- Footer --}}
    @if(isset($footer))
        <div class="px-6 py-4 border-t border-gray-200 bg-gray-50">
            {{ $footer }}
        </div>
    @endif
</div>
