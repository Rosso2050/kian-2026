@extends('layouts.system.master')
@section('title', $title.' | ' .$promo->title)


@section("content")
    <section class="content">
        @include('layouts.system.alert')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{$title}} | {{$promo->title}}</h3>
            </div>
            <div class="card-body">
                <form method="post" action="{{route('super_admin.promo.update')}}">
                    @csrf
                    <input type="hidden" name="id" value="{{$promo->id}}">
                    <div class="row form-group">
                        @foreach(json_decode($promo->attributes,true) as $key=>$item)
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                            <strong>{{str_replace('_',' ',$key)}}</strong><br>
                            <input required type="number" min="1"  name="data[{{$key}}]" value="{{$item}}" class="form-control">
                        </div>
                        @endforeach
                    </div>
                    <div>
                        <button type="submit" class="btn btn-primary">@lang('lang.update')</button>
                    </div>
                </form>
            </div>
        </div>
    </section>
@endsection