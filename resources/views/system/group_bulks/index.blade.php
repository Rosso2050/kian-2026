@extends('layouts.system.master')
@section('title',__('lang.Mobile groups'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.Mobile groups')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>@lang('lang.Add_New')</h3></div>
        <div class="card-body">
            @include('layouts.system.alert')
            <form action="{{route('admin.bulk.groups.store')}}" method="post">
                @csrf
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>title</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <input required name="title" class="form-control" value="{{old('title', $preview_title ?? '')}}">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>@lang('lang.mobile')</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <textarea required rows="10" style="width: 100%" name="mobiles" class="form-control" placeholder="01012321232,01113333333,01252526363">{{old('mobiles', $preview_mobiles ?? '')}}</textarea>
                    </div>
                </div>
                <button type="submit" class="btn btn-dark btn-block">@lang('lang.submit')</button>
            </form>
        </div>
    </div>
    <div class="card">
        <div class="card-header"><h3>Generate Mobiles</h3></div>
        <div class="card-body">
            <form action="{{route('admin.bulk.groups.preview')}}" method="post">
                @csrf
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>Start date</label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <input type="date" name="start_date" value="{{old('start_date', $preview_start_date ?? ($default_start_date ?? ''))}}" class="form-control">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>End date</label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <input type="date" name="end_date" value="{{old('end_date', $preview_end_date ?? ($default_end_date ?? ''))}}" class="form-control">
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>Conditions</label>
                    </div>
                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <label style="margin-right: 15px;">
                            <input type="radio" name="filter_mode" value="created" required
                                   {{old('filter_mode', $preview_filter_mode ?? 'created') == 'created' ? 'checked' : ''}}>
                            Created within range
                        </label>
                        <label style="margin-right: 15px;">
                            <input type="radio" name="filter_mode" value="orders" required
                                   {{old('filter_mode', $preview_filter_mode ?? 'created') == 'orders' ? 'checked' : ''}}>
                            Orders (type=3) within range
                        </label>
                        <label>
                            <input type="radio" name="filter_mode" value="checks" required
                                   {{old('filter_mode', $preview_filter_mode ?? 'created') == 'checks' ? 'checked' : ''}}>
                            Checks (type=5) within range
                        </label>
                    </div>
                </div>
                <div class="row form-group">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                        <button type="submit" class="btn btn-primary btn-block">Preview</button>
                    </div>
                </div>
            </form>

            @if(isset($preview_users))
                <hr>
                <div class="row">
                    <div class="col-lg-12">
                        <h4>Users: {{$preview_users->count()}}</h4>
                    </div>
                </div>



                <div class="row" style="margin-top: 15px;">
                    <div class="col-lg-12">
                        <div class="table-responsive">
                            <table class="table table-bordered table-hover">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>@lang('lang.ir')</th>
                                    <th>@lang('lang.fullname')</th>
                                    <th>@lang('lang.mobile')</th>
                                    <th>Created at</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($preview_users as $i=>$u)
                                    <tr>
                                        <td>{{$i+1}}</td>
                                        <td>{{$u->ref_id}}</td>
                                        <td>{{$u->fullname}}</td>
                                        <td>{{$u->mobile}}</td>
                                        <td>{{$u->created_at}}</td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            @endif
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
                                <th>@lang('lang.mobile')</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $i=>$item)

                                <tr>
                                    <td>{{$i+1}}</td>
                                    <td>{{$item->title}}</td>
                                    <td>{{\Illuminate\Support\Str::limit(json_decode($item->mobiles),50,'...')}}</td>
                                    <td>
                                        <a  href="{{route('admin.bulk.groups.edit',$item->id)}}"
                                           class="btn btn-warning text-white">@lang('lang.edit')</a>
                                        <a href="{{route('admin.bulk.groups.send_sms',$item->id)}}"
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
