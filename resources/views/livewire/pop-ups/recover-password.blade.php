<div id="password-restore" aria-hidden="true" @class([ 'popup', 'popup_show' => $errors->isNotEmpty() || $recoverStatus ])>
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Восстановление пароля</h2>
                <form wire:submit="recover" wire:recaptcha action="#" class="popup__form">
                    
                    <div class="popup__form-input-block icon-mail">
                        <input wire:model="email" autocomplete="off" type="text" placeholder="Введите ваш e-mail" class="popup__form-input">
                    </div>

                    <x-error-div />

                    @if($recoverStatus)
                        <x-success-div message="Новый пароль отправлен на почту" />
                    @endif

                    <button type="submit" class="popup__form-btn icon-lock">Восстановить</button>
                </form>
            </div>
        </div>
    </div>
</div>