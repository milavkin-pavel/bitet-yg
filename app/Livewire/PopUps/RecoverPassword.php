<?php

namespace App\Livewire\PopUps;

use App\Mail\RecoverPasswordEmail;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;

class RecoverPassword extends Component
{

    #[Validate('required|email|exists:users')]
    public $email;

    #[Validate('required')]
    public $captcha;

    public $recoverStatus = false;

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

    public function recover(){

        $validatedData = $this->validate();

        if (!captcha_check($this->captcha)) {
            $this->addError('captcha.captcha', 'Неверный код с картинки');
            return;
        }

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

    }

}
