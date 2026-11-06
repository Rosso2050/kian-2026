    <div class="card">
        <div class="table-responsive">
            <table class="table" id="example_{{$name}}">
                <thead>
                <tr>
                    <th>@lang('lang.Week ID')</th>
                    <th>@lang('lang.ir')</th>
                    <th>@lang('lang.name')</th>
                    <th>@lang('lang.amount')</th>
                    <th>@lang('lang.timestamp')</th>
                    <th>@lang('lang.note')</th>
                </tr>
                </thead>
                <tbody>
                @foreach($items as  $index=>$item)
                    <tr class="odd">
                        <td>{{$item->week_name ?? '-'}}</td>
                        <td>{{!is_null($item->fromUser)?$item->fromUser->ref_id:'-'}}</td>
                        <td>{{!is_null($item->fromUser)?$item->fromUser->fullname:'-'}}</td>
                        <td>{{$item->cashAmount}}</td>
                        <td>{{$item->timestamp}}</td>
                        <td>{{$item->type==25?__('lang.deposits'):''}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>

        </div>
        <h2>@lang('lang.total') :{{$items->sum('cashAmount')}} @lang('lang.egp')</h2>
    </div>
