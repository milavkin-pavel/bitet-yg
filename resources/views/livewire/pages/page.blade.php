@section('title', $page->title)
@section('seo_title', $page->seo_title)
@section('seo_description', $page->seo_description)
<main class="page">
    <div class="page__container">
        <section class="article">
            <div class="article__img-block">
                <picture>

                    <img src="{{$page->firstImage()->url}}"
                        alt="{{ $page->firstImage()->alt }}" 
                        title="{{ $page->firstImage()->title }}"
                    >

                </picture>
                <div class="title-main">
                    {{$page->title}}
                </div>
                @if($page->slug == 'bus-rental')
                    <a href="#" data-popup="#rent" class="rent__btn">Заказать автобус</a>
                @endif
            </div>

                @if($page->slug == 'reference')
                    <section class="spoiler">
                        <div data-spollers class="spollers" style="margin-top: 0;">
                            @foreach($references as $reference)
                            <div class="spollers__item">
                                <button type="button" data-spoller class="spollers__title icon-arrow">
                                    {{$reference->title}}
                                </button>
                                <div class="spollers__body">
                                    {!!$reference->getWrappedContent()!!}
                                </div>
                            </div>
                            @endforeach
                        </div>
                    </section>
                @else
                    <div class="article__wrapper">
                    {!! str($page->content)->sanitizeHtml() !!}
                    </div>
                @endif
            
        </section>
    </div>
</main>