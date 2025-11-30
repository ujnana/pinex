<?php

namespace Pinex\Components;

use Livewire\Component;

class Card extends Component
{
    public string $shadow = 'md';
    public bool $bordered = false;

    public function mount(
        string $shadow = null,
        bool $bordered = false
    ): void {
        $this->shadow = $shadow ?? config('pinex.defaults.card.shadow', 'md');
        $this->bordered = $bordered;
    }

    public function getClassesProperty(): string
    {
        $base = config('pinex.classes.card.base');
        $shadow = config("pinex.classes.card.shadows.{$this->shadow}");
        $border = $this->bordered ? 'border border-gray-200' : '';

        return trim("{$base} {$shadow} {$border}");
    }

    public function render()
    {
        return view('pinex::components.card');
    }
}
