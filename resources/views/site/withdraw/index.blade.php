@extends('layouts.site.master')
@section('styles')
    <link href="{{ asset('site/node_modules/select2/dist/css/select2.min.css')}}" rel="stylesheet"/>

@endsection
@section('content')
    <div class="container">
        <h3>سحب العمولات</h3>
        @include('layouts.system.alert')

        <div class="panel panel-default">
            <div class="panel-heading">طلب سحب جديد</div>
            <div class="panel-body">
                @if($balance_em>100)
                    @include('site.withdraw.create')
                @else
                    <h4 class="text-danger">الرصيد لا يسمح Balance Not Enough</h4>
                @endif
            </div>
        </div>

        <div class="panel panel-default">
            <div class="panel-heading">أحدث طلبات السحب</div>
            <div class="panel-body">
                <table class="table table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('lang.amount')</th>
                        <th>@lang('lang.paymentway')</th>
                        <th>@lang('lang.payment_no')</th>
                        <th>@lang('lang.status')</th>
                        <th>صورة التحويل</th>
                        <th>@lang('lang.datetime')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @forelse($data as $row)
                        <tr>
                            <td>{{$row->id}}</td>
                            <td>{{$row->cashAmount}}</td>
                            <td>{{$row->paymentway}}</td>
                            <td>{{$row->payment_number}}</td>
                            <td>
                                @if($row->status==0)
                                    قيد المراجعة
                                @elseif($row->status==1)
                                    تم الموافقة
                                @else
                                    مرفوض
                                @endif
                            </td>
                            <td>
                                @if($row->attach)
                                    <a href="{{asset('withdraws/'.$row->attach)}}" target="_blank">عرض</a>
                                @else
                                    -
                                @endif
                            </td>
                            <td>{{$row->created_at}}</td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6">لا يوجد طلبات سحب بعد</td>
                        </tr>
                    @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
@section('scripts')
    <script src="{{asset('site/node_modules/select2/dist/js/select2.full.min.js')}}"></script>
    <script>
        $('#paymentway').select2();
    </script>
@endsection
