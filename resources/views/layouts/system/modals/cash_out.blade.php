<a data-toggle="modal" data-target="#cash_out"
   id="cash_out_btn"
   style="visibility: hidden"></a>
<div class="modal none-border" id="cash_out" style="z-index: 2002">
    <div class="modal-dialog" style="max-width: 40%;">
        <div class="modal-content">
            <div class="modal-header">
                <h4 class="modal-title">
                    @lang('lang.CashOut')</strong>
                </h4>

                <button type="button" class="close" data-dismiss="modal" aria-hidden="true">&times;</button>
            </div>
            <div class="modal-body" id="patient_visits_body">
                <form method="post" action="{{route('patients.wallet.cash_out')}}" enctype="multipart/form-data">
                    {{csrf_field()}}
                    <input type="hidden" name="user_id" value="{{$patient->id}}">
                    <div class="row">
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                            @lang('lang.cashAmount')
                        </div>
                        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                            <input max="{{$data['balance']}}" min="1" name="cashAmount" class="form-control" type="number">
                        </div>
                        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <button class="btn btn-primary">@lang('lang.CashOut')</button>
                        </div>
                    </div>
                </form>

            </div>
        </div>
        <div class="modal-footer">

        </div>
    </div>
</div>
