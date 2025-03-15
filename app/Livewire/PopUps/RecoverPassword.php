<?php

namespace App\Livewire\PopUps;

use App\Mail\RecoverPasswordEmail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;
use DutchCodingCompany\LivewireRecaptcha\ValidatesRecaptcha;

class RecoverPassword extends Component
{

    #[Validate('required|email|exists:users')]
    public $email;

    public $recoverStatus = false;

    public string $gRecaptchaResponse;

    protected function messages() 
    {
        return [
            'email.required' => 'Введите почту',
            'email.email' => 'Неверная почта',
            'email.exists' => 'Пользователь не найден',

            'captcha.required' => 'Введите код с картинки',
        ];
    }

    public function render()
    {
        return view('livewire.pop-ups.recover-password');
    }

    #[ValidatesRecaptcha]
    public function recover(){

        $validatedData = $this->validate();

        $user = User::query()->where('email', 'like', $validatedData['email'])->first();

        if($user === null){
            return;
        }

        $newPassword = Str::random(8);
        $user->password = Hash::make($newPassword);
        $user->save();

        Mail::to($user->email)
            ->send(new RecoverPasswordEmail($user, $newPassword));

        $this->recoverStatus = true;
        $this->reset('email');

    }

}
