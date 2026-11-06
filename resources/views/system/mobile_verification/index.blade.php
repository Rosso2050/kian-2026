@extends('layouts.system.master')
@section('title',__('lang.Mobile Verification'))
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
            <h4 class="text-themecolor">@lang('lang.Mobile Verification')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">


        <div class="card-body">
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    @csrf


                    <div class="box box-solid">
                        <div class="box-header">
                            <h3 class="box-title">@lang('lang.Mobile Verification') ({{$data->count()}})</h3>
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
                                        <th>@lang('lang.mobile')</th>
                                        <th>@lang('lang.code')</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($data as $i=>$item)

                                        <tr>
                                            <td>{{$i+1}}</td>
                                            <td>{{$item->mobile}}</td>
                                            <td>{{$item->code}}</td>

                                        </tr>




                                    @endforeach
                                    </tbody>
                                </table>
                            </div>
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
