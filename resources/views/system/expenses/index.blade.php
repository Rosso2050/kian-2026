@extends('layouts.system.master')
@section('title',__('lang.Expenses'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <link rel="stylesheet" type="text/css"
          href="{{asset('system/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css')}}">
    <style>
        .dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter {
            display: block;
        }
    </style>
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.Expenses')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{route('admin.expenses.create')}}" class="btn btn-success text-white"><i
                        class="fa fa-plus-square"></i> @lang('lang.new')
            </a>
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
                            <h3 class="box-title">@lang('lang.Expenses')
                                ({{number_format($data->sum('amount'))}} @lang('lang.egp')
                                ) </h3>
                        </div>


                        <form action="">
                            <div class="row">
                                <div class="col-2">
                                    <div class="form-group">
                                        <label for="column">@lang('lang.category')</label>
                                        <select name="category" class="form-control">
                                            <option value="">@lang('lang.choose')</option>
                                            @foreach(ExpenseCategories as $index=>$status)
                                                <option {{$category?($category==$index?'selected':''):''}} value="{{$index}}">{{__('lang.'.$status)}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <label for="query">@lang('lang.description')</label>
                                        <input type="text" name="description" id="description" class="form-control"
                                               value="{{$description}}" title="">
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <label for="query">@lang('lang.From')</label>
                                        <input type="date" name="date_from" id="date_from" class="form-control"
                                               value="{{$date_from}}" title="">
                                    </div>
                                </div>
                                <div class="col-2">
                                    <div class="form-group">
                                        <label for="query">@lang('lang.To')</label>
                                        <input type="date" name="date_to" id="date_to" class="form-control"
                                               value="{{$date_to}}" title="">
                                    </div>
                                </div>


                            </div>
                            <div class="row">
                                <div class="col-12">
                                    <button type="submit" class="btn btn-primary btn-block"><i class="fa fa-search"></i>
                                        @lang('lang.search')
                                    </button>
                                </div>
                            </div>
                        </form>


                        <div class="table-responsive">
                            <table class="table table-bordered " id="example">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>@lang('lang.category')</th>
                                    <th>@lang('lang.description')</th>
                                    <th>@lang('lang.amount')</th>
                                    <th>@lang('lang.datetime')</th>
                                    <th>@lang('lang.photo')</th>
                                    <th>@lang('lang.actions')</th>

                                </tr>
                                </thead>
                                <tbody>

                                @foreach($data as $i=>$item)

                                    <tr>
                                        <td>{{$i+1}}</td>
                                        <td>{{ExpenseCategories[$item->category]}}</td>
                                        <td>{{$item->description}}</td>
                                        <td>{{$item->amount}}</td>
                                        <td>{{\Carbon\Carbon::parse($item->created_at)->format('Y-m-d')}}</td>
                                        <td>
                                            @if(!is_null($item->file))
                                                <a target="_blank" href="{{url('expenses/'.$item->file)}}">@lang('lang.view')</a>
                                            @endif
                                        </td>
                                        <td>
                                            <a class="btn btn-primary" onclick="return confirm('Confirm تأكيد')" href="{{route('admin.expenses.edit',$item->id)}}"><i class="fa fa-edit"></i> </a>
                                            <a class="btn btn-danger text-white" onclick="return confirm('Confirm تأكيد')" href="{{route('admin.expenses.destroy',$item->id)}}"><i class="fa fa-minus-square"></i> </a>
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


@endsection

@section('scripts')
    <script src="{{asset('system/assets/node_modules/moment/moment.js')}}"></script>
    <script src="{{asset('system/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    @include('layouts.system.modals.partials.dt_script')
    <script>


        $(document).ready(function () {

            // $("#date_from").bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     time: false,
            //
            // });
            // $("#date_to").bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     time: false
            // });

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
