<a data-toggle="modal" data-target="#booking_actions"
   id="booking_actions_btn"
   style="visibility: hidden"></a>
<div class="modal none-border" id="booking_actions" style="z-index: 1010">
    <div class="modal-dialog" style="max-width: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <strong id="booking_actions_title"></strong>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="booking_actions_body">
                <input type="hidden" name="booking_id" id="booking_id" class="form-control">
                <div class="row">

                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12">
                        <ul class="nav nav-tabs" role="tablist">
                            <li class="nav-item"><a class="nav-link active" data-toggle="tab"
                                                    href="#booking_patient_card"
                                                    id="booking_patient_card_tab" role="tab"
                                                    aria-selected="true"><span class="hidden-sm-up"><i
                                                class="fa fa-bars"></i></span> <span
                                            class="hidden-xs-down">{{__('lang.Patient_Card')}}</span></a>
                            </li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#booking_notes"
                                                    id="booking_notes_tab"
                                                    role="tab"
                                                    aria-selected="false"><span class="hidden-sm-up"><i
                                                class="fa fa-sticky-note"></i></span>
                                    <span class="hidden-xs-down">{{__('lang.Notes')}}</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#booking_reschedule"
                                                    id="booking_reschedule_tab" role="tab"
                                                    aria-selected="false"><span class="hidden-sm-up"><i
                                                class="fa fa-recycle"></i></span>
                                    <span class="hidden-xs-down">{{__('lang.Reschedule')}}</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#booking_cancel"
                                                    id="booking_cancel_tab" role="tab"
                                                    aria-selected="true"><span class="hidden-sm-up"><i
                                                class="fa fa-minus-square"></i></span> <span
                                            class="hidden-xs-down">{{__('lang.cancel')}}</span></a></li>
                            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#booking_log"
                                                    id="booking_log_tab"
                                                    role="tab"
                                                    aria-selected="false"><span class="hidden-sm-up"><i
                                                class="fa fa-calendar-check"></i></span>
                                    <span class="hidden-xs-down">{{__('lang.Log')}}</span></a></li>


                        </ul>
                        <div class="tab-content tabcontent-border">
                            <div class="tab-pane  p-20 active" id="booking_patient_card" role="tabpanel">
                                <div class="row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.Source')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_tagging"></div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.Gender')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_gender"></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.date')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_date"></div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.Slot')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_slot"></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.Clinic')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_clinic"></div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.Doctor')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_doctor"></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.ProofType')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_proofType"></div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.ProofNo.')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_proofNo"></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.date_time')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_datetime"></div>

                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.booked_by')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_bookedBy"></div>
                                </div>
                                <div class="row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><b
                                                class="text-danger">@lang('lang.phone')</b></div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12"
                                         id="booking_patient_card_phone">

                                    </div>

                                </div>
                            </div>
                            <div class="tab-pane  p-20 " id="booking_cancel" role="tabpanel">
                                <form action="{{route('booking.cancel')}}" method="post">
                                    {{csrf_field()}}
                                    <input type="hidden" name="booking_id" id="booking_id" class="form-control">

                                    <div class="row">
                                        <div class="col-md-2 col-sm-2 col-xs-12 "><label
                                                    for="cancel_reason">@lang('lang.Cancel_Reason')</label></div>
                                        <div class="col-md-10 col-sm-10 col-xs-12 ">
                                    <textarea class="form-control" name="cancel_reason"
                                              id="cancel_reason"
                                              rows="3"></textarea></div>
                                    </div>
                                    <div class="row">
                                        <button id="cancel_btn" class="btn btn-danger">@lang('Submit')</button>
                                    </div>
                                </form>

                            </div>
                            <div class="tab-pane p-20" id="booking_reschedule" role="tabpanel">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <form role="form" method="post" action="{{route('booking.update')}}"
                                              enctype="multipart/form-data" id="myform">
                                            {{csrf_field()}}
                                            @include('layouts.system.alert')
                                            <div class="panel panel-default">
                                                <div class="panel-body">
                                                    <div class="row">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">

                                                            <input name="booking_id" id="booking_id" value=""
                                                                   type="hidden">

                                                            <div class="form-group row">

                                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                                    <label>
                                                                        {{__('lang.Day')}}
                                                                        <small><i class="fa fa-asterisk"
                                                                                  style="color: red; font-size: 6px"></i>
                                                                        </small>
                                                                    </label>

                                                                </div>
                                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                                    <input readonly id="days" name="days"
                                                                           class="form-control">
                                                                </div>

                                                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                                    <label> {{__('lang.Slots')}} <i
                                                                                class="fa fa-asterisk"
                                                                                style="color: red; font-size: 8px"></i></label>
                                                                </div>
                                                                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                                    <select style="width: 100%" name="slot" id="slot"
                                                                            class="form-control">
                                                                        <option value="">- @lang('lang.Choose')-
                                                                        </option>
                                                                    </select>
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>

                                            </div>
                                            <button type="submit" class="btn btn-primary">
                                                {{__('lang.save')}}
                                            </button>
                                            <button onclick="$('#myform')[0].reset()" type="reset"
                                                    class="btn btn-warning">
                                                {{__('lang.cancel')}}
                                            </button>
                                        </form>
                                        <!-- /.panel -->
                                    </div>
                                    <!-- /.col-lg-12 -->
                                </div>

                            </div>
                            <div class="tab-pane  p-20" id="booking_confirm" role="tabpanel">
                                <form action="{{route('booking.status.change')}}" method="get">
                                    {{csrf_field()}}
                                    <input type="hidden" name="booking_id" id="booking_id">
                                    <input type="hidden" name="status" id="status" value="1">

                                    <h1>@lang('lang.Are_You_Sure_about_Confirm_Booking?')</h1>
                                    <div class="row">
                                        <button class="btn btn-danger">@lang('Submit')</button>
                                    </div>
                                </form>

                            </div>
                            <div class="tab-pane  p-20" id="booking_log" role="tabpanel">
                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                        <th>#</th>
                                        <th>Action</th>
                                        <th>Note</th>
                                        <th>DateTime</th>
                                        </thead>
                                        <tbody id="booking_log_tbody">

                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            <div class="tab-pane  p-20" id="booking_notes" role="tabpanel">
                                <form action="{{route('booking.notes.store')}}" method="post">
                                    {{csrf_field()}}
                                    <input type="hidden" name="booking_id" id="booking_id">
                                    <div class="row">
                                        <div class="col-md-2 col-sm-2 col-xs-12 "><label
                                                    for="cancel_reason">@lang('lang.Note')</label></div>
                                        <div class="col-md-10 col-sm-10 col-xs-12 ">
                                    <textarea class="form-control" name="note"
                                              id="note"
                                              rows="1"></textarea></div>
                                    </div>
                                    <div class="row">
                                        <button class="btn btn-primary">@lang('Submit') @lang('Note') </button>
                                    </div>
                                </form>

                                <div class="table-responsive">
                                    <table class="table">
                                        <thead>
                                        <th>#</th>
                                        <th>Note</th>
                                        <th>DateTime</th>
                                        </thead>
                                        <tbody id="booking_notes_tbody">

                                        </tbody>
                                    </table>
                                </div>
                            </div>

                        </div>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">

                        <a href="javascript:void(0)" disabled="" onclick="" id="booking_actions_confirm_btn"
                           class="btn btn-dark btn-block">@lang('lang.Confirm')</a>
                        @if(!$is_doctor)
                        <a href="javascript:void(0)" disabled="" onclick="" id="booking_actions_bill_btn"
                           class="btn btn-primary btn-block">@lang('lang.Billed')</a>
                            @endif
                    </div>
                </div>


            </div>
            <div class="modal-footer">

                <a onclick="" id="start_visit_temp"  class="btn btn-dark text-white">
                    Start Visit
                </a>
                <a  id="start_vitals_temp"   class="btn btn-facebook text-white">
                    Start Vitals
                </a>
            </div>
        </div>
    </div>
</div>