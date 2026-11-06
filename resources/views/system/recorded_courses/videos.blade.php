@extends('layouts.system.master')
@section('title',__('lang.recorded_courses'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.recorded_courses') | {{getDataOfLang($course->title)}}</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.video')</h4>
        </div>
        <div class="card-body">
            @include('layouts.system.alert')
            <form role="form" method="post" action="{{route('admin.recorded_courses.videos.store',$course->id)}}" id="myform">
                {{csrf_field()}}
                <div class="form-group row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <label> @lang('lang.title')</label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                        <input name="title" type="text" class="form-control" required>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <label> Iframe</label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                        <textarea name="embed_iframe_code" class="form-control" rows="3" required></textarea>
                    </div>
                </div>
                <div class="form-group row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <button type="submit" class="btn btn-primary btn-block">@lang('lang.save')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.lectures')</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('lang.title')</th>
                        <th>Iframe</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($videos as  $index=>$item)
                        <tr>
                            <td>{{$index+1}}</td>
                            <td>{{$item->title}}</td>
                            <td>{!! $item->embed_iframe_code !!}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

