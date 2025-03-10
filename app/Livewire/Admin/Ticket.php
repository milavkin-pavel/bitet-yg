<?php

namespace App\Livewire\Admin;

use Illuminate\Database\Eloquent\Model;
use Livewire\Component;

class Ticket extends Component
{
    public ?Model $record = null;

    public function render()
    {
        return view('livewire.admin.ticket');
    }
}
