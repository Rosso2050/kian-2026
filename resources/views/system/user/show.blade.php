@extends("layouts.system.master")
@section('title', $user->ref_id)


@section("styles")
    <style>
        .auth-box {
            padding-bottom: 0;
        }
        .scb-button-md {
            padding: 0.5rem 0.5rem;
            font-size: 1.25rem;
            border-radius: 7px;
        }
    </style>
@endsection
@section("content")
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.users')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
    @include('system.user.partials.profile_box')
{{--    @include('system.user.partials.permissions_box')--}}
    @include('system.user.partials.balances_box')
    @include('system.user.partials.timeline_box')
    @if($user->type == 1 || $user->type == 3)
        @include('system.user.partials.network_box')
        @include('system.user.partials.nodes_box')
        @include('system.user.partials.commission')
    @elseif($user->type ==2)

    @endif
    @include('system.user.partials.ranks_box')
    @include('system.user.partials.transactions')
        </div>
    </div>
@endsection


@section("scripts")
    <script>

        $("#tree-con").orgChart({container: $("#main-network"), interactive: true, showLevels: 3});
    </script>
@endsection