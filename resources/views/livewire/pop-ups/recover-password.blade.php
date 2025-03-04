<div id="password-restore" aria-hidden="true" @class([ 'popup', 'popup_show' => $errors->isNotEmpty() || $recoverStatus ])>
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Восстановление пароля</h2>
                <form wire:submit="recover" action="#" class="popup__form">
                    
                    <div class="popup__form-input-block icon-mail">
                        <input wire:model="email" autocomplete="off" type="text" placeholder="Введите ваш e-mail" class="popup__form-input">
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

                    @if($recoverStatus)
                        <div style="color: green; font-weight: bold;text-align: center;padding: 10px 5px;border: 1px solid green;">
                            Новый пароль отправлен на почту
                        </div>
                    @endif

                    <button type="submit" class="popup__form-btn icon-lock">Восстановить</button>
                </form>
            </div>
        </div>
    </div>
</div>