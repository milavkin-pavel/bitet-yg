# BELET-YG - Система онлайн-продажи автобусных билетов

Современная веб-платформа для продажи автобусных билетов с интеграцией внешних API, админ-панелью и расширенными возможностями управления контентом.

## 📋 Описание проекта

BELET-YG - это полнофункциональная система бронирования и продажи автобусных билетов, построенная на современном стеке технологий. Проект включает в себя:

- **Публичная часть**: Поиск и покупка билетов, просмотр расписаний, новости и статьи
- **Личный кабинет**: Управление заказами, история покупок
- **Админ-панель**: Полное управление системой через Filament 3
- **Интеграция с API**: Работа с внешними сервисами билетных систем (Avibus)
- **Система оплаты**: Интеграция с YooKassa

## 🚀 Технологический стек

### Backend
- **PHP**: 8.2+
- **Laravel**: 11.x
- **Livewire**: 3.x с Volt
- **Filament**: 3.2+ (админ-панель)
- **Laravel Horizon**: мониторинг очередей
- **Laravel Sanctum**: API аутентификация

### Frontend
- **Tailwind CSS**: 4.x
- **Livewire Flux**: 2.x
- **Alpine.js**: (через Livewire)
- **Vite**: сборка ресурсов
- **jQuery**: для legacy компонентов

### Инфраструктура
- **MySQL**: 8.0
- **Redis**: для кэширования и очередей
- **Docker**: контейнеризация через Laravel Sail
- **Mailpit**: перехват email в development

### Дополнительные пакеты
- **Intervention Image**: обработка изображений
- **Maatwebsite Excel**: экспорт данных
- **Spatie Eloquent Sortable**: сортировка моделей
- **reCAPTCHA**: защита от ботов
- **YooKassa SDK**: платежная интеграция

## 📦 Установка

### Требования
- PHP 8.2 или выше
- Composer 2.x
- Node.js 18+ и npm
- Docker и Docker Compose (для локальной разработки)

### Шаги установки

1. **Клонируйте репозиторий**
```bash
git clone <repository-url> BELET-YG
cd BELET-YG
```

2. **Установите зависимости PHP**
```bash
composer install
```

3. **Настройте переменные окружения**
```bash
cp .env.example .env
```

Отредактируйте `.env` файл и укажите необходимые параметры:
- База данных
- Настройки почты
- API ключи (Avibus, YooKassa)
- reCAPTCHA ключи

4. **Сгенерируйте ключ приложения**
```bash
sail artisan key:generate
```

5. **Запустите Docker контейнеры**
```bash
./vendor/bin/sail up -d
```

6. **Выполните миграции и сидеры**
```bash
sail artisan migrate --seed
```

7. **Установите зависимости Node.js**
```bash
npm install
```

8. **Скомпилируйте frontend ресурсы**
```bash
npm run dev
# или для production
npm run build
```

9. **Создайте символические ссылки для storage**
```bash
sail artisan storage:link
```

10. **Запустите очереди (в отдельном терминале)**
```bash
sail artisan horizon
```

Приложение будет доступно по адресу: `http://localhost`

## 🔧 Разработка

### Запуск локального окружения

```bash
# Запустить все сервисы
./vendor/bin/sail up -d

# Запустить dev-сервер с hot reload
npm run dev

# Запустить Horizon для очередей
sail artisan horizon
```

### Альтернативный способ (через Composer script)

```bash
composer dev
```

Эта команда запустит одновременно:
- PHP dev сервер
- Queue worker
- Laravel Pail (логи)
- Vite dev сервер

### Полезные команды

```bash
# Очистка кэша
sail artisan cache:clear
sail artisan config:clear
sail artisan view:clear

# Запуск тестов
sail artisan test

# Форматирование кода (Laravel Pint)
./vendor/bin/pint

# Просмотр логов
sail artisan pail

# Деплой (через Deployer)
vendor/bin/dep deploy production
```

## 📁 Структура проекта

