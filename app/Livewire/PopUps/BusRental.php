<?php

namespace App\Livewire\PopUps;

use App\Mail\BusRentalEmail;
use App\Models\BusRentalRequest;
use App\Models\Settings;
use Illuminate\Support\Facades\Mail;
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
        $busRentalRequest = BusRentalRequest::query()->create($validatedData);

        $settings = Settings::query()->first();

        Mail::to($settings->manager_email)
            ->send(new BusRentalEmail($busRentalRequest));

        $this->createStatus = true;
        $this->reset(['name', 'phone']);
    }

}
