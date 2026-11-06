@extends('layouts.system.master')
@section('title', __('lang.installments') .'|' .__('lang.Add_New'))



@section('content')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{__('lang.installments').' | '.__('lang.Add_New')}}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">

            </div>
        </div>
    </div>
    <form role="form" method="post" action="{{route('Finance.installment.create')}}"
          enctype="multipart/form-data" id="myform">
        {{csrf_field()}}
        <div class="card">
            <div class="card-body">
                <div class="row">
                    &nbsp;
                </div>
                <!-- /.row -->
                <div class="row">
                    <div class="col-lg-12">
                        <div class="panel panel-default">

                            @include('layouts.system.alert')
                            <div class="panel-body">


                                <div class="form-group">
                                    <label for="doxId">@lang('lang.ir')</label>
                                    <input name="dox_id" id="doxId"
                                           type="text"
                                           class="form-control"
                                           value="">
                                </div>

                                <div class="form-group">
                                    <label for="percentage">@lang('lang.Percentage')</label>
                                    <input name="percentage" id="percentage"
                                           type="number"
                                           class="form-control"
                                           value="50">
                                </div>

                                <div class="form-group">
                                    <label for="total">@lang('lang.total')</label>
                                    <input name="total" id="total"
                                           type="number"
                                           class="form-control"
                                           value="0">
                                </div>

                                <div class="form-group">
                                    <label for="total">@lang('lang.description')</label>
                                    <textarea rows="5" name="description" id="description"
                                              class="form-control"
                                    ></textarea>
                                </div>





                                <button type="submit" class="btn btn-primary">
                                    {{__('lang.save')}}
                                </button>
                                <button onclick="$('#myform')[0].reset()" type="reset" class="btn btn-warning">
                                    {{__('lang.cancel')}}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </form>
    <!-- /.row -->

@endsection