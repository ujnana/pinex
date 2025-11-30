<div class="w-full overflow-x-auto rounded-lg border border-gray-200 {{ $bordered ? 'border-2' : '' }}">
    <table {{ $attributes->merge(['class' => $this->tableClasses]) }}>
        @if($caption)
            <caption class="px-4 py-3 text-left text-sm text-gray-500 bg-gray-50 border-b border-gray-200">
                {{ $caption }}
            </caption>
        @endif

        {{-- Table Header --}}
        @if(isset($header))
            <thead class="bg-gray-50/50 border-b border-gray-200">
                {{ $header }}
            </thead>
        @endif

        {{-- Table Body --}}
        <tbody class="divide-y divide-gray-200 bg-white">
            {{ $slot }}
        </tbody>

        {{-- Table Footer --}}
        @if(isset($footer))
            <tfoot class="bg-gray-50/50 border-t border-gray-200">
                {{ $footer }}
            </tfoot>
        @endif
    </table>
</div>
