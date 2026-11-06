@extends('layouts.system.master')
@section('title',__('lang.reports').'|'.__('lang.ec'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
    <style>
        .dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter {
        display: block !important;
        }
    </style>
@endsection
@section('content')
    @include('layouts.system.alert')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">{{__('lang.reports').'|'.__('lang.ec')}} [{{$data->sum('ec')}} EGP] </h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <form method="post" action="{{route('admin.clearance.do')}}">
                @csrf
                <button onclick="return confirm('تأكيد تنفيذ أمر التصفير حيث انه لا يمكن التراجع عنه ')" class="btn btn-danger">@lang('lang.Make E.C. Clearance')</button>
            </form>
        </div>
    </div>


    <div class="card">
        <div class="card-body">

            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                    <div class="panel-body">
                        <div class="table-responsive">
                            <table class="table" id="example">
                                <thead>
                                <tr>
                                    <th>#</th>
                                    <th>@lang('lang.ir')</th>
                                    <th>@lang('lang.fullname')</th>
                                    <th>@lang('lang.mobile')</th>
                                    <th>@lang('lang.balance')</th>
                                </tr>
                                </thead>
                                <tbody>
                                <?php  $count=0; ?>
                                @foreach($data as  $index=>$item)
                                    <?php  $count++; ?>
                                    <tr class="odd">
                                        <td>{{$count}}</td>
                                        <td><a target="_blank" href="{{route('users_admin.show',$item->ref_id)}}">{{$item->ref_id}}</a></td>
                                        <td><a target="_blank" href="{{route('users_admin.show',$item->ref_id)}}">{{$item->fullname}}</a></td>
                                        <td>{{$item->mobile}}</td>
                                        <td>{{$item->ec}}</td>

                                    </tr>
                                @endforeach

                                </tbody>
                            </table>

                        </div>
                        <!-- /.table-responsive -->
                    </div>
                </div>
                <!-- /.col-lg-6 (nested) -->

                <!-- /.col-lg-12 -->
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
                "pageLength": 1000,
                "bSort": false,
            });
            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
