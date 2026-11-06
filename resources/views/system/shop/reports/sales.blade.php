@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')

        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Date Range: <span>@datetime($queryDates[0]) - @datetime($queryDates[1])</span>
                </h3>
            </div>
            <div class="box-body">
                <form action="">
                    <input type="hidden" name="start_date" id="start_date" value="{{$queryDates[0]->timestamp}}">
                    <input type="hidden" name="end_date" id="end_date" value="{{$queryDates[1]->timestamp}}">

                    <div class="form-group">
                        <label>Date range:</label>
                        <div class="input-group">
                            <button class="btn btn-default pull-left" id="daterange-btn">
                                <i class="fa fa-calendar"></i> Date range picker
                                <i class="fa fa-caret-down"></i>
                            </button>
                            <div id="reportrange"><span></span></div>
                        </div>
                    </div><!-- /.form group -->

                    <div class="form-group">
                        <label>
                            <input type="checkbox" value="1" id=""
                                   {{$without_admins?'checked':''}} name="without_admins">
                            &nbsp; Without admins
                        </label>
                    </div>


                    <button type="submit" class="btn btn-primary">
                        Change date
                    </button>
                </form>
            </div>
        </div>


        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Sales <span class="dimm">({{$orderItems->total()}})</span></h3>
            </div>
            <div class="box-body">
                @if($orderItems)
                    @include('backend.shop.orders.items.shop_table', [
                    'orderItems'=>$orderItems,
                    'totals' => $totals
                    ])
                @endif
            </div>
            @if($orderItems->count() > 0)
                <div class="box-footer">
                    {{$orderItems->links()}}
                </div>
            @endif
        </div>

    </section>
@endsection



@push('extra_css')
    <link href="{{asset('css/daterangepicker/daterangepicker-bs3.css')}}" rel="stylesheet" type="text/css"/>
@endpush
@push('extra_js')
    <script src="{{asset('js/plugins/daterangepicker/daterangepicker.js')}}" type="text/javascript"></script>
    <script>
        $('#daterange-btn').daterangepicker(
            {
                ranges: {
                    'Today': [moment(), moment()],
                    'Yesterday': [moment().subtract('days', 1), moment().subtract('days', 1)],
                    'Last 7 Days': [moment().subtract('days', 6), moment()],
                    'Last 30 Days': [moment().subtract('days', 29), moment()],
                    'This Month': [moment().startOf('month'), moment().endOf('month')],
                    'Last Month': [moment().subtract('month', 1).startOf('month'), moment().subtract('month', 1).endOf('month')]
                },
                startDate: moment().startOf('month'),
                endDate: moment()
            },
            function (start, end) {
                $('#start_date').val(start.unix());
                $('#end_date').val(end.unix());
            }
        );
    </script>
@endpush