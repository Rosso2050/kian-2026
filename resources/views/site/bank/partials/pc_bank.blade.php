<div class="card">
    <div class="table-responsive">
        <h2 class="text-center">@lang('lang.pc_bank')</h2>
        <table class="table" id="pc_bank_DT">
            <thead >
            <tr>
                <th>#</th>
                <th>@lang('lang.category')</th>
                <th>@lang('lang.balance')</th>
            </tr>
            </thead>
            <tbody >
            @foreach($balance_pc as  $index=>$pc_item)
                <tr class="odd">
                    <td>{{$index+1}}</td>
                    <td>{{$pc_item['category_name']}}</td>
                    <td>{{$pc_item['amount']}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="card">

    <div class="table-responsive">
        <h2 class="text-center">@lang('lang.pc_in')</h2>
        <table class="table" id="pc_in_DT">
            <thead class="text-success">
            <tr>
                <th>#</th>
                <th>@lang('lang.category')</th>
                <th>@lang('lang.amount')</th>
                <th>@lang('lang.datetime')</th>
            </tr>
            </thead>
            <tbody class="text-success">
            @foreach($balance_pc_transactions['in'] as  $pc_trans_index=>$pc_trans)
                <tr  class="odd">
                    <td>{{$pc_trans_index+1}}</td>
                    <td>{{getDataOfLang($pc_trans->Category->name)}}</td>
                    <td>{{$pc_trans->cashAmount}} @lang('lang.egp')</td>
                    <td>{{$pc_trans->timestamp}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
<div class="card">
    <div class="table-responsive">
        <h2 class="text-center">@lang('lang.pc_out')</h2>
        <table class="table" id="pc_out_DT">
            <thead  class="text-danger">
            <tr>
                <th>#</th>
                <th>@lang('lang.category')</th>
                <th>@lang('lang.amount')</th>
                <th>@lang('lang.datetime')</th>
            </tr>
            </thead>
            <tbody  class="text-danger">
            @foreach($balance_pc_transactions['out'] as  $pc_trans_index=>$pc_trans)
                <tr class="odd">
                    <td>{{$pc_trans_index+1}}</td>
                    <td>{{getDataOfLang($pc_trans->Category->name)}}</td>
                    <td>{{$pc_trans->cashAmount}} @lang('lang.egp')</td>
                    <td>{{$pc_trans->timestamp}}</td>

                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>