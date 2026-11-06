<a data-toggle="modal" data-target="#patient_visits"
   id="patient_visits_btn"
   style="visibility: hidden"></a>
<div class="modal none-border" id="patient_visits" style="z-index: 2002">
    <div class="modal-dialog" style="max-width: 90%;">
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
                        <th>@lang('lang.Doctor')</th>
                        <th>@lang('lang.Nurse')</th>
                        <th>@lang('lang.visit_code')</th>
                        <th>@lang('lang.Action')</th>
                        </thead>
                        <tbody id="patient_visits_tbody">
                        <tr>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                            <td></td>
                        </tr>
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
        <div class="modal-footer">

        </div>
    </div>
</div>
