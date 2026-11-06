<div class="modal none-border" id="lab_result" style="z-index: 2002">
    <div class="modal-dialog" style="max-width: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    @lang('lang.Result')<strong id="req_title"></strong>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="lab_result_body">
                <form method="post" action="{{route('labs.result.store')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <input type="hidden" name="lab_request_id" id="lab_request_id" value="">
                    <input type="hidden" name="category_id" id="lab_category_id" value="">
                    <input type="hidden" name="patient_id" id="lab_patient_id" value="">
                    <input type="hidden" name="visit_request_id" id="lab_visit_request_id" value="">
                    <input type="hidden" name="service_id" id="lab_service_id" value="">
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-xs-12 ">
                            @lang('lang.Panel')
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12 ">
                            <select class="form-control" id="result_panel" name="panel_id" style="width: 100%">
                                <option value="0">@lang('lang.Select')</option>
                                @foreach(\App\Panel::whereNotNull('test_id')->get() as $panel)
                                    <option value="{{$panel->id}}">{{$panel->name}}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-12 ">
                            @lang('lang.Test')
                        </div>
                        <div class="col-md-4 col-sm-4 col-xs-12 ">
                            <select class="form-control" id="result_test" name="test_id" style="width: 100%">
                                <option value="0">@lang('lang.Select')</option>
                                @foreach(\App\Test::where('style_id','!=',4)->get() as $panel)
                                    <option value="{{$panel->id}}">{{$panel->name}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>

                    <h3 class="bg-info text-center text-white">@lang('lang.Labs')</h3>
                    <br>

                        <div id="lab_result_test_area" >

                        </div>

                    <button class="btn btn-primary">@lang('lang.Process')</button>
                </form>

            </div>
        </div>
        <div class="modal-footer">

        </div>
    </div>
</div>
