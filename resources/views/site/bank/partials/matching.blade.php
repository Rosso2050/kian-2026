<div class="card">
    <div class="table-responsive">
        <table class="table" id="example_{{$name}}">
            <thead>
            <tr>
                <th>#</th>
                <th>@lang('lang.description')</th>
                <th>@lang('lang.amount')</th>
                <th>@lang('lang.timestamp')</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as  $index=>$item)
                <tr class="odd">
                    <td>{{$index+1}}</td>
                    <?php $affecting_parts=explode('_',$item->affecting);

                    ?>
                    <td>@lang('lang.Level') [{{$affecting_parts[1]}}]</td>
                    <td>{{$item->cashAmount}}</td>
                    <td>{{$item->timestamp}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
    <h2>@lang('lang.total') :{{$items->sum('cashAmount')}} @lang('lang.egp')</h2>
</div>
