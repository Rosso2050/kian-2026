@extends('layouts.system.master')
@section('title',__('lang.Daily Report'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.Daily Report')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{route('admin.employee.create')}}" class="btn btn-success text-white"><i
                        class="fa fa-plus-square"></i> @lang('lang.new')
            </a>
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-header">
            <form action="">
                <div class="row">
                    <div class="col-1"><label for="column">@lang('lang.user')</label></div>
                    <div class="col-2">
                        <select name="user_id" id="user_id" class="form-control">
                            @foreach($users as $user)
                                <option value="{{$user->id}}" {{$user_id==$user->id?'selected':'' }} >{{$user->fullname}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-1"><label for="column">@lang('lang.From')</label></div>
                    <div class="col-2">
                        <input name="date_from" id="date_from" class="form-control" value="{{$date_from}}">
                    </div>
                    <div class="col-1"><label for="column">@lang('lang.To')</label></div>
                    <div class="col-2">
                        <input name="date_to" id="date_to" class="form-control" value="{{$date_to}}">
                    </div>
                    <div class="col-4">

                        <button type="submit" class="btn btn-primary"><i
                                    class="fa fa-search"></i> @lang('lang.search')</button>
                    </div>
                </div>
            </form>

        </div>
        <div class="card-body">
            <!-- /.row -->


            <div class="row">
                <div class="col-lg-12">
                    <div style="min-height: 300px;" class="table-responsive">
                        <table class="table table-bordered table-bordered  table-hover " id="example">
                            <thead>
                            <tr>
                                <th style="width:15%">@lang('lang.Day') </th>
                                <th style="width:85%">@lang('lang.Report')</th>

                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $item)
                                <tr style="{{$item->report==''?'background-color:#ffe2e2;':''}}">
                                    <td>
                                        <h5 class="text-primary">{{$item->day}}</h5>
                                    </td>
                                    <td style="text-align: right;direction: rtl;">
                                        {!! nl2br($item->report )!!}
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

    @include('layouts.system.modals.partials.dt_script')

    <script>


    </script>



@endsection
