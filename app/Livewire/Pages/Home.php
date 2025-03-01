<?php

namespace App\Livewire\Pages;

use App\Models\Reference;
use Livewire\Component;

class Home extends Component
{
    public $references;

    public function render()
    {
        return view('livewire.pages.home');
    }

    public function mount()
    {
        $this->references = Reference::all(['title', 'content']);
    }

}
