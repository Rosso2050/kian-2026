<div class="card">
    <div class="table-responsive">
        <table class="table" id="example_{{trim($status)}}">
            <thead>
            <tr>
                <th>#</th>
                <th>@lang('lang.total')</th>
                <th>@lang('lang.cv')</th>
                <th>@lang('lang.datetime')</th>
                <th>@lang('lang.payment_method')</th>
                <th>@lang('lang.actions')</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as  $index=>$item)
                <tr class="odd">
                    <td>{{$item->public_id}}</td>
                    <td>{{$item->transactionTo->cashAmount}}</td>
                    <td>{{$item->total('bv')['bv']}}</td>
                    <td>{{date('Y-m-d h:i a',strtotime($item->timestamp))}}</td>
                    <td>{{__('lang.'.$item->paymentMethod)}}</td>
                    <td><a href="{{route('site.orders.show',$item->id)}}" class="btn-sm btn-primary"><i class="fa fa-eye"></i> </a> </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
