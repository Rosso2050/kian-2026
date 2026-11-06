@extends('layouts.system.master')
@section('title', $title.' | ' .$promo->title)


@section("styles")
<style>
    .dataTables_paginate, .dataTables_info, .dataTables_length, .dataTables_filter{
        display: block;
    }
</style>
@endsection
@section("content")
    <section class="content">
        @include('layouts.system.alert')
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">{{$title}} | {{$promo->title}} | [ {{$total}} @lang('lang.egp')]</h3>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table" id="example">
                        <thead>
                        <th>@lang('lang.Week ID')</th>
                        <th>@lang('lang.referral_ir')</th>
                        <th>@lang('lang.fullname')</th>
                        <th>@lang('lang.amount')</th>
                        <th>@lang('lang.datetime')</th>
                        </thead>
                        <tbody>
                        @foreach($transactions as $station=>$users)
                            @foreach($users as $index=>$trans)
                                <tr>
                                    <td>{{$station}}</td>
                                    <td>{{$trans->to->ref_id}}</td>
                                    <td>{{$trans->to->fullname}}</td>
                                    <td>{{$trans->cashAmount}}</td>
                                    <td>{{$trans->timestamp}}</td>
                                </tr>
                            @endforeach
                        @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </section>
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