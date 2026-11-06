<h2>@lang('lang.deposits') | @lang('lang.Add_New')</h2>
<b class="text-danger">@lang('lang.be careful to fill correct data and clear photo of transaction to avoid stop this service on your account...')</b><br>
<b class="text-danger">@lang('lang.Note that transaction must be by same name of your account')</b>
<form action="{{route('site.deposits.store')}}" method="post"  enctype="multipart/form-data">
    @csrf
    <div class="row">
        <div class="col-md-12 col-sm-12 col-xs-12 lg-margin">
            <div class="row form-group">
                <div class="col-md-2 col-sm-2 col-xs-2">
                    <label for="select-country" class="control-label">@lang('lang.bank')</label>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12">
                    <select id="select-country" required name="bank_id" class="form-control">
                        <option value="">---</option>
                        @foreach(\App\Entities\Bank::all(['id','name']) as $bank)
                            <option  value="{{$bank->id}}">{{$bank->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 col-sm-2 col-xs-2">
                    <label for="select-country" class="control-label">@lang('lang.amount')</label>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12">
                    <input class="form-control" min="100" max="100000" name="cashAmount"  id="cashAmount" value="{{old('cashAmount')}}" type="number"
                           required>
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-2 col-sm-2 col-xs-2">
                    <label for="select-country" class="control-label">@lang('lang.trans_person_mobile')</label>
                </div>
                <div class="col-md-10 col-sm-10 col-xs-12">
                    <input class="form-control" name="trans_person" id="trans_person" value="{{old('trans_person')}}" type="text"
                           required>
                </div>

            </div>

            <div class="row form-group">
                <div class="col-md-2 col-sm-2 col-xs-2">
                    <label for="select-country" class="control-label">@lang('lang.photo')</label>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12">
                    <input class="form-control" name="attach" id="attach" value="{{$user->attach}}" type="file"
                            required>
                </div>
                <div class="col-md-2 col-sm-2 col-xs-2">
                    <label for="select-country" class="control-label">@lang('lang.trans_datetime')</label>
                </div>
                <div class="col-md-4 col-sm-4 col-xs-12">
                    <input class="form-control" name="trans_datetime" readonly="" id="trans_datetime" type="text">
                </div>
            </div>
            <div class="row form-group">
                <div class="col-md-4 col-sm-4 col-xs-12"></div>
                <div class="col-md-4 col-sm-4 col-xs-12"><button type="submit" class="btn btn-success btn-block">@lang('lang.submit')</button></div>
                <div class="col-md-4 col-sm-4 col-xs-12"></div>

            </div>


        </div>
    </div>
</form>