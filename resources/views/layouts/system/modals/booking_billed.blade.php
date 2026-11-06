<div class="modal none-border" id="booking_billed" style="z-index: 2006">
    <div class="modal-dialog" style="max-width: 50%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <strong id="booking_billed_title">@lang('lang.Billed') </strong>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="booking_billed_body">

                <form action="{{route('booking.billed.paid')}}" id="booking_billed_process_form" method="post">
                    {{csrf_field()}}
                    <input type="hidden" name="booking_id" id="booking_billed_id" value="">
                    <input type="hidden" name="service_id" id="booking_billed_service_id" value="">
                    <input type="hidden" name="entity_name" id="booking_billed_entity_name" class="form-control"
                           value="{{\App\BookingCategory::find($category)->title}}">
                    <input type="hidden" name="entity_id" id="booking_billed_entity_id" class="form-control"
                           value="{{!is_null($doctor)?$doctor->id:''}}">
                   <input type="hidden" name="class_id" id="booking_billed_class_id" class="form-control"
                           value="{{!is_null($doctor)?$doctor->class_id:''}}">

                   <input type="hidden" name="policy_id" id="booking_billed_policy_id" class="form-control"
                           value="">

                    <input type="hidden" name="clinic_id" id="booking_billed_clinic_id"
                           value="{{!is_null($doctor)?$doctor->Clinics->first()->id:''}}" class="form-control">
                    <input type="hidden" name="booking_category_id" id="booking_billed_booking_category_id"
                           value="{{$category}}" class="form-control">
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-xs-12 "><label
                                    for="cancel_reason">@lang('lang.Mode')</label></div>
                        <div class="col-md-3 col-sm-3 col-xs-12 " id="booking_billed_mode_cash">
                            <input onchange="booking_bill_action(data)" type="radio" checked name="booking_billed_payment_mode" id="booking_billed_mode_1" value="1"> <label
                                    for="booking_billed_mode_1"><h4>@lang('lang.Cash')</h4></label>
                        </div>
                        <div class="col-md-3 col-sm-3 col-xs-12 " id="booking_billed_mode_insurance">
                            <input onchange="booking_bill_action(data)" type="radio"  name="booking_billed_payment_mode" id="booking_billed_mode_0" value="0"> <label
                                    for="booking_billed_mode_0"><h4>@lang('lang.Insurance')</h4></label>
                        </div>

                    </div>
                    {{--<div class="row">--}}
                        {{--<div class="col-md-2 col-sm-2 col-xs-12 ">--}}
                            {{--<label for="cancel_reason">@lang('lang.Type')</label>--}}
                        {{--</div>--}}
                        {{--<div class="col-md-3 col-sm-3 col-xs-12 " id="booking_billed_mode_cash">--}}
                            {{--<input onchange="booking_bill_action(data)" type="checkbox" name="booking_billed_followup"  id="booking_billed_followup" >--}}
                            {{--<label style="vertical-align: middle;" for="booking_billed_followup"> @lang('lang.follow_up')</label>--}}
                        {{--</div>--}}

                    {{--</div>--}}

                    <div class="row form-group">
                        <div class="col-md-10 col-sm-10 col-xs-12 "></div>
                        <div class="col-md-2 col-sm-2 col-xs-12 ">
                            <a class="btn btn-primary text-white btn-block" onclick="booking_billed_process()" id="booking_billed_process_btn"> <i class="fa fa-arrow-right"></i> @lang('lang.Process')</a>
                        </div>
                    </div>
                </form>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>