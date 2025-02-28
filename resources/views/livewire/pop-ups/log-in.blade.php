<div id="sign-in" aria-hidden="true" class="popup">
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Вход в личный кабинет</h2>
                <form action="#" class="popup__form">
                    <div class="popup__form-input-block icon-mail">
                        <input autocomplete="off" type="email" data-required="email" data-validate name="form[]" data-error placeholder="Введите ваш e-mail" class="popup__form-input">
                    </div>
                    <div class="popup__form-input-block icon-lock">
                        <input autocomplete="off" type="password" data-required data-validate name="form[]" data-error placeholder="Введите пароль" class="popup__form-input">
                    </div>
                    <div class="popup__captcha"></div>
                    <button class="popup__form-btn icon-user">Войти</button>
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