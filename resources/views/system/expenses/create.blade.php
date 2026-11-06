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
        </div>
    </div>

    <div class="card">

        <div class="card-header">
            <h3>@lang('lang.Add_New')</h3>
        </div>
        <div class="card-body">
            @include('layouts.system.alert')
            <form method="post" action="{{route('admin.expenses.store')}}" enctype="multipart/form-data">
                @csrf

                <div class="row form-group">
                    <div class="col-md-1 col-sm-1 col-xs-12">
                        <label>@lang('lang.category')</label>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <select required name="category" class="form-control">
                            <option value="">@lang('lang.choose')</option>
                            @foreach(ExpenseCategories as $index=>$status)
                                <option  value="{{$index}}">{{__('lang.'.$status)}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-1 col-sm-1 col-xs-12">
                        <label>@lang('lang.amount')</label>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <input required name="amount" type="number" min="1" class="form-control">
                    </div>
                    <div class="col-md-1 col-sm-1 col-xs-12">
                        <label>@lang('lang.date')</label>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <input readonly="" required name="created_at" id="created_at"  type="text" value="{{date('Y-m-d')}}" class="form-control">
                    </div>
                    <div class="col-md-1 col-sm-1 col-xs-12">
                        <label>@lang('lang.photo')</label>
                    </div>
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <input name="file" type="file" class="form-control">
                    </div>

                </div>

                <div class="row form-group">
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <label>@lang('lang.description')</label>
                    </div>
                    <div class="col-md-10 col-sm-10 col-xs-12">
                        <textarea name="description" class="form-control"></textarea>
                    </div>
                </div>
                <div class="row">
                    <div class="col-md-2 col-sm-2 col-xs-12">
                        <input class="btn btn-success btn-block" type="submit" value="@lang('lang.add')">
                    </div>
                </div>
            </form>
        </div>
    </div>


@endsection

@section('scripts')

    @include('layouts.system.modals.partials.dt_script')
    <script src="{{asset('system/assets/node_modules/moment/moment.js')}}"></script>
    <script src="{{asset('system/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js')}}"></script>
    <script>
        $(document).ready(function () {
            $("#created_at").bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false,

            });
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
