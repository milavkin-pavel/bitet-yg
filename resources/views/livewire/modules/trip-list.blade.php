<section class="search-trip">
    @if(is_array($trips) && !empty($trips))
    <div style="border-radius: 1.8125rem;margin: 40px 0;background: #fff;box-sizing: border-box;padding: 20px 3px;">
        @foreach($trips as $trip)
            <livewire:modules.trip-list-item :key="$trip['uidVedomost']" :$trip />
        @endforeach
    </div>
    @endif

    <div class="mt-5">
        <x-error-div />
    </div>

</section>
