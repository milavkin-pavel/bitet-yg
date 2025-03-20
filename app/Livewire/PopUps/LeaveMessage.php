<?php

namespace App\Livewire\PopUps;

use App\Mail\LeftMessageEmail;
use App\Models\LeftMessage;
use App\Models\Settings;
use Illuminate\Support\Facades\Mail;
use Livewire\Attributes\Validate;
use Livewire\Component;
use DutchCodingCompany\LivewireRecaptcha\ValidatesRecaptcha;

class LeaveMessage extends Component
{

    #[Validate('required|min:4')]
    public $name;

    #[Validate('required|size:18')]
    public $phone;

    #[Validate('required|min:12')]
    public $message;

    public $createStatus = false;

    public string $gRecaptchaResponse;

    public function render()
    {
        return view('livewire.pop-ups.leave-message');
    }

    #[ValidatesRecaptcha]
    public function leaveMessage(){
        $validatedData = $this->validate();
        $leftMessage = LeftMessage::query()->create($validatedData);

        $settings = Settings::query()->first();
        
        Mail::to($settings->manager_email)
            ->send(new LeftMessageEmail($leftMessage));

        $this->createStatus = true;
        $this->reset(['name', 'phone', 'message']);
    }

}
