<a data-toggle="modal" data-target="#booking_create"
   id="booking_create_btn"
   style="visibility: hidden"></a>
<div class="modal none-border" id="booking_create" style="z-index: 2005">
    <div class="modal-dialog" style="max-width: 100%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <strong id="booking_create_title">@lang('lang.assign') @lang('lang.Patient') </strong>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="booking_create_body">
                <b class="btn-block bg-info text-center text-white">@lang('lang.search_by_name_,file_code,email,phone_or_proof_no')</b>
                <form action="{{route('booking.store')}}" method="post">
                    {{csrf_field()}}
                    <input type="hidden" name="day" id="booking_create_day" class="form-control">
                    <input type="hidden" name="slot" id="booking_create_slot" class="form-control">
                    <input type="hidden" name="entity_name" id="booking_create_entity_name" class="form-control"
                           value="{{\App\BookingCategory::find($category)->title}}">
                    <input type="hidden" name="entity_id" id="booking_create_entity_id" class="form-control"
                           value="{{!is_null($doctor)?$doctor->id:''}}">
                    <input type="hidden" name="type" id="booking_create_type" class="form-control" value="{{$type}}">
                    <input type="hidden" name="clinic_id" id="booking_create_clinic_id"
                           value="{{!is_null($doctor)?$doctor->Clinics->first()->id:''}}" class="form-control">
                    <input type="hidden" name="booking_category_id" id="booking_create_booking_category_id"
                           value="{{$category}}" class="form-control">
                    <div class="row form-group">
                        <div class="col-md-2 col-sm-2 col-xs-12 "><label
                                    for="cancel_reason">@lang('lang.Patient')</label></div>
                        <div class="col-md-10 col-sm-10 col-xs-12 ">
                            <select required style="width: 100%" class="form-control" name="user_id" id="booking_create_user_id">

                            </select>
                        </div>
                    </div>
                    <div class="row form-group">
                        <div class="col-md-2 col-sm-2 col-xs-12 "><label
                                    for="cancel_reason">@lang('lang.Source')</label></div>
                        <div class="col-md-4 col-sm-4 col-xs-12 ">

                            @foreach(BOOKING_TAGGING as $i=>$item)
                                @if($is_doctor && $item=='Referral')
                                    <input type="radio" style="vertical-align: sub;"
                                           checked name="tagging" id="tagging_{{$i}}" value="{{$item}}">
                                    &nbsp; <label for="tagging_{{$i}}">{{__('lang.'.$item)}}</label>
                                @elseif(!$is_doctor&&$item!='Referral')
                                    <input type="radio" style="vertical-align: sub;"
                                           {{$i==0?'checked':''}} name="tagging" id="tagging_{{$i}}" value="{{$item}}">
                                    &nbsp; <label for="tagging_{{$i}}">{{__('lang.'.$item)}}</label>
                                    @endif
                            @endforeach

                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-12 "></div>
                        <div class="col-md-4 col-sm-4 col-xs-12 ">
                            <input style="accent-color: green;" value="1" type="checkbox" name="confirmed"  id="confirmed" >
                            <label for="confirmed" style="vertical-align: middle;color: green;font-size: 16px;font-weight: 600;">@lang('lang.Confirmed')</label>
                        </div>
                    </div>
                    <div class="row">
                        <button id="cancel_btn" class="btn btn-danger">@lang('Submit')</button>
                    </div>
                </form>
            </div>
            <div class="modal-footer">

            </div>
        </div>
    </div>
</div>