@section('title', 'Автовокзалы')
@section('seo_title', 'Автовокзалы России - расписание автобусов 2025')
@section('seo_description', 'Расписание автобусов из автовокзалов России. Междугородние и международные рейсы 2025. Выберите автовокзал, маршрут и удобное время отправления.')

<main class="page">
    <div class="page__container">
        <!-- Вводный текст -->
        <section class="article">
            <div class="article__wrapper">
                <div class="article__content">
                    <p>
                        Расписание автобусов из автовокзалов подготовлено для того, чтобы помочь вам найти оптимальный маршрут. 
                        В России представлено множество направлений, и мы собрали информацию о самых популярных автовокзалах.
                    </p>
                    <p>
                        В данном разделе представлены расписания междугородних и международных автобусов на 2025 год. 
                        Выберите автовокзал, маршрут и удобное время отправления. Unitiki - эффективный помощник 
                        для планирования поездок по России и за рубеж, а также покупки билетов по выгодной цене.
                    </p>
                </div>
            </div>
        </section>

        <!-- Список групп автовокзалов -->
        <section class="cities-section">
            <div class="cities-section__wrapper">
                <div class="cities-section__grid">
                    @foreach($locationGroups->chunk(ceil($locationGroups->count() / 4)) as $column)
                        <div class="cities-section__column">
                            @foreach($column as $locationGroup)
                                <div class="cities-section__item">
                                    <a href="{{ route('home') }}?group={{ $locationGroup->id }}" 
                                       class="cities-section__link">
                                        Автовокзалы {{ $locationGroup->name }}
                                        <span class="cities-section__count">({{ $locationGroup->locations_count }})</span>
                                    </a>
                                </div>
                            @endforeach
                        </div>
                    @endforeach
                </div>
            </div>
        </section>
    </div>
</main>
