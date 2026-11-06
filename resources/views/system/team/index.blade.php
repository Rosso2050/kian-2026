@extends('layouts.system.master')
@section('title',__('lang.team'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <style>
        .dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter {
            display: block;
        }
    </style>
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.team')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    @include('layouts.system.alert')
    <div class="card">
        <div class="card-header">
            <h3>Add New</h3>
        </div>
        <div class="card-body">
            <form method="post" action="{{route('admin.team.store')}}">
                @csrf
                <div class="row">
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label>Title</label>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <input type="text" name="title" class="form-control">
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <input class="btn btn-success" type="submit" value="Add">
                    </div>
                </div>



            </form>
        </div>
    </div>
    <div class="card">


        <div class="card-body">
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">



                    <div class="box box-solid">
                        <div class="box-header">
                            <h3 class="box-title">@lang('lang.team') ({{$data->count()}})</h3>
                        </div>
                        <div class="box-body">


                            <div class="table-responsive">
                                <table class="table table-bordered " id="example">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>@lang('lang.title')</th>
                                        <th>@lang('lang.status')</th>
                                        <th>@lang('lang.actions')</th>
                                    </tr>
                                    </thead>
                                    <tbody>

                                    @foreach($data as $i=>$item)

                                        <tr>
                                            <td>{{$i+1}}</td>
                                            <td>{{$item->title}}</td>
                                            <td>{{$item->status==0?'OFF':'ON'}}</td>
                                            <td>
                                                <a href="{{route('admin.team.status',$item->id)}}">{{$item->status==0?'ON':'OFF'}}</a>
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
