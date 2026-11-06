@extends('layouts.system.master')
@section('title',__('lang.deposits'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <style>
        .dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter{
            display: block;
        }
    </style>
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.deposits')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    @csrf


                    <div class="box box-solid">
                        <div class="box-header">
                            <h3 class="box-title">@lang('lang.deposits') ({{$data->total()}})</h3>
                        </div>
                        <div class="box-body">

                            {{--<form method="get">--}}
                            {{--<label for="search">Search</label>--}}
                            {{--<input name="search" id="search"--}}
                            {{--value="{{isset($_GET['search'])?$_GET['search']:''}}">--}}
                            {{--<input class="btn btn-success" type="submit" value="Search">--}}
                            {{--@isset($_GET['search'])--}}
                            {{--<a href="{{route('admin.questions.index')}}"--}}
                            {{--class="btn btn-danger">@lang('lang.cancel_search')</a>--}}
                            {{--@endisset--}}
                            {{--</form>--}}
                            <div class="table-responsive">
                                <table class="table table-bordered " id="example">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('lang.bank')</th>
                                        <th>@lang('lang.ir')</th>
                                        <th>@lang('lang.amount')</th>
                                        <th>@lang('lang.trans_person_mobile')</th>
                                        <th>@lang('lang.photo')</th>
                                        <th>@lang('lang.trans_datetime')</th>
                                        <th>@lang('lang.datetime')</th>
                                        <th>@lang('lang.status')</th>
                                        <th>@lang('lang.actions')</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($data as $i=>$item)

                                        <tr>
                                            <td>{{$i+1}}</td>
                                            <td>{{$item->bank->name}}</td>
                                            <td>{{$item->user->ref_id}}</td>
                                            <td>{{$item->cashAmount}}</td>
                                            <td>{{$item->trans_person}}</td>
                                            <td><a class="btn btn-danger text-white" href="javascript:void(0)" onclick="enlarge_img('{{url('deposits/'.$item->attach)}}')"><i class="fa fa-eye"></i> </a>
                                                {{--<img onclick="enlarge_img('{{url('deposits/'.$item->attach)}}')"--}}
                                                     {{--src="{{url('deposits/'.$item->attach)}}" width="50">--}}
                                            </td>
                                            <td>{{$item->trans_datetime}}</td>
                                            <td>{{$item->created_at}}</td>
                                            <td>{{DepositTypes[$item->status]}}</td>

                                            <td>
                                                @if($item->status==0)
                                                    <a href="javascript:void(0)"
                                                       onclick="confirm('Confirm تأكيد')?window.location.href='{{route('admin.deposits.change.status',[$item->id,2])}}':''"
                                                       class="btn btn-danger btn-block text-white">@lang('lang.refused')</a>
                                                    &nbsp;
                                                    <a href="javascript:void(0)"
                                                       onclick="confirm('Confirm تأكيد')?window.location.href='{{route('admin.deposits.change.status',[$item->id,1])}}':''"
                                                       class="btn btn-success btn-block text-white">Approve</a>
                                                @endif
                                            </td>
                                        </tr>




                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>

                        <div class="box-footer">
                            {{$data->links()}}
                        </div>

                    </div>


                </div>

            </div>
        </div>
    </div>


@endsection

@section('scripts')

    @include('layouts.system.modals.partials.dt_script')

    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    ['10 rows', '25 rows', '50 rows', 'Show all']
                ],
                "pageLength": 50,
                buttons:
                    [
                        'excel',
                        'pdf',
                        'pageLength',
                    ],
                "bSort": false,
            });
        });
    </script>




@endsection
