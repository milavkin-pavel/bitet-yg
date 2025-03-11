<div >
    @if(is_array($trips))
    <div style="border-radius: 1.8125rem;margin: 40px 0;background: #fff;box-sizing: border-box;padding: 20px;">
        <h3>Найдено билетов: {{count($trips)}}</h3>

        @foreach($trips as $trip)
            <livewire:modules.trip-list-item :key="$trip['uidVedomost']" :$trip />
        @endforeach
    </div>
    @endif

    @if ($errors->any())
        <div style="color: red; font-weight: bold;text-align: center;padding: 50px 5px;border: 1px solid red;border-radius: 1.8125rem;margin: 40px 0;background: #fff;font-size: 16px;">
        @foreach ($errors->all() as $error)
             <div>{{$error}}</div>
             @break
        @endforeach
        </div>
    @endif

</div>
