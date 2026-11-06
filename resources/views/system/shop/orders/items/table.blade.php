@if($orderItems->count()> 0)
    <table class="table table-bordered  table-hover">
        <thead>
        <tr>
            <th width="20">ID</th>
            <th width="100">IR</th>
            <th width="400">Name</th>
            <th width="100">Phone</th>
            <th width="100">Order Id</th>
            <th width="100">Quantity</th>
            <th width="100">Price</th>
            <th width="100">CV</th>
            <th width="100">Status</th>
            <th width="300">Created At</th>
        </tr>
        </thead>
        <tbody>
        @foreach($orderItems as $orderItem)
            <tr>
                <td>
                    {{$orderItem->id}}
                </td>
                <td>
                    {{$orderItem->order->user->ref_id}}
                </td>
                <td>
                    {{$orderItem->order->user->fullname}}
                </td>
                <td>
                    {{$orderItem->order->user->mobile}}
                </td>

                <td>
                    <a href="{{route('shop.orders.show', [ 'order_id'=>$orderItem->order->id])}}">
                        {{$orderItem->order->id}}
                    </a>
                </td>
                <td>
                    {{$orderItem->quantity}}
                </td>
                <td>
                    {{$orderItem->price}}
                </td>
                <td>
                    {{$orderItem->bv}}
                </td>
                <td>
                    {{orderStatus($orderItem->order->status)}}
                </td>
                <td>
                    {{$orderItem->order->timestamp}}
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        @if(isset($model))
            <tr>
                <td colspan="5"></td>
                <th>{{$model->sum('quantity')}}</th>
                <th>{{$orderItem->price * $model->sum('quantity')}}</th>
                <th>{{$model->sum('bv')}}</th>
                <td colspan="2"></td>
            </tr>
        </tfoot>
        @endif
    </table>
@else
    <div class="callout callout-info">
        Nothing to show here.
    </div>
@endif
