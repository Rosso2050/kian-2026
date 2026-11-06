@extends('layouts.system.master')
@section('title', $title)


@section("content")
    <section class="content">
        @include('layouts.system.alert')
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">{{$title}}</h3>
            </div>
            <div class="box-body">
                <form method="post">

                    @include('system.admins.form')

                    <div>
                        <button type="submit" class="btn btn-primary">Add Admin</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection