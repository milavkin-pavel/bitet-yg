<?php

namespace App\Livewire\PopUps;

use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Validate;
use Livewire\Component;

class LogIn extends Component
{
    #[Validate('required|email')]
    public $email;

    #[Validate('required|min:6')]
    public $password;

    #[Validate('required')]
    public $captcha;

    protected function messages() 
    {
        return [
            'email.required' => 'Введите почту',
            'email.email' => 'Неверная почта',
            'email.unique' => 'Пользователь с такой почтой уже зарегестрирован',

            'password.required' => 'Введите пароль',
            'password.min' => 'Минимум 6 символов',

            'captcha.required' => 'Введите код с картинки',

        ];
    }

    public function render()
    {
        return view('livewire.pop-ups.log-in');
    }

    public function login()
    {
        $credentials = $this->validate();

        if (!captcha_check($this->captcha)) {
            $this->addError('captcha.captcha', 'Неверный код с картинки');
            return;
        }

        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['password']])) {
            request()->session()->regenerate();
            $this->redirectRoute('orders');
            return;
        }

        $this->addError('invalid_login', 'Неверная почта или пароль');
    }

}
