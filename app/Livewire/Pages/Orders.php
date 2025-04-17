<?php

namespace App\Livewire\Pages;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class Orders extends Component
{

    public $tickets = [];

    public function render()
    {
        return view('livewire.pages.orders');
    }

    public function mount()
    {
        $this->tickets = Auth::user()->tickets()->limit(12)->orderBy('id', 'desc')->get();
    }

}
