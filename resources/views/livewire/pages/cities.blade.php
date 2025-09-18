@php
    use Illuminate\Support\Str;
@endphp

<div>
@section('title', 'Города')
@section('seo_title', 'Города России - расписание автобусов 2025')
@section('seo_description', 'Расписание автобусов по городам России. Междугородние и международные рейсы 2025. Выберите город и удобное время отправления.')

<main class="page">
    <div class="page__container">
        <!-- Вводный текст -->
        <section class="article">
            <div class="article__wrapper">
                <div class="article__content">
                    <p>
                        Расписание автобусов по городам России подготовлено для того, чтобы помочь вам найти оптимальный маршрут. 
                        В России представлено множество городов, и мы собрали информацию о самых популярных направлениях.
                    </p>
                    <p>
                        В данном разделе представлены расписания междугородних и международных автобусов на 2025 год. 
                        Выберите город, маршрут и удобное время отправления. Unitiki - эффективный помощник 
                        для планирования поездок по России и за рубеж, а также покупки билетов по выгодной цене.
                    </p>
                </div>
            </div>
        </section>

        <!-- Список городов -->
        <section class="cities-section">
            <div class="cities-section__wrapper">
                <div class="cities-section__grid">
                    @foreach($cities->chunk(ceil($cities->count() / 4)) as $column)
                        <div class="cities-section__column">
                            @foreach($column as $city)
                                <div class="cities-section__item">
                                    <a href="{{ route('city.detail', ['id' => $city->id, 'slug' => Str::slug($city->name)]) }}" 
                                       class="cities-section__link">
                                        {{ $city->name }}
                                        @if($city->region)
                                            <span class="cities-section__region">({{ $city->region }})</span>
                                        @endif
                                        <span class="cities-section__count">({{ $city->location_groups_count }} групп)</span>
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
</div>
