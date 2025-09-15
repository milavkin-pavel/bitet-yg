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
                <div class="title-main">
                    {{$partnerBusStation->title}}
                </div>
            </div>
            <div class="article__wrapper">
                {!! str($partnerBusStation->content)->sanitizeHtml() !!}
            </div>
        </section>
    </div>
</main>