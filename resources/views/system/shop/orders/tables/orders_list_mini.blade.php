@if($orders->count()> 0)
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
            <tr>
                <th>Total</th>
                <th width="20">Items</th>
                <th>Order Date</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @foreach($orders as $order)
                <tr>

                    <td>{{$order->state?$order->state->name:''}}</td>
                    <td><span class="badge bg-yellow">LE {{$order->items->sum(function ($item){
                    return $item->quantity * $item->price;
                    })}}</span></td>
                    <td><span class="badge bg-blue">{{$order->items->sum('quantity')}}</span></td>
                    <td>@datetime($order->timestamp)</td>
                    <td>{{orderStatus($order->status)}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
@else
    <div class="callout callout-info">
        Nothing to show here.
    </div>
@endif