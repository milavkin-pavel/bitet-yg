@section('title', 'Статьи')
@section('seo_title', 'Статьи')
@section('seo_description', 'Статьи')
<main class="page">
    <div class="page__container">
        <div class="breadcrumbs">
            <ul>
                <li>
                    <a href="{{route('home')}}">Главная</a>
                </li>
                <li>
                    Статьи
                </li>
            </ul>
        </div>
        <section class="slide-block slide-block--bottom-arrows">
            <h1>Последние статьи</h1>
            <div class="slide-block__slider slide-block__slider--triple swiper swiper-initialized swiper-horizontal swiper-pointer-events swiper-backface-hidden">
                <div class="slide-block__nav-btns">
                    <div class="slide-block__prev-btn icon-arrow swiper-button-disabled"></div>
                    <div class="slide-block__next-btn icon-arrow"></div>
                </div>
                <div class="slide-block__swiper swiper-wrapper" >
                    
                    @foreach($acticles as $articleChunk)
                    <div class="slide-block__slide swiper-slide swiper-slide-active" >
                        @foreach($articleChunk as $article)
                        <a href="{{route('article', ['id' => $article->id, 'slug' => $article->slug])}}" class="slide-block__block">
                            <div class="slide-block__img-block">
                                <picture>
                                        <img src="{{\App\Services\ImageCompress\ImageCompressFacade::compress($article->firstImage()->path, 450)}}" 
                                                 alt="{{ $article->firstImage()->alt }}" 
                                                 title="{{ $article->firstImage()->title }}" >

                                </picture>
                            </div>
                            <p class="slide-block__block-title">
                                {{$article->title}}
                            </p>
                        </a>
                        @endforeach
                    </div>
                    @endforeach

                </div>
                <div class="slide-block__pagination swiper-pagination-clickable swiper-pagination-bullets swiper-pagination-horizontal"><span class="swiper-pagination-bullet swiper-pagination-bullet-active"></span><span class="swiper-pagination-bullet"></span><span class="swiper-pagination-bullet"></span><span class="swiper-pagination-bullet"></span><span class="swiper-pagination-bullet"></span><span class="swiper-pagination-bullet"></span><span class="swiper-pagination-bullet"></span></div>
            </div>
        </section>
    </div>
</main>