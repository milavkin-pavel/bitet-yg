@section('title', $page->title)
@section('seo_title', $page->seo_title)
@section('seo_description', $page->seo_description)
<main class="page">
    <div class="page__container">
        <section class="article">
            <div class="article__img-block">
                <picture><img src="{{Storage::url($page->images[0])}}" alt="placeholder-img"></picture>
                <h1>
                    {{$page->title}}
                </h1>
                @if($page->slug == 'bus-rental')
                    <a href="#" data-popup="#rent" class="rent__btn">Заказать автобус</a>
                @endif
            </div>
            <div class="article__wrapper">


                {!! str($page->content)->sanitizeHtml() !!}
            </div>
        </section>
    </div>
</main>