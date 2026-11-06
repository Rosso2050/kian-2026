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
                </tr>
                </thead>
                <tbody>
                @foreach($items as  $index=>$item)
                    <tr class="odd">
                        <td>{{$item->week_name ?? '-'}}</td>
                        <td>
                            @if((int)($item->toId ?? 0) === -3)
                                @lang('lang.holding_balance')
                            @else
                                {{!is_null($item->to)?$item->to->ref_id:($item->affecting ?? ($item->type==9?'Clearance':'-'))}}
                            @endif
                        </td>
                        <td>
                            @if((int)($item->toId ?? 0) === -3)
                                @lang('lang.holding_balance')
                            @else
                                {{!is_null($item->to)?$item->to->fullname:($item->affecting ?? ($item->type==9?'Clearance':'-'))}}
                            @endif
                        </td>
                        <td>{{$item->cashAmount}}</td>
                        <td>{{$item->timestamp}}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
        <h2>@lang('lang.total') :{{$items->sum('cashAmount')}} @lang('lang.egp')</h2>
    </div>
