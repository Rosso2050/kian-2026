<div class="dropdown">
    <a href="javascript:void(0)" class="dropdown-toggle u-dropdown link hide-menu"
       data-toggle="dropdown" role="button" aria-haspopup="true"
       aria-expanded="false">@if(\Illuminate\Support\Facades\Auth::check()){{\Illuminate\Support\Facades\Auth::user()->name}}@endif

    </a>

    <div class="dropdown-menu animated flipInY">

        <a href="{{url('users/password/change')}}" class="dropdown-item">
            <i class="fa fa-shield-alt"></i> تغيير كلمة السر</a>

        <a href="{{url('logout')}}" class="dropdown-item">
            <i class="fa fa-power-off"></i> تسجيل الخروج</a>
        <!-- text-->
    </div>
</div>