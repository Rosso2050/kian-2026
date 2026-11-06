<div class="modal none-border" id="radio_result" style="z-index: 2002">
    <div class="modal-dialog" style="max-width: 70%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    @lang('lang.Result')<strong id="req_title"></strong>
                </h4>
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="radio_result_body">
                <form method="post" action="{{route('radio.result.store')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <input type="hidden" name="radio_request_id" id="radio_request_id" value="">
                    <input type="hidden" name="category_id" id="radio_category_id" value="">
                    <input type="hidden" name="patient_id" id="radio_patient_id" value="">
                    <input type="hidden" name="visit_request_id" id="radio_visit_request_id" value="">
                    <input type="hidden" name="service_id" id="radio_service_id" value="">
                    <div class="row">
                        <div class="col-md-2 col-sm-2 col-xs-12 ">
                            @lang('lang.Radio')
                        </div>
                        <div class="col-md-10 col-sm-10 col-xs-12 ">
                            <select class="form-control" id="radio_test" name="image_service_id" style="width: 100%">
                                <option value="0">@lang('lang.Select')</option>
                                @foreach(\App\Imaging_service::all() as $service)
                                    <option value="{{$service->id}}">{{$service->name.'['.$service->CCHI_BS.']'}}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                    <br>

                    <h3 class="bg-info text-center text-white">@lang('lang.Radio')</h3>
                    <br>

                    <div id="radio_result_test_area">

                    </div>

                    <button id="submit_btn" class="btn btn-primary">@lang('lang.Process')</button>
                </form>

            </div>
        </div>
        <div class="modal-footer">

        </div>
    </div>
</div>
