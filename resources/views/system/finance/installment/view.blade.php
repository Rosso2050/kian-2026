@extends('layouts.system.master')
@section('title', __('lang.installments').'|'.__('lang.view'))

@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{__('lang.installments').' | '.__('lang.view')}}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">

            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">

                <div class="col-md-4">
                    <div class="box box-solid">
                        <div class="box-header">
                            <h3 class="box-title">{{ __('lang.installments').'|'.__('lang.view')}}</h3>
                        </div>
                        <div class="box-body">
                            <table class="table table-hover">
                                <tbody>

                                <tr>
                                    <td>@lang('lang.ir')</td>
                                    <td>{{$installment->getUser()->ref_id}}</td>
                                </tr>

                                <tr>
                                    <td>@lang('lang.name')</td>
                                    <td>{{$installment->getUser()->fullname}}</td>
                                </tr>

                                <tr>
                                    <td>@lang('lang.total')</td>
                                    <td>{{$installment->getTotal()}}</td>
                                </tr>

                                <tr>
                                    <td>@lang('lang.Percentage')</td>
                                    <td>{{$installment->getPercentage()}}%</td>
                                </tr>

                                <tr>
                                    <td>@lang('lang.Paid')</td>
                                    <td>{{$installment->getPaid()}}</td>
                                </tr>


                                <tr>
                                    <td>@lang('lang.Remaining')</td>
                                    <td>{{$installment->getRemaining()}}</td>
                                </tr>

                                <tr>
                                    <td>@lang('lang.status')</td>
                                    <td>{{$installment->statuses[$installment->getStatus()]}}</td>
                                </tr>

                                <tr>
                                    <td>@lang('lang.active')</td>
                                    <td>{{$installment->isActive()?'YES':'NO'}}</td>
                                </tr>


                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-md-8">
                    <table class="table table-hover">
                        <tbody>
                        <tr>
                            <td>@lang('lang.description')</td>
                            <td>{!! nl2br($installment->description) !!}</td>
                        </tr>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title">@lang('lang.Payments') ({{$payments->count()}})</h3>
                </div>
                <div class="box-body">
                    @include("system.finance.installment.tables.payments")
                </div>
            </div>
        </div>
    </div>
    </section>
@endsection