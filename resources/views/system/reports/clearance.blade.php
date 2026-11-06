@extends('layouts.system.master')
@section('title',__('lang.reports').'|'.__('lang.Clearance'))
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
            <h3 class="text-themecolor">{{__('lang.reports').'|'.__('lang.Clearance')}} [{{$data->sum('cashAmount')}}
                EGP] </h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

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
                                    <th>@lang('lang.refund')</th>
                                </tr>
                                </thead>
                                <tbody>

                                @foreach($data as  $index=>$item)
                                    <tr class="odd">
                                        <td>{{$index+1}}</td>
                                        <td>
                                            @if($item->fromUser)
                                                <a target="_blank" href="{{route('users_admin.show', $item->fromUser->ref_id)}}">
                                                    {{$item->fromUser->ref_id}}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>
                                            @if($item->fromUser)
                                                <a target="_blank" href="{{route('users_admin.show', $item->fromUser->ref_id)}}">
                                                    {{$item->fromUser->fullname}}
                                                </a>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td>{{optional($item->fromUser)->mobile ?? '-'}}</td>
                                        <td>{{$item->cashAmount}}</td>
                                        <td>
                                            <form action="{{route('admin.clearance.refund')}}" method="post">
                                                @csrf
                                                <input type="hidden" name="trans_id" value="{{$item->id}}">
                                                <button onclick="return confirm('تأكيد تنفيذ أمر استرجاع المبلغ للعميل ')"
                                                        class="btn btn-danger">@lang('lang.refund')</button>
                                            </form>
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
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                "pageLength": 100,
                "bSort": false,
            });
        });
    </script>

@endsection
