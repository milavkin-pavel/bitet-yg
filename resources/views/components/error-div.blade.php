<div>
    @if ($errors->any())
        <div class="text-red-600 py-5 px-3 text-center w-full font-bold border-red-200 border-1 bg-red-50 border-dotted text-lg rounded-3xl">
        @foreach ($errors->all() as $error)
             <div>{{$error}}</div>
             @break
        @endforeach
        </div>
    @endif
</div>