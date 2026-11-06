<div class="card">
    <div class="table-responsive">
        <table class="table" id="example_{{$name}}">
            <thead>
            <tr>
                <th>#</th>
                <th>@lang('lang.node')</th>
                <th>@lang('lang.checks')</th>
                <th>@lang('lang.amount')</th>
                <th>@lang('lang.timestamp')</th>
            </tr>
            </thead>
            <tbody>
            @foreach($commissions->cash as  $index=>$item)
                <tr class="odd">
                    <td>{{$index+1}}</td>
                    <td>{{!is_null($item->node)?sprintf('%03d', $item->node->name):''}}</td>
                    <td>{{$item->check_count}}</td>
                    <td>{{$item->total_value}}</td>
                    <td>{{$item->timestamp}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <h2>@lang('lang.total') :{{$commissions->cash->sum('total_value')}} @lang('lang.egp')</h2>
</div>
