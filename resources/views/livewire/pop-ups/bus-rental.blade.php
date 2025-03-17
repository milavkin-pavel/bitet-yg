<div id="rent" aria-hidden="true" @class([ 'popup', 'popup_show' => $errors->isNotEmpty() || $createStatus ])>
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Заказать автобус</h2>
                <form wire:submit="createRental" wire:recaptcha action="#" class="popup__form">
                    <div class="popup__form-input-block icon-user">
                        <input wire:model="name" autocomplete="off" type="text" placeholder="Ваше имя" @class(['popup__form-input', '_form-error' => $errors->has('name') ])>
                    </div>

                    <div class="popup__form-input-block icon-phone">
                        <input wire:model="phone" autocomplete="off" type="text" x-mask="+7 (999) 999-99-99" value="+7 " data-error placeholder="Ваш телефон" @class(['popup__form-input', '_form-error' => $errors->has('phone') ])>
                    </div>

                    @if($errors->has('gRecaptchaResponse'))
                        <x-error-div />
                    @endif

                    @if($createStatus)
                        <x-success-div message="Заявка успешно отправлена" />
                    @endif

                    <button class="popup__form-btn">Оставить заявку</button>
                </form>
            </div>
        </div>
    </div>
</div>