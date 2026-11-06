@extends('layouts.site.master')
@section('title',__('lang.messages'))
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>

@endsection

@section('content')
    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li class="active">@lang('lang.messages')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row form-group">
                <div class="col-md-12 col-sm-12 col-xs-12">


                    @foreach($messages as $message)
                        <article class="article">
                            <div class="article-meta-date">
                                <small>{{date('d-m-Y',strtotime($message->created_at))}}</small>
                            </div>
                            @if(!is_null($message->photo))
                                <figure class="article-media-container">
                                    <img style="width: 150px"
                                         src="{{url('/cust_service/'.$message->photo)}}"
                                         alt="blog post">
                                </figure>
                            @endif
                            <h3>{{$message->message}}</h3>

                            <div class="article-content-container text-info">
                                <h4 class="btn btn-block btn-info">@lang('lang.answer')</h4>
                                <br>
                                <h4>
                                    {{!is_null($message->answer)?$message->answer:'سيتم الرد على الرسالة قريبا'}}
                                </h4></div>
                        </article>
                        <hr>
                        <hr>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>
    <script src="https://www.google.com/recaptcha/api.js"></script>

    <script>
        $('#category_id').select2();
        $('#city_id').select2();
    </script>

@endsection