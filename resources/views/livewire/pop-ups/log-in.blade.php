<div id="sign-in" aria-hidden="true" @class([ 'popup', 'popup_show' => $errors->isNotEmpty() ])>
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Вход в личный кабинет</h2>
                <form wire:submit="login" action="#" class="popup__form">
                    <div class="popup__form-input-block icon-mail">
                        <input wire:model="email" autocomplete="off" type="email" placeholder="Введите ваш e-mail" class="popup__form-input">
                    </div>
                    <div class="popup__form-input-block icon-lock">
                        <input wire:model="password" autocomplete="off" type="password" placeholder="Введите пароль" class="popup__form-input">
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

                    <button type="submit" class="popup__form-btn icon-user">Войти</button>
                </form>
            </div>
            <div class="popup__bottom">
                <a href="#" data-popup="#password-restore" class="popup__bottom-btn icon-lock-question">
                    Забыли пароль?
                </a>
                <a href="#" data-popup="#sign-up" class="popup__bottom-btn icon-user-plus">
                    Регистрация
                </a>
            </div>
        </div>
    </div>
</div>