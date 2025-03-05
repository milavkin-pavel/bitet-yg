<?php

namespace App\Livewire\PopUps;

use App\Models\BusRentalRequest;
use Livewire\Attributes\Validate;
use Livewire\Component;
use DutchCodingCompany\LivewireRecaptcha\ValidatesRecaptcha;

class BusRental extends Component
{

    #[Validate('required|min:4')]
    public $name;

    #[Validate('required|size:18')]
    public $phone;

    public $createStatus = false;

    public string $gRecaptchaResponse;

    public function render()
    {
        return view('livewire.pop-ups.bus-rental');
    }

    #[ValidatesRecaptcha]
    public function createRental(){
        $validatedData = $this->validate();
        BusRentalRequest::query()->create($validatedData);
        $this->createStatus = true;
        $this->reset(['name', 'phone']);
    }

}
