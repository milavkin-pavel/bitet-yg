@section('title', $news->title)
@section('seo_title', $news->seo_title)
@section('seo_description', $news->seo_description)

<main class="page">
    <div class="page__container">
        <div class="breadcrumbs">
            <ul>
                <li>
                    <a href="{{route('home')}}">Главная</a>
                </li>
                <li>
                    <a href="{{route('news')}}">Новости</a>
                </li>
                <li>{{$news->title}}</li>
            </ul>
        </div>
        <section class="article">
            <div class="article__img-block">
                <picture><img src="{{Storage::url($news->images[0])}}" alt="placeholder-img"></picture>
                <div class="title-main">
                    {{$news->news_date}} {{$news->title}}
                </div>
            </div>
            <div class="article__wrapper">
                {!! str($news->content)->sanitizeHtml() !!}
            </div>
        </section>
    </div>
</main>