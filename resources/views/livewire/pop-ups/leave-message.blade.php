<div id="message" aria-hidden="true" class="popup">
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Оставить сообщение</h2>
                <form action="#" class="popup__form">
                    <div class="popup__form-input-block icon-user">
                        <input autocomplete="off" type="text" data-required data-validate name="form[]" data-error placeholder="Ваше имя" class="popup__form-input">
                    </div>
                    <div class="popup__form-input-block icon-phone">
                        <input autocomplete="off" type="text" data-required data-validate name="form[]" data-error placeholder="Ваш телефон" class="popup__form-input phone-input">
                    </div>
                    <div class="popup__form-input-block icon-message">
                        <textarea autocomplete="off" name="form[]" placeholder="Ваше сообщение" data-required data-validate data-error class="popup__form-input"></textarea>
                    </div>
                    <button class="popup__form-btn">Отправить</button>
                </form>
            </div>
        </div>
    </div>
</div>