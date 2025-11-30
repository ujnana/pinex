<?php

namespace Pinex\Components;

use Livewire\Component;

class Input extends Component
{
    public string $name;
    public ?string $type = 'text';
    public ?string $label = null;
    public ?string $placeholder = null;
    public $value = null;
    public ?string $error = null;
    public bool $required = false;
    public string $size = 'md';

    public function mount(
        string $name,
        string $type = 'text',
        string $label = null,
        string $placeholder = null,
        $value = null,
        string $error = null,
        bool $required = false,
        string $size = null
    ): void {
        $this->name = $name;
        $this->type = $type;
        $this->label = $label;
        $this->placeholder = $placeholder;
        $this->value = $value;
        $this->error = $error;
        $this->required = $required;
        $this->size = $size ?? config('pinex.defaults.input.size', 'md');
    }

    public function getClassesProperty(): string
    {
        $base = config('pinex.classes.input.base');
        $size = config("pinex.classes.input.sizes.{$this->size}");
        $error = $this->error ? config('pinex.classes.input.error') : '';

        return trim("{$base} {$size} {$error}");
    }

    public function render()
    {
        return view('pinex::components.input');
    }
}
