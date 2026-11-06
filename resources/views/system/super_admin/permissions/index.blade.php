@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')
        @include('system.permissions.partials.roles')

        @include('system.permissions.partials.permissions')

    </section>
@endsection