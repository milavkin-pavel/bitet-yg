<div id="message" aria-hidden="true" @class([ 'popup', 'popup_show' => $errors->isNotEmpty() || $createStatus ])>
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Оставить сообщение</h2>
                <form wire:recaptcha wire:submit="leaveMessage" action="#" class="popup__form">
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
                        <div style="color: red; font-weight: bold;text-align: center;padding: 10px 5px;border: 1px solid red;">
                            Неверная капча
                        </div>
                    @endif

                    @if($createStatus)
                        <div style="color: green; font-weight: bold;text-align: center;padding: 10px 5px;border: 1px solid green;">
                            Сообщение успешно отправлено
                        </div>
                    @endif

                    <button type="submit" class="popup__form-btn">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</div>