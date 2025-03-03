<?php

namespace App\Livewire\PopUps;

use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Livewire\Attributes\Validate;
use Livewire\Component;

class SignUp extends Component
{
    #[Validate('required|email|unique:users')]
    public $email;

    #[Validate('required|min:6')]
    public $password;

    #[Validate('required|min:6')]
    public $passwordRepeat;

    protected function messages() 
    {
        return [
            'email.required' => 'Введите почту',
            'email.unique' => 'Пользователь с такой почтой уже зарегестрирован',

            'password.required' => 'Введите пароль',
            'password.min' => 'Минимум 6 символов',
            'passwordRepeat.required' => 'Введите повторный пароль',
            'passwordRepeat.min' => 'Минимум 6 символов',
        ];
    }

    public function render()
    {
        return view('livewire.pop-ups.sign-up');
    }

    public function signUp(){
        $validatedData = $this->validate();

        if ($validatedData['password'] != $validatedData['passwordRepeat']) {
            $this->addError('password_not_quals', 'Пароли не совпадают');
            return;
        }

        User::create([
            'name' => $validatedData['email'],
            'email' => $validatedData['email'],
            'password' => Hash::make($validatedData['password'])
        ]);


        Auth::attempt([
            'email' => $validatedData['email'],
            'password' => $validatedData['password'],
        ]);
        
        request()->session()->regenerate();
        $this->redirectRoute('orders');
        
    }


}
