@extends("layouts.system.um_layout")
@section('title', $user->ref_id.' | Directs')

@section('content')
    <div id="node-history" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
        <header class="auth-header">
            <h4>
                <i class="fa fa-user"></i>
                Directs ({{$referrals->count()}})
                <hr>
            </h4>
        </header>

        <div class="box-body">
            @include("system.user.partials.directs_table")
        </div>
    </div>
@endsection