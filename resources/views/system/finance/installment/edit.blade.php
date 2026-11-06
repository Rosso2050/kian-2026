@extends('layouts.system.master')
@section('title', __('lang.installments').'|'.__('lang.edit'))



@section('content')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{__('lang.installments').' | '.__('lang.edit')}}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">

            </div>
        </div>
    </div>
    <div class="card">
        <div class="card-body">
            <div class="row">
                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                    <div class="box box-solid">
                        <div class="box-header">
                            <h4 class="text-center alert-block alert-danger">برجاء كتابة وصف كافى ( فى خانة الوصف ) اثناء كل
                                تعديل او اضافة </h4>
                            <h3 class="box-title">{{__('lang.installments'.' | '.__('lang.edit'))}}</h3>
                        </div>
                        <form method="post">
@csrf
                            <div class="box-body">

                                <div class="form-group">
                                    <label for="doxId">@lang('lang.ir')</label>
                                    <input name="dox_id" id="doxId"
                                           type="text"
                                           class="form-control"
                                           readonly
                                           value="{{$installment->getUser()->ref_id}}">
                                </div>

                                <div class="form-group">
                                    <label for="percentage">@lang('lang.Percentage')</label>
                                    <input name="percentage" id="percentage"
                                           type="number"
                                           class="form-control"
                                           value="{{$installment->percentage}}">
                                </div>

                                <div class="form-group">
                                    <label for="total">@lang('lang.total')</label>
                                    <input name="total" id="total"
                                           type="number"
                                           class="form-control"
                                           value="{{$installment->total}}">
                                </div>

                                <div class="form-group">
                                    <label for="total">@lang('lang.description')</label>
                                    <textarea rows="5" name="description" id="description"
                                              class="form-control"
                                    >{{$installment->description}}</textarea>
                                </div>

                            </div>
                            <div class="box-footer">
                                <button class="btn btn-primary" type="submit">Submit</button>
                            </div>
                        </form>


                    </div>

                </div>
            </div>
        </div>
    </div>



@endsection