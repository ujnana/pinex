<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pinex Components Demo</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @livewireStyles
</head>
<body class="bg-gray-100 min-h-screen">
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-4xl font-bold text-gray-900 mb-8">Pinex Components Demo</h1>
        
        {{-- Button Examples --}}
        <section class="mb-12">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Buttons</h2>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="space-x-2 mb-4">
                    <livewire:pinex.button variant="primary">Primary</livewire:pinex.button>
                    <livewire:pinex.button variant="secondary">Secondary</livewire:pinex.button>
                    <livewire:pinex.button variant="success">Success</livewire:pinex.button>
                    <livewire:pinex.button variant="danger">Danger</livewire:pinex.button>
                    <livewire:pinex.button variant="warning">Warning</livewire:pinex.button>
                </div>
                
                <div class="space-x-2">
                    <livewire:pinex.button size="sm">Small</livewire:pinex.button>
                    <livewire:pinex.button size="md">Medium</livewire:pinex.button>
                    <livewire:pinex.button size="lg">Large</livewire:pinex.button>
                </div>
            </div>
        </section>

        {{-- Input Examples --}}
        <section class="mb-12">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Inputs</h2>
            <div class="bg-white p-6 rounded-lg shadow">
                <div class="space-y-4 max-w-md">
                    <livewire:pinex.input 
                        name="name"
                        label="Full Name"
                        placeholder="John Doe"
                        required />
                    
                    <livewire:pinex.input 
                        name="email"
                        type="email"
                        label="Email Address"
                        placeholder="john@example.com" />
                    
                    <livewire:pinex.input 
                        name="error-example"
                        label="Input with Error"
                        error="This field has an error" />
                </div>
            </div>
        </section>

        {{-- Card Examples --}}
        <section class="mb-12">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Cards</h2>
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                <livewire:pinex.card>
                    <x-slot:header>
                        <h3 class="text-lg font-semibold">Simple Card</h3>
                    </x-slot:header>
                    
                    <p class="text-gray-600">This is a simple card with header and content.</p>
                    
                    <x-slot:footer>
                        <livewire:pinex.button variant="primary" size="sm">Action</livewire:pinex.button>
                    </x-slot:footer>
                </livewire:pinex.card>
                
                <livewire:pinex.card shadow="lg" bordered>
                    <x-slot:header>
                        <h3 class="text-lg font-semibold">Card with Border</h3>
                    </x-slot:header>
                    
                    <p class="text-gray-600">This card has a border and large shadow.</p>
                </livewire:pinex.card>
            </div>
        </section>

        {{-- Modal Example --}}
        <section class="mb-12">
            <h2 class="text-2xl font-semibold text-gray-800 mb-4">Modal</h2>
            <div class="bg-white p-6 rounded-lg shadow">
                <livewire:pinex.button 
                    wire:click="$dispatch('open-modal', { name: 'demo-modal' })"
                    variant="primary">
                    Open Modal
                </livewire:pinex.button>

                <livewire:pinex.modal name="demo-modal" title="Demo Modal">
                    <p class="text-gray-600">
                        This is a modal dialog. You can close it by clicking the X button,
                        clicking outside the modal, or pressing the Escape key.
                    </p>
                    
                    <x-slot:footer>
                        <livewire:pinex.button 
                            variant="secondary"
                            wire:click="$dispatch('close-modal', { name: 'demo-modal' })">
                            Close
                        </livewire:pinex.button>
                        <livewire:pinex.button 
                            variant="primary"
                            wire:click="$dispatch('close-modal', { name: 'demo-modal' })">
                            Save Changes
                        </livewire:pinex.button>
                    </x-slot:footer>
                </livewire:pinex.modal>
            </div>
        </section>
    </div>

    @livewireScripts
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
</body>
</html>
