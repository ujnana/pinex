<?php

namespace Pinex\Components;

use Livewire\Component;
use Livewire\Attributes\On;

class Modal extends Component
{
    public string $name;
    public ?string $title = null;
    public bool $show = false;
    public bool $closeOnBackdrop = true;
    public bool $closeOnEscape = true;

    public function mount(
        string $name,
        string $title = null,
        bool $closeOnBackdrop = null,
        bool $closeOnEscape = null
    ): void {
        $this->name = $name;
        $this->title = $title;
        $this->closeOnBackdrop = $closeOnBackdrop ?? config('pinex.defaults.modal.closeOnBackdrop', true);
        $this->closeOnEscape = $closeOnEscape ?? config('pinex.defaults.modal.closeOnEscape', true);
    }

    #[On('open-modal')]
    public function openModal(string $name): void
    {
        if ($name === $this->name) {
            $this->show = true;
        }
    }

    #[On('close-modal')]
    public function closeModal(string $name = null): void
    {
        if ($name === null || $name === $this->name) {
            $this->show = false;
        }
    }

    public function close(): void
    {
        $this->show = false;
    }

    public function render()
    {
        return view('pinex::components.modal');
    }
}
