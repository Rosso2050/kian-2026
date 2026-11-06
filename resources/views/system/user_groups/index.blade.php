@extends('layouts.system.master')
@section('title',__('lang.user groups'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.user groups')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>@lang('lang.Add_New')</h3></div>
        <div class="card-body">
            @include('layouts.system.alert')
            <form action="{{route('admin.user.groups.store')}}" method="post">
                @csrf
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>title</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <input name="title" class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>@lang('lang.users')</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <select style="width: 100%" multiple id="user_ids" name="user_ids[]" class="form-control">
                            @foreach(\App\Entities\User::orderBy('updated_at','desc')->get(['id','ref_id','fullname']) as $item)
                                <option value="{{$item->id}}">{{$item->fullname.' [ '.$item->ref_id.' ] '}}</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark btn-block">@lang('lang.submit')</button>
            </form>
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-header">
            <h3 class="box-title">@lang('lang.user groups') ({{$data->count()}})</h3>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12">


                    <div class="table-responsive">
                        <table class="table table-bordered table-bordered  table-hover ">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('lang.title')</th>
                                <th>@lang('lang.count')</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $i=>$item)

                                <tr>
                                    <td>{{$i+1}}</td>
                                    <td>{{$item->title}}</td>
                                    <td>{{count($item->Users)}}</td>
                                    <td>
                                        <a  href="{{route('admin.user.groups.edit',$item->id)}}"
                                           class="btn btn-warning text-white">@lang('lang.edit')</a>
                                        <a href="{{route('admin.user.groups.send_sms',$item->id)}}"
                                           class="btn btn-dark text-white">@lang('lang.send sms')</a>
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>

                </div>

            </div>
        </div>
    </div>


@endsection

@section('scripts')

    <script>
        $('#user_ids').select2();
    </script>




@endsection
