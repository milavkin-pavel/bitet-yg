<div>
    @section('title', $locationGroup->name)
    @section('seo_title', $locationGroup->seo_title ?: "Автовокзал {$locationGroup->name} - расписание автобусов 2025")
    @section('seo_description', $locationGroup->seo_description ?: "Расписание автобусов с автовокзала {$locationGroup->name}. Междугородние и международные рейсы 2025. Выберите удобное время отправления.")

    <main class="page">
        <div class="page__container">

            <livewire:modules.search-trip :title="'Автовокзал ' . $locationGroup->name" />
            <livewire:modules.trip-list />

            <!-- Хлебные крошки -->
            <div class="breadcrumbs">
                <ul>
                    <li>
                        <a href="{{ route('home') }}">Главная</a>
                    </li>
                    <li>
                        <a href="{{ route('cities') }}">Города</a>
                    </li>
                    <li>{{ $locationGroup->name }}</li>
                </ul>
            </div>

            <div class="city-content">
                <!-- Информация об автовокзале -->
                <section class="article">
                    <div class="location-group-detail-card">
                        <div class="location-group-detail-card__header">
                            <div class="location-group-detail-card__icon">
                                <i class="fas fa-building"></i>
                            </div>
                            <h3 class="location-group-detail-card__title">{{ $locationGroup->name }}</h3>
                        </div>

                        <div class="location-group-detail-card__content">
                            @if($locationGroup->address)
                            <div class="location-group-detail-card__info">
                                <div class="location-group-detail-card__info-icon">
                                    <i class="fas fa-map-marker-alt"></i>
                                </div>
                                <div class="location-group-detail-card__info-content">
                                    <strong>Адрес:</strong>
                                    <span>{{ $locationGroup->address }}</span>
                                </div>
                            </div>
                            @endif

                            @if($locationGroup->phone)
                            <div class="location-group-detail-card__info">
                                <div class="location-group-detail-card__info-icon">
                                    <i class="fas fa-phone"></i>
                                </div>
                                <div class="location-group-detail-card__info-content">
                                    <strong>Телефон:</strong>
                                    <a href="tel:{{ $locationGroup->phone }}" class="location-group-detail-card__phone">{{ $locationGroup->phone }}</a>
                                </div>
                            </div>
                            @endif

                            @if($locationGroup->working_hours)
                            <div class="location-group-detail-card__info">
                                <div class="location-group-detail-card__info-icon">
                                    <i class="fas fa-clock"></i>
                                </div>
                                <div class="location-group-detail-card__info-content">
                                    <strong>Режим работы:</strong>
                                    <span>{{ $locationGroup->working_hours }}</span>
                                </div>
                            </div>
                            @endif
                        </div>

                        @if($locationGroup->how_to_get || $locationGroup->description)
                        <div class="location-group-detail-card__additional">
                            @if($locationGroup->how_to_get)
                            <div class="location-group-detail-card__section">
                                <h4 class="location-group-detail-card__section-title">
                                    <i class="fas fa-route"></i>
                                    Как добраться
                                </h4>
                                <div class="location-group-detail-card__section-content">
                                    {!! nl2br(e($locationGroup->how_to_get)) !!}
                                </div>
                            </div>
                            @endif

                            @if($locationGroup->description)
                            <div class="location-group-detail-card__section">
                                <h4 class="location-group-detail-card__section-title">
                                    <i class="fas fa-info-circle"></i>
                                    Описание
                                </h4>
                                <div class="location-group-detail-card__section-content">
                                    {!! $locationGroup->description !!}
                                </div>
                            </div>
                            @endif
                        </div>
                        @endif

                    </div>
                </section>
            </div>

        </div>
    </main>

    <style>
        /* Основные стили контента */
        .city-content {
            background: linear-gradient(135deg, #ffffff 0%, #f8fafc 100%);
            border-radius: 1.5rem;
            padding: 2.5rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.1);
            margin-top: 2rem;
        }

        /* Стили для детальной информации об автовокзале */
        .location-group-detail-card {
            background: #ffffff;
            border-radius: 1rem;
            padding: 2rem;
            box-shadow: 0 4px 6px rgba(0, 0, 0, 0.05);
            border: 1px solid #e2e8f0;
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .location-group-detail-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, #3b82f6, #8b5cf6, #06b6d4);
        }

        .location-group-detail-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 20px 40px rgba(0, 0, 0, 0.1);
        }

        .location-group-detail-card__header {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
        }

        .location-group-detail-card__icon {
            width: 3rem;
            height: 3rem;
            background: linear-gradient(135deg, #3b82f6, #1d4ed8);
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.25rem;
        }

        .location-group-detail-card__title {
            font-size: 1.5rem;
            font-weight: 700;
            color: #1e293b;
            margin: 0;
        }

        .location-group-detail-card__content {
            margin-bottom: 1.5rem;
        }

        .location-group-detail-card__info {
            display: flex;
            align-items: flex-start;
            gap: 0.75rem;
            margin-bottom: 1rem;
            padding: 0.75rem;
            background: #fefefe;
            border-radius: 0.5rem;
            border: 1px solid #f1f5f9;
        }

        .location-group-detail-card__info-icon {
            width: 1.5rem;
            height: 1.5rem;
            color: #3b82f6;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }

        .location-group-detail-card__info-content {
            flex: 1;
        }

        .location-group-detail-card__info-content strong {
            color: #374151;
            font-weight: 600;
            display: block;
            margin-bottom: 0.25rem;
        }

        .location-group-detail-card__phone {
            color: #3b82f6;
            text-decoration: none;
            font-weight: 500;
        }

        .location-group-detail-card__phone:hover {
            text-decoration: underline;
        }

        .location-group-detail-card__additional {
            margin-bottom: 1.5rem;
        }

        .location-group-detail-card__section {
            margin-bottom: 1.5rem;
        }

        .location-group-detail-card__section-title {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            font-size: 1.1rem;
            font-weight: 600;
            color: #1e293b;
            margin-bottom: 0.75rem;
        }

        .location-group-detail-card__section-title i {
            color: #3b82f6;
        }

        .location-group-detail-card__section-content {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 0.5rem;
            font-size: 0.95rem;
            line-height: 1.6;
            color: #4b5563;
        }

        /* Адаптивность */
        @media (max-width: 768px) {
            .city-content {
                padding: 1.5rem;
                margin-top: 1rem;
            }

            .location-group-detail-card {
                padding: 1.5rem;
            }

            .location-group-detail-card__header {
                flex-direction: column;
                text-align: center;
                gap: 0.75rem;
            }
        }

        @media (max-width: 480px) {
            .city-content {
                padding: 1rem;
                border-radius: 1rem;
            }

            .location-group-detail-card {
                padding: 1rem;
            }

            .location-group-detail-card__title {
                font-size: 1.25rem;
            }
        }
    </style>
</div>
