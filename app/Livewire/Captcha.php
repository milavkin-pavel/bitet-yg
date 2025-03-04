<?php

namespace App\Livewire;

use Livewire\Attributes\Modelable;
use Livewire\Component;

class Captcha extends Component
{

    #[Modelable]
    public $captcha;

    public function render()
    {
        return view('livewire.captcha');
    }
}
