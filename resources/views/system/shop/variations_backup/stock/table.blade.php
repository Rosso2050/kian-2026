@if($stock_history->count()>0)
    <table class="table table-hover">
        <thead>
        <tr>
            <th>ID</th>
            <th>Value</th>
            <th>Created At</th>
        </tr>
        </thead>
        <tbody>
        @foreach($stock_history as $stock)
            <tr>
                <td>{{$stock->id}}</td>
                <td>{{$stock->stock_in}}</td>
                <td>{{$stock->created_at or '-'}}</td>
                <td>
                    {{($stock->area_id==0)?'Main Area':$stock->area->name}}
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <th></th>
            <th>{{$stock_history->sum('stock_in')}}</th>
            <th></th>
        </tr>
        </tfoot>
    </table>
@else
    <div class="callout callout-info">
        Nothing to show here.
    </div>
@endif


@if(count($variation->orderItems)>0)
    <table class="table table-hover">
        <thead>
        <tr>
            <th>Order ID</th>
            <th>Quantity</th>
            <th>Created At</th>
        </tr>
        </thead>
        <tbody>
        @php $total_orders=0; @endphp
        @foreach($variation->orderItems as $v_order)
            @php $total_orders+= $v_order->quantity @endphp
            <tr>
                <td><a href="{{route('shop.orders.show', ['shop_id'=>$v_order->shop->id, 'order_id'=>$v_order->order->id])}}">
                        {{$v_order->order->id}}
                    </a></td>
                <td>{{$v_order->quantity}}</td>
                <td>{{$v_order->order->timestamp}}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <th></th>
            <th>{{$total_orders}}</th>
            <th></th>
        </tr>
        </tfoot>
    </table>
@endif