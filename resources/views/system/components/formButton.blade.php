<form action="{{$data['route']}}" method="post" class="confirm" style="display: inline;">
    @csrf
    <button class="btn {{$data['class'] or "btn-default"}} text-dark">
        {{ $slot }}
    </button>
</form>