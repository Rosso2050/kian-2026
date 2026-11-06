<form method="post" action="{{route('site.withdraws.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-4">
            <label>@lang('lang.amount')</label>
            <input  type="number" name="cashAmount" min="100" max="{{$balance_em}}" class="form-control" required>
        </div>
        <div class="col-md-4">
            <label>طريقة الدفع</label>
            <select name="paymentway" id="paymentway" class="form-control" required>
                <option value="bank">بنك</option>
                <option value="vodafone cash">فودافون كاش</option>
                <option value="etisalat cash">اتصالات كاش</option>
                <option value="orange cash">اورنج كاش</option>
                <option value="we cash">WE كاش</option>
            </select>
        </div>
        <div class="col-md-4">
            <label>رقم الدفع لاستلام المبلغ</label>
            <input type="text" name="payment_number" class="form-control" required>
        </div>
        <div class="col-md-12" style="margin-top: 10px;">
            <button type="submit" class="btn btn-primary">@lang('lang.submit')</button>
        </div>
    </div>
</form>
