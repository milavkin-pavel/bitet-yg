<?php

namespace App\Livewire\PopUps;

use App\Models\BusRentalRequest;
use Livewire\Attributes\Validate;
use Livewire\Component;

class BusRental extends Component
{

    #[Validate('required|min:4')]
    public $name;

    #[Validate('required|size:18')]
    public $phone;

    public $createStatus = false;

    public function render()
    {
        return view('livewire.pop-ups.bus-rental');
    }

    public function createRental(){
        $validatedData = $this->validate();
        BusRentalRequest::query()->create($validatedData);
        $this->createStatus = true;
        $this->reset(['name', 'phone']);
    }

}
