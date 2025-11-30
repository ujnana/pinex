<tr {{ $attributes->merge(['class' => $classes ?? 'transition-colors hover:bg-gray-50/50']) }}>
    {{ $slot }}
</tr>
