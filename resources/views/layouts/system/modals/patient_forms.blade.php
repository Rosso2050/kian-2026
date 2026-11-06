<div class="modal none-border" id="patient_forms" style="z-index: 2003">
    <div class="modal-dialog" style="max-width: 80%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <strong id="patient_forms_title">@lang('lang.Visit_Forms')</strong>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="patient_forms_body">
                <input type="hidden" name="booking_id" id="booking_id" class="form-control">
                <input type="hidden" name="patient_id" id="patient_id" class="form-control">

                <ul class="nav nav-tabs" role="tablist">
                    <li class="nav-item"><a class="nav-link active" data-toggle="tab"
                                            href="#form_Medical_Examination_For_Work"
                                            >
                                <i class="fa fa-file-medical"></i> @lang('lang.Medical_Examination_For_Work')</a>
                    </li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab"
                                            href="#form_Medical_Examination_For_School">
                            <i class="fa fa-file-medical"></i> @lang('lang.Medical_Examination_For_School')
                        </a>
                    </li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#form_Notice_for_Visit" >
                            <i class="fa fa-file-medical"></i> @lang('lang.Notice_for_Visit')</a></li>
                    <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#form_Sick_Leave"
                                            ><span
                                    class="hidden-sm-up"><i
                                        class="fa fa-file-medical"></i></span> @lang('lang.Sick_Leave')</a></li>
                </ul>
                <div class="tab-content tabcontent-border" id="tabs_html">
                    <div class="tab-pane  p-20 active" id="form_Medical_Examination_For_Work" role="tabpanel">
                        <?php $prefix='_form_Medical_Examination_For_Work'; ?>
                        <form action="{{route('patients.visit.forms.store')}}" id="form{{$prefix}}" method="post">
                            {{csrf_field()}}

                            <input type="hidden" name="form" value="form_Medical_Examination_For_Work">
                            <input type="hidden" name="patient_id" id="patient_id{{$prefix}}">
                            <input type="hidden" name="visit_id" id="visit_id{{$prefix}}">
                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.date_time')</label>
                                </div>
                                <div class="col-md-4 col-sm-4 col-xs-12 ">
                                    <input class="form-control" type="text" name="timestamp" readonly id="timestamp{{$prefix}}">
                                </div>

                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <input checked name="fit" id="fit_0{{$prefix}}" type="radio" value="0">&nbsp; <label
                                            for="fit_0{{$prefix}}">{{__('lang.fit')}}</label>
                                </div>

                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <input name="fit" id="fit_1{{$prefix}}" type="radio" value="1">&nbsp; <label
                                            for="fit_1{{$prefix}}">{{__('lang.not_fit')}}</label>
                                </div>

                            </div>

                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.Notes')</label>
                                </div>
                                <div class="col-md-10 col-sm-10 col-xs-12 ">
                                    <input class="form-control" name="notes" id="notes{{$prefix}}">
                                </div>
                            </div>
                            <div class="row">
                                @can('Visit Forms Add & Edit')    <button id="submit{{$prefix}}" class="btn btn-danger">@lang('lang.save')</button> @endcan
                                    &nbsp; <a disabled="disabled" id="print{{$prefix}}" target="_blank" class="btn btn-success"><i class="fa fa-print"></i> @lang('lang.print')</a>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane  p-20 " id="form_Medical_Examination_For_School" role="tabpanel">
                        <?php $prefix='_form_Medical_Examination_For_School'; ?>
                        <form action="{{route('patients.visit.forms.store')}}" id="form{{$prefix}}" method="post">
                            {{csrf_field()}}

                            <input type="hidden" name="form" value="form_Medical_Examination_For_School">
                            <input type="hidden" name="patient_id" id="patient_id{{$prefix}}">
                            <input type="hidden" name="visit_id" id="visit_id{{$prefix}}">
                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.date_time')</label>
                                </div>
                                <div class="col-md-4 col-sm-4 col-xs-12 ">
                                    <input class="form-control" type="text" name="timestamp" readonly id="timestamp{{$prefix}}">
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.fit')</label>
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <input checked name="fit" id="fit_0{{$prefix}}" type="radio" value="0">&nbsp; <label
                                            for="fit_0{{$prefix}}">{{__('lang.fit')}}</label>
                                </div>

                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <input name="fit" id="fit_1{{$prefix}}" type="radio" value="1">&nbsp; <label
                                            for="fit_1{{$prefix}}">{{__('lang.not_fit')}}</label>
                                </div>

                            </div>
                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.Notes')</label>
                                </div>
                                <div class="col-md-10 col-sm-10 col-xs-12 ">
                                    <input class="form-control" name="notes" id="notes{{$prefix}}">
                                </div>
                            </div>
                            <div class="row">
                                @can('Visit Forms Add & Edit') <button id="submit{{$prefix}}" class="btn btn-danger">@lang('lang.save')</button> @endcan
                                    &nbsp; <a disabled="disabled" id="print{{$prefix}}" target="_blank" class="btn btn-success"><i class="fa fa-print"></i> @lang('lang.print')</a>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane  p-20 " id="form_Notice_for_Visit" role="tabpanel">
                        <?php $prefix='_form_Notice_for_Visit'; ?>
                        <form action="{{route('patients.visit.forms.store')}}" id="form{{$prefix}}" method="post">
                            {{csrf_field()}}

                            <input type="hidden" name="form" value="form_Notice_for_Visit">

                            <input type="hidden" name="patient_id" id="patient_id{{$prefix}}">
                            <input type="hidden" name="visit_id" id="visit_id{{$prefix}}">

                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.date_time')</label>
                                </div>
                                <div class="col-md-10 col-sm-10 col-xs-12 ">
                                    <input class="form-control" type="text" name="timestamp" readonly id="timestamp{{$prefix}}">
                                </div>

                            </div>

                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.Notes')</label>
                                </div>
                                <div class="col-md-10 col-sm-10 col-xs-12 ">
                                    <input class="form-control" name="notes" id="notes{{$prefix}}">
                                </div>
                            </div>
                            <div class="row">
                                @can('Visit Forms Add & Edit')<button id="submit{{$prefix}}" class="btn btn-danger">@lang('lang.save')</button>@endcan
                                    &nbsp; <a disabled="disabled" id="print{{$prefix}}" target="_blank" class="btn btn-success"><i class="fa fa-print"></i> @lang('lang.print')</a>
                            </div>
                        </form>
                    </div>
                    <div class="tab-pane  p-20 " id="form_Sick_Leave" role="tabpanel">
                        <?php $prefix='_form_Sick_Leave'; ?>
                        <form action="{{route('patients.visit.forms.store')}}" id="form{{$prefix}}" method="post">
                            {{csrf_field()}}

                            <input type="hidden" name="form" value="form_Sick_Leave">
                            <input type="hidden" name="patient_id" id="patient_id{{$prefix}}">
                            <input type="hidden" name="visit_id" id="visit_id{{$prefix}}">

                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="timestamp{{$prefix}}">@lang('lang.date_time')</label>
                                </div>
                                <div class="col-md-10 col-sm-10 col-xs-12 ">
                                    <input class="form-control" type="text" name="timestamp" readonly id="timestamp{{$prefix}}">
                                </div>
                            </div>
                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.vacation_days')</label>
                                </div>
                                <div class="col-md-4 col-sm-4 col-xs-12 ">
                                    <input class="form-control" type="number" name="vacation" id="vacation{{$prefix}}">
                                </div>
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.vacation_start')</label>
                                </div>
                                <div class="col-md-4 col-sm-4 col-xs-12 ">
                                    <input class="form-control" type="text" name="vacation_start" id="vacation_start{{$prefix}}" readonly>
                                </div>

                            </div>
                            <div class="row form-group">
                                <div class="col-md-2 col-sm-2 col-xs-12 ">
                                    <label for="cancel_reason">@lang('lang.Notes')</label>
                                </div>
                                <div class="col-md-10 col-sm-10 col-xs-12 ">
                                    <input class="form-control" name="notes" id="notes{{$prefix}}">
                                </div>
                            </div>
                            <div class="row">
                                @can('Visit Forms Add & Edit')  <button id="submit{{$prefix}}" class="btn btn-danger">@lang('lang.save')</button> @endcan
                                    &nbsp; <a disabled="disabled" id="print{{$prefix}}" target="_blank" class="btn btn-success"><i class="fa fa-print"></i> @lang('lang.print')</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
        </div>
    </div>
</div>
