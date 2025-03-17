<div id="message" aria-hidden="true" @class([ 'popup', 'popup_show' => $errors->isNotEmpty() || $createStatus ])>
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Оставить сообщение</h2>
                <form wire:submit="leaveMessage" wire:recaptcha action="#" class="popup__form">
                    <div class="popup__form-input-block icon-user">
                        <input wire:model="name" autocomplete="off" type="text" placeholder="Ваше имя" @class(['popup__form-input', '_form-error' => $errors->has('name') ])>
                    </div>
                    <div class="popup__form-input-block icon-phone">
                        <input wire:model="phone" x-mask="+7 (999) 999-99-99" value="+7 " autocomplete="off" type="text" placeholder="Ваш телефон" @class(['popup__form-input', '_form-error' => $errors->has('phone') ])>
                    </div>
                    <div class="popup__form-input-block icon-message">
                        <textarea wire:model="message" autocomplete="off" placeholder="Ваше сообщение" @class(['popup__form-input', '_form-error' => $errors->has('message') ])></textarea>
                    </div>

                    @if($errors->has('gRecaptchaResponse'))
                        <x-error-div />
                    @endif

                    @if($createStatus)
                        <x-success-div message="Сообщение успешно отправлено" />
                    @endif

                    <button type="submit" class="popup__form-btn">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</div>