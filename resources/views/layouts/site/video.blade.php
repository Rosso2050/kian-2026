@if(!is_null($user) && !is_null($user->userAlert))
    <div class="container my-2">
        <div class="alert {{$user->block==1?'alert-danger':'alert-warning'}} text-center font-weight-bold mb-0" style="border-radius: var(--kian-radius-md);">
            {{$user->userAlert->note}}
        </div>
    </div>
@endif