<form method="post" action="{{route('site.withdraws.store')}}" enctype="multipart/form-data">
    @csrf
    <div class="row" style="row-gap: 14px;">
        <div class="col-md-4 col-sm-12">
            <label class="font-weight-bold" style="font-size: 13px; color: var(--kian-text-main);">
                @lang('lang.amount') (المبلغ المطلوب سحبه):
            </label>
            <div class="input-group">
                <input type="number" name="cashAmount" min="100" max="{{$balance_em}}" class="form-control" placeholder="الحد الأدنى 100" required style="border-radius: var(--kian-radius-sm); height: 42px; font-weight: 700;">
                <div class="input-group-append">
                    <span class="input-group-text font-weight-bold" style="font-size: 12px; background: var(--kian-surface-soft); border-color: var(--kian-border);">
                        {{ current_currency_code() }}
                    </span>
                </div>
            </div>
        </div>

        <div class="col-md-4 col-sm-12">
            <label class="font-weight-bold" style="font-size: 13px; color: var(--kian-text-main);">
                طريقة استلام المبلغ:
            </label>
            <select name="paymentway" id="paymentway" class="form-control" required style="border-radius: var(--kian-radius-sm); height: 42px;">
                <option value="bank">تحويل بنكي (Bank Account)</option>
                <option value="vodafone cash">فودافون كاش (Vodafone Cash)</option>
                <option value="instapay">إنستاباي (InstaPay)</option>
                <option value="etisalat cash">اتصالات كاش (Etisalat Cash)</option>
                <option value="orange cash">أورنج كاش (Orange Cash)</option>
                <option value="we cash">وي كاش (WE Cash)</option>
                <option value="stc pay">STC Pay (السعودية)</option>
            </select>
        </div>

        <div class="col-md-4 col-sm-12">
            <label class="font-weight-bold" style="font-size: 13px; color: var(--kian-text-main);">
                رقم المحفظة / الحساب البنكي / العنوان:
            </label>
            <input type="text" name="payment_number" class="form-control" placeholder="أدخل رقم الحساب أو المحفظة..." required style="border-radius: var(--kian-radius-sm); height: 42px; font-weight: 600;">
        </div>

        <div class="col-md-12 pt-2">
            <button type="submit" class="kian-btn-gold font-weight-bold" style="border-radius: var(--kian-radius-md); font-size: 14px; padding: 10px 28px; border: none; box-shadow: 0 4px 14px rgba(212, 168, 67, 0.3);">
                <i class="fa fa-paper-plane mr-1"></i> إرسال طلب السحب
            </button>
        </div>
    </div>
</form>