```
├── app/
│   ├── Console/Commands/      # Artisan команды
│   ├── Contracts/             # Интерфейсы
│   ├── Filament/              # Админ-панель Filament
│   │   ├── Pages/             # Кастомные страницы
│   │   ├── Resources/         # CRUD ресурсы
│   │   └── Widgets/           # Виджеты дашборда
│   ├── Http/
│   │   ├── Controllers/       # HTTP контроллеры
│   │   └── Middleware/        # Middleware
│   ├── Jobs/                  # Фоновые задачи
│   ├── Livewire/              # Livewire компоненты
│   │   ├── Pages/             # Страницы
│   │   ├── Modules/           # Переиспользуемые модули
│   │   └── PopUps/            # Модальные окна
│   ├── Mail/                  # Email классы
│   ├── Models/                # Eloquent модели
│   ├── Services/              # Бизнес-логика
│   │   ├── BiletAPI/          # Интеграция с API билетов
│   │   ├── TicketBooking/     # Логика бронирования
│   │   └── ImageCompress/     # Обработка изображений
│   └── Traits/                # Переиспользуемые traits
├── database/
│   ├── migrations/            # Миграции БД
│   ├── seeders/               # Сидеры
│   └── factories/             # Фабрики для тестов
├── docs/                      # Документация API
├── resources/
│   ├── views/                 # Blade шаблоны
│   ├── css/                   # Стили
│   ├── js/                    # JavaScript
│   └── img/                   # Изображения
├── routes/
│   ├── web.php                # Веб-маршруты
│   ├── api.php                # API маршруты
│   └── auth.php               # Маршруты аутентификации
└── tests/                     # Тесты
```

## 🎯 Основные функции

### Для пользователей
- ✅ Поиск и бронирование автобусных билетов
- ✅ Онлайн-оплата через YooKassa
- ✅ Личный кабинет с историей заказов
- ✅ Просмотр городов и направлений
- ✅ Новости и статьи о компании
- ✅ Информация о партнерских автовокзалах
- ✅ Аренда автобусов

### Для администраторов
- ✅ Управление билетами и заказами
- ✅ Управление пользователями
- ✅ Редактирование контента (новости, статьи, страницы)
- ✅ Управление городами и локациями
- ✅ Настройка популярных маршрутов
- ✅ Email шаблоны
- ✅ Мультиязычность контента
- ✅ Просмотр логов и мониторинг очередей

## 🔌 API Интеграции

### Avibus API
Интеграция с системой бронирования билетов. Документация находится в `docs/AvibusAPI/`

### YooKassa
Прием платежей. Требуется настройка в `.env`:
```env
YOOKASSA_SHOP_ID=your_shop_id
YOOKASSA_SECRET_KEY=your_secret_key
```

### reCAPTCHA
Защита форм. Настройка в `.env`:
```env
CAPTCHA_SITEKEY=your_site_key
CAPTCHA_SECRET=your_secret_key
```

## 🗄️ База данных

### Основные таблицы
- `users` - пользователи системы
- `tickets` - билеты
- `ticket_passengers` - пассажиры билетов
- `cities` - города
- `locations` - локации/остановки
- `location_groups` - группировка локаций
- `news` - новости
- `articles` - статьи
- `pages` - статические страницы
- `partner_bus_stations` - партнерские автовокзалы
- `popular_bus_routes` - популярные маршруты

## 🔐 Безопасность

- CSRF защита
- XSS защита
- SQL Injection защита через Eloquent ORM
- Rate limiting на API endpoints
- reCAPTCHA на формах
- Аутентификация через Sanctum
- Шифрование sensitive данных

## 🚀 Деплой

Проект использует [Deployer](https://deployer.org/) для автоматизации деплоя.

```bash
# Production деплой
vendor/bin/dep deploy production

# Staging деплой
vendor/bin/dep deploy staging
```

Конфигурация деплоя находится в `deploy.php`

## 📊 Мониторинг

### Laravel Horizon
Доступен по адресу: `http://localhost/horizon`

Мониторинг:
- Статус очередей
- Failed jobs
- Метрики производительности
- Throughput jobs

### Log Viewer
Доступен через админ-панель Filament для просмотра логов приложения в реальном времени.

## 🧪 Тестирование

```bash
# Запуск всех тестов
sail artisan test

# Запуск конкретного теста
sail artisan test --filter TestName

# Запуск с coverage
sail artisan test --coverage
```

## 📝 Переводы

Проект поддерживает мультиязычность:
- `lang/` - основные языковые файлы
- `lang-custom/` - кастомные переводы

Управление переводами доступно через Filament админ-панель.

## 🤝 Вклад в проект

1. Создайте feature branch (`git checkout -b feature/amazing-feature`)
2. Commit изменения (`git commit -m 'Add amazing feature'`)
3. Push в branch (`git push origin feature/amazing-feature`)
4. Создайте Pull Request

## 📄 Лицензия

MIT License

## 👥 Авторы

BELET-YG Development Team

## 📞 Поддержка

При возникновении вопросов или проблем:
1. Проверьте документацию в `/docs`
2. Создайте Issue в репозитории
3. Свяжитесь с командой разработки

---

**Примечание**: Этот проект находится в активной разработке. Некоторые функции могут быть изменены или улучшены в будущих версиях.

