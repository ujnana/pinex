<?php

namespace Pinex\Components;

use Livewire\Component;

class Button extends Component
{
    public string $variant = 'primary';
    public string $size = 'md';
    public ?string $type = 'button';
    public ?string $icon = null;
    public bool $disabled = false;

    public function mount(
        string $variant = null,
        string $size = null,
        string $type = null,
        string $icon = null,
        bool $disabled = false
    ): void {
        $this->variant = $variant ?? config('pinex.defaults.button.variant', 'primary');
        $this->size = $size ?? config('pinex.defaults.button.size', 'md');
        $this->type = $type ?? 'button';
        $this->icon = $icon;
        $this->disabled = $disabled;
    }

    public function getClassesProperty(): string
    {
        $base = config('pinex.classes.button.base');
        $variant = config("pinex.classes.button.variants.{$this->variant}");
        $size = config("pinex.classes.button.sizes.{$this->size}");

        return trim("{$base} {$variant} {$size}");
    }

    public function render()
    {
        return view('pinex::components.button');
    }
}
