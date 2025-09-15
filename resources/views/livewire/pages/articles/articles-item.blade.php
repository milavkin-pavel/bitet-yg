@section('title', $article->title)
@section('seo_title', $article->seo_title)
@section('seo_description', $article->seo_description)

<main class="page">
    <div class="page__container">
        <div class="breadcrumbs">
            <ul>
                <li>
                    <a href="{{route('home')}}">Главная</a>
                </li>
                <li>
                    <a href="{{route('articles')}}">Статьи</a>
                </li>
                <li>{{$article->title}}</li>
            </ul>
        </div>
        <section class="article">
            <div class="article__img-block">
                <picture>
                    <img src="{{$article->firstImage()->url}}"
                        alt="{{ $article->firstImage()->alt }}" 
                        title="{{ $article->firstImage()->title }}"
                    >
                </picture>
                <div class="title-main">
                    {{$article->title}}
                </div>
            </div>
            <div class="article__wrapper">
                {!! str($article->content)->sanitizeHtml() !!}
            </div>
        </section>
    </div>
</main>