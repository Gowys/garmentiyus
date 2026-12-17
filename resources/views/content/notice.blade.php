@if(session('status'))<p class="message" role="status">{{ session('status') }}</p>@endif
@if($errors->any())
    <div class="message error" role="alert">
        @foreach($errors->all() as $message)<div>{{ $message }}</div>@endforeach
    </div>
@endif
