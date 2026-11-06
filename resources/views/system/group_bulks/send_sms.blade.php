@extends('layouts.system.master')
@section('title',__('lang.Mobile groups') .' | '.__('lang.send sms'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor"><a href="{{route('admin.bulk.groups.index')}}">@lang('lang.Mobile groups')</a> | @lang('lang.send sms')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>@lang('lang.send sms')</h3></div>
        <div class="card-body">
            @include('layouts.system.alert')
            <form action="{{route('admin.bulk.groups.send_sms.execute')}}" method="post">
                @csrf
                <input type="hidden" name="id" value="{{$user_group->id}}">
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>Group</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <strong>{{$user_group->title}}</strong>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>@lang('lang.language')</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <select name="language" class="form-control">
                            <option value="2">@lang('lang.arabic')</option>
                            <option value="1">@lang('lang.english')</option>
                        </select>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>@lang('lang.message')</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <textarea name="message" class="form-control"></textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark btn-block">@lang('lang.submit')</button>
            </form>
        </div>
    </div>



@endsection

@section('scripts')

    <script>
        $('#user_ids').select2();
    </script>




@endsection
