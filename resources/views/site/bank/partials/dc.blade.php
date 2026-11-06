<div class="card">
    <div class="table-responsive">
        <table class="table" id="example_{{$name}}">
            <thead>
            <tr>
                <th>#</th>
                <th>@lang('lang.referral_ir')</th>
                <th>@lang('lang.referral_name')</th>
                <th>@lang('lang.amount')</th>
                <th>@lang('lang.timestamp')</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as  $index=>$item)
                <tr class="odd">
                    <td>{{$index+1}}</td>
                    <td>{{!is_null($item->fromUser)?$item->fromUser->ref_id:''}}</td>
                    <td>{{!is_null($item->fromUser)?$item->fromUser->fullname:''}}</td>
                    <td>{{$item->cashAmount}}</td>
                    <td>{{$item->timestamp}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <h2>@lang('lang.total') :{{$items->sum('cashAmount')}} @lang('lang.egp')</h2>
</div>
