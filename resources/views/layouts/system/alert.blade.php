@if(Session::has('flash_message'))
    <div style="color: white;" class="alert bg-success">
        <strong id="flash_message">{!! session('flash_message') !!}</strong>
    </div>
@endif
@if($errors->any())
    @foreach($errors->all() as $error)
        <div style="color: white;" class="alert bg-danger">
            <strong>{{ $error }}</strong>
        </div>
    @endforeach
@endif
