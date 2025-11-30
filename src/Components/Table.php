<?php

namespace Pinex\Components;

use Livewire\Component;

class Table extends Component
{
    public bool $striped = false;
    public bool $hoverable = true;
    public bool $bordered = false;
    public string $size = 'md';
    public ?string $caption = null;

    public function mount(
        bool $striped = false,
        bool $hoverable = true,
        bool $bordered = false,
        string $size = null,
        string $caption = null
    ): void {
        $this->striped = $striped;
        $this->hoverable = $hoverable;
        $this->bordered = $bordered;
        $this->size = $size ?? config('pinex.defaults.table.size', 'md');
        $this->caption = $caption;
    }

    public function getTableClassesProperty(): string
    {
        $base = config('pinex.classes.table.base');
        $size = config("pinex.classes.table.sizes.{$this->size}");
        
        return trim("{$base} {$size}");
    }

    public function getRowClassesProperty(): string
    {
        $base = config('pinex.classes.table.row.base');
        $hover = $this->hoverable ? config('pinex.classes.table.row.hover') : '';
        
        return trim("{$base} {$hover}");
    }

    public function render()
    {
        return view('pinex::components.table');
    }
}
