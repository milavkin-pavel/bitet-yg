<div id="sign-up" aria-hidden="true" class="popup">
    <div class="popup__wrapper">
        <div class="popup__content">
            <button data-close type="button" class="popup__close"></button>
            <div class="popup__text">
                <h2>Регистрация</h2>
                <form action="#" class="popup__form">
                    <div class="popup__form-input-block icon-mail">
                        <input autocomplete="off" type="email" data-required="email" data-validate name="form[]" data-error placeholder="Введите ваш e-mail" class="popup__form-input">
                    </div>
                    <div class="popup__form-input-block icon-lock">
                        <input autocomplete="off" type="password" data-required data-validate name="form[]" data-error placeholder="Придумайте пароль" class="popup__form-input">
                    </div>
                    <div class="popup__form-input-block icon-lock">
                        <input autocomplete="off" type="password" data-required data-validate name="form[]" data-error placeholder="Повторите пароль" class="popup__form-input">
                    </div>
                    <div class="popup__captcha"></div>
                    <button class="popup__form-btn icon-user-plus">Зарегистрироваться</button>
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