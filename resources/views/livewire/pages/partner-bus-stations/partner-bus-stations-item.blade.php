@section('title', $partnerBusStation->title)
@section('seo_title', $partnerBusStation->seo_title)
@section('seo_description', $partnerBusStation->seo_description)
<main class="page">
    <div class="page__container">
        <section class="article">
            <div class="article__img-block">
                <picture>
                    <img src="{{$partnerBusStation->firstImage()->url}}"
                        alt="{{ $partnerBusStation->firstImage()->alt }}" 
                        title="{{ $partnerBusStation->firstImage()->title }}">
                </picture>
                <h1>
                    {{$partnerBusStation->title}}
                </h1>
            </div>
            <div class="article__wrapper">
                {!! str($partnerBusStation->content)->sanitizeHtml() !!}
            </div>
        </section>
    </div>
</main>