@extends('layouts.system.master')
@section('title', $title)



@section('content')

    <section class="content">
        @include('layouts.system.alert')

        @include('system.reports.partials.totals')
        @include('system.reports.partials.users')
        @include('system.reports.partials.status')
    </section>
@endsection