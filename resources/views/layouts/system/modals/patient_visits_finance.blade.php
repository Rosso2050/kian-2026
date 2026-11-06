<div class="modal none-border" id="patient_visits_finance" style="z-index: 2008">
    <div class="modal-dialog" style="max-width: 90%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <strong id="patient_visits_finance_title">Invoicing</strong>
                </h4>
                <input type="hidden" id="visit_id">
                <input hidden id="lang" value="{{app()->getLocale()}}">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="patient_visits_body">
                <ul class="nav nav-tabs" role="tablist">
                    @foreach(VISIT_REQUEST_TABS as $index=>$item)

                        <li class="nav-item"><a class="nav-link {{$index==0?'active':''}}" data-toggle="tab"
                                                href="#{{$item}}" id="tab_{{$item}}"
                                                role="tab"
                                                aria-selected="true"><span class="hidden-sm-up"><i
                                            class="ti-reload"></i></span>
                                <span class="hidden-xs-down">{{__('lang.'.$item)}}</span></a></li>

                    @endforeach
                </ul>
                <div class="tab-content tabcontent-border">

                    @foreach(VISIT_REQUEST_TABS as $index=>$item)

                        <div class="tab-pane  {{$index==0?'active':''}}" id="{{$item}}" role="tabpanel">
                            <div class="card">
                                <div class="card-header">
                                    <h4>@lang('lang.'.$item)</h4>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        &nbsp;
                                    </div>
                                    <!-- /.row -->
                                    <div class="row">
                                        <div class="col-lg-12">
                                            <div class="panel panel-default">
                                                <div class="panel-body">
                                                    <div class="row">
                                                        <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                                            <div class="panel-body " id="{{$index==0?'visit_finance_requests':'visit_finance_invoices'}}">
<h3>No Data</h3>
                                                            </div>
                                                        </div>
                                                    </div>

                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>


                    @endforeach
                </div>
            </div>
        </div>
    </div>
</div>
