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
                        Найдите идеальный маршрут для вашего путешествия! Мы собрали актуальную информацию о рейсах 
                        по всем крупным городам России и популярным международным направлениям.
                    </p>
                    <p>
                        В нашем каталоге представлены расписания автобусов на 2025 год с возможностью выбора 
                        удобного времени отправления. БилетЮГ поможет спланировать комфортную поездку 
                        и приобрести билеты по выгодным ценам.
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
