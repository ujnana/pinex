# Pinex Usage Examples

This directory contains example code showing how to use Pinex components in your Laravel Livewire application.

## Files

- **demo.blade.php** - Complete demo page with all components
- **tailwind.config.example.js** - Example Tailwind configuration

## Quick Start

1. Install Pinex in your Laravel project:
```bash
composer require ujnana/pinex
```

2. Add Pinex views to your `tailwind.config.js`:
```javascript
content: [
    './vendor/ujnana/pinex/src/Views/**/*.blade.php',
]
```

3. Use components in your Blade files:
```blade
<livewire:pinex.button variant="primary">Click Me</livewire:pinex.button>
```

## Component Examples

### Button
```blade
{{-- Basic button --}}
<livewire:pinex.button>Default Button</livewire:pinex.button>

{{-- Primary button --}}
<livewire:pinex.button variant="primary">Primary</livewire:pinex.button>

{{-- Large success button --}}
<livewire:pinex.button variant="success" size="lg">Save</livewire:pinex.button>

{{-- Button with Livewire action --}}
<livewire:pinex.button 
    variant="danger" 
    wire:click="deleteItem">
    Delete
</livewire:pinex.button>
```

### Input
```blade
{{-- Basic input --}}
<livewire:pinex.input 
    name="username"
    label="Username"
    placeholder="Enter username" />

{{-- Email input with wire:model --}}
<livewire:pinex.input 
    name="email"
    type="email"
    label="Email Address"
    wire:model="email"
    required />

{{-- Input with error --}}
<livewire:pinex.input 
    name="password"
    type="password"
    label="Password"
    error="Password must be at least 8 characters" />
```

### Modal
```blade
{{-- Define modal --}}
<livewire:pinex.modal name="confirm-delete" title="Confirm Deletion">
    <p>Are you sure you want to delete this item?</p>
    
    <x-slot:footer>
        <livewire:pinex.button 
            variant="secondary"
            wire:click="$dispatch('close-modal', { name: 'confirm-delete' })">
            Cancel
        </livewire:pinex.button>
        <livewire:pinex.button 
            variant="danger"
            wire:click="confirmDelete">
            Delete
        </livewire:pinex.button>
    </x-slot:footer>
</livewire:pinex.modal>

{{-- Open modal from anywhere --}}
<livewire:pinex.button 
    wire:click="$dispatch('open-modal', { name: 'confirm-delete' })">
    Delete Item
</livewire:pinex.button>
```

### Card
```blade
{{-- Simple card --}}
<livewire:pinex.card>
    <h3 class="font-semibold mb-2">Card Title</h3>
    <p>Card content goes here.</p>
</livewire:pinex.card>

{{-- Card with header and footer --}}
<livewire:pinex.card shadow="lg">
    <x-slot:header>
        <h3 class="text-lg font-semibold">User Profile</h3>
    </x-slot:header>
    
    <div class="space-y-2">
        <p><strong>Name:</strong> John Doe</p>
        <p><strong>Email:</strong> john@example.com</p>
    </div>
    
    <x-slot:footer>
        <livewire:pinex.button variant="primary">Edit Profile</livewire:pinex.button>
    </x-slot:footer>
</livewire:pinex.card>
```

## Livewire Component Integration

You can use Pinex components within your own Livewire components:

```php
<?php

namespace App\Livewire;

use Livewire\Component;

class UserForm extends Component
{
    public $name = '';
    public $email = '';
    
    public function save()
    {
        $this->validate([
            'name' => 'required|min:3',
            'email' => 'required|email',
        ]);
        
        // Save user...
        
        $this->dispatch('open-modal', name: 'success-modal');
    }
    
    public function render()
    {
        return view('livewire.user-form');
    }
}
```

```blade
{{-- livewire/user-form.blade.php --}}
<div>
    <livewire:pinex.card>
        <x-slot:header>
            <h2 class="text-xl font-semibold">Create User</h2>
        </x-slot:header>
        
        <div class="space-y-4">
            <livewire:pinex.input 
                name="name"
                label="Name"
                wire:model="name"
                :error="$errors->first('name')" />
            
            <livewire:pinex.input 
                name="email"
                type="email"
                label="Email"
                wire:model="email"
                :error="$errors->first('email')" />
        </div>
        
        <x-slot:footer>
            <livewire:pinex.button 
                variant="primary"
                wire:click="save">
                Create User
            </livewire:pinex.button>
        </x-slot:footer>
    </livewire:pinex.card>
    
    <livewire:pinex.modal name="success-modal" title="Success!">
        <p>User created successfully!</p>
    </livewire:pinex.modal>
</div>
```

## Customization

After publishing the views, you can customize them:

```bash
php artisan vendor:publish --tag=pinex-views
```

Views will be published to: `resources/views/vendor/pinex/components/`

For more information, see the [main README](../README.md).
