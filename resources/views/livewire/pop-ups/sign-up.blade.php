<div id="sign-up" aria-hidden="true" @class([ 'popup', 'popup_show' => $errors->isNotEmpty() ])>

    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Регистрация</h2>
                
                <form wire:submit="signUp" action="#" class="popup__form">
                    <div class="popup__form-input-block icon-mail">
                        <input wire:model="email" autocomplete="off" type="email" data-required="email" placeholder="Введите ваш e-mail" @class(['popup__form-input', '_form-error' => $errors->has('email') ])>
                    </div>
                    <div class="popup__form-input-block icon-lock">
                        <input wire:model="password" autocomplete="off" type="password" data-required placeholder="Придумайте пароль" @class(['popup__form-input', '_form-error' => $errors->has('password') || $errors->has('password_not_quals') ])>
                    </div>
                    <div class="popup__form-input-block icon-lock">
                        <input wire:model="passwordRepeat" autocomplete="off" type="password" data-required placeholder="Повторите пароль" @class(['popup__form-input', '_form-error' => $errors->has('passwordRepeat') || $errors->has('password_not_quals') ])>
                    </div>

                    {{-- <div class="popup__captcha"></div> --}}

                    @if ($errors->any())
                        <div style="color: red; font-weight: bold;text-align: center;padding: 10px 5px;border: 1px solid red;">
                        @foreach ($errors->all() as $error)
                             <div>{{$error}}</div>
                             @break
                        @endforeach
                        </div>
                    @endif

                    <button type="submit" class="popup__form-btn icon-user-plus">Зарегистрироваться</button>
                </form>

                

            </div>
            <div class="popup__bottom popup__bottom--single">
                <p>
                    Уже есть аккаунт? <a href="#" data-popup="#sign-in">Войти</a>
                </p>
            </div>
        </div>
    </div>
</div>