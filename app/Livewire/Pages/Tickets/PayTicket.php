<?php

namespace App\Livewire\Pages\Tickets;

use App\Models\Ticket;
use Livewire\Component;

class PayTicket extends Component
{
    public Ticket $ticket;

    public function render()
    {
        return view('livewire.pages.tickets.pay-ticket');
    }

    public function mount($id)
    {
        $this->ticket = Ticket::query()->findOrFail($id);
    }

}
