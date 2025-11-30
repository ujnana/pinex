<?php

return [
    /*
    |--------------------------------------------------------------------------
    | Component Prefix
    |--------------------------------------------------------------------------
    |
    | The prefix used for all Pinex Livewire components.
    | Default: 'pinex' (e.g., livewire:pinex.button)
    |
    */
    'prefix' => 'pinex',

    /*
    |--------------------------------------------------------------------------
    | Component Defaults
    |--------------------------------------------------------------------------
    |
    | Default values for component properties. These can be overridden
    | when using the components.
    |
    */
    'defaults' => [
        'button' => [
            'variant' => 'primary',
            'size' => 'md',
        ],
        'modal' => [
            'closeOnBackdrop' => true,
            'closeOnEscape' => true,
        ],
        'input' => [
            'size' => 'md',
        ],
        'card' => [
            'shadow' => 'md',
        ],
        'table' => [
            'size' => 'md',
        ],
    ],

    /*
    |--------------------------------------------------------------------------
    | Tailwind CSS Classes
    |--------------------------------------------------------------------------
    |
    | Customize the default Tailwind classes used by components.
    |
    */
    'classes' => [
        'button' => [
            'base' => 'inline-flex items-center justify-center font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 disabled:opacity-50 disabled:cursor-not-allowed',
            'variants' => [
                'primary' => 'bg-blue-600 hover:bg-blue-700 text-white focus:ring-blue-500',
                'secondary' => 'bg-gray-600 hover:bg-gray-700 text-white focus:ring-gray-500',
                'success' => 'bg-green-600 hover:bg-green-700 text-white focus:ring-green-500',
                'danger' => 'bg-red-600 hover:bg-red-700 text-white focus:ring-red-500',
                'warning' => 'bg-yellow-600 hover:bg-yellow-700 text-white focus:ring-yellow-500',
            ],
            'sizes' => [
                'sm' => 'px-3 py-1.5 text-sm',
                'md' => 'px-4 py-2 text-base',
                'lg' => 'px-6 py-3 text-lg',
            ],
        ],
        'input' => [
            'base' => 'block w-full rounded-lg border-gray-300 shadow-sm focus:border-blue-500 focus:ring-blue-500',
            'error' => 'border-red-500 focus:border-red-500 focus:ring-red-500',
            'sizes' => [
                'sm' => 'px-3 py-1.5 text-sm',
                'md' => 'px-4 py-2 text-base',
                'lg' => 'px-5 py-3 text-lg',
            ],
        ],
        'card' => [
            'base' => 'bg-white rounded-lg overflow-hidden',
            'shadows' => [
                'none' => '',
                'sm' => 'shadow-sm',
                'md' => 'shadow-md',
                'lg' => 'shadow-lg',
                'xl' => 'shadow-xl',
            ],
        ],
        'table' => [
            'base' => 'min-w-full divide-y divide-gray-200',
            'sizes' => [
                'sm' => 'text-xs',
                'md' => 'text-sm',
                'lg' => 'text-base',
            ],
            'row' => [
                'base' => 'transition-colors',
                'hover' => 'hover:bg-gray-50/50',
                'striped' => 'odd:bg-white even:bg-gray-50/30',
            ],
            'header' => [
                'base' => 'px-4 py-3 text-left text-xs font-medium text-gray-700 uppercase tracking-wider bg-gray-50/50',
            ],
            'cell' => [
                'base' => 'px-4 py-3 text-sm text-gray-900',
            ],
        ],
    ],
];
