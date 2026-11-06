<a data-toggle="modal" data-target="#custody_log"
   id="custody_log_btn"
   style="visibility: hidden"></a>
<div class="modal none-border" id="custody_log" style="z-index: 2002">
    <div class="modal-dialog" style="max-width: 100%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    <strong id="patient_visits_title"></strong>
                </h4>
                <input hidden id="lang" value="{{app()->getLocale()}}">
                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="patient_visits_body">
                <div class="table-responsive">
                    <table class="table">
                        <thead>
                        <th>#</th>
                        <th>@lang('lang.date_time')</th>
                        <th>@lang('lang.Stock')</th>
                        <th>@lang('lang.entered_by')</th>
                        </thead>
                        <tbody id="custoy_logs_tbody">

                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        <div class="modal-footer">

        </div>
    </div>
</div>
