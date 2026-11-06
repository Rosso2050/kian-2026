@if($orderItems->count()> 0)
    <table class="table table-bordered  table-hover">
        <thead>
        <tr>
            <th width="20">#</th>
            <th width="20">ID</th>
            <th width="100">IR</th>
            <th width="300">Product</th>
            <th width="400">Variation</th>
            <th width="100">Order Id</th>
            <th width="100">Quantity</th>
            <th width="100">Price</th>
            <th width="100">CV</th>
            <th width="300">Created At</th>
        </tr>
        </thead>
        <tbody>
        @foreach($orderItems as $orderItem)
            <tr>
                <td>
                    {{$loop->index + 1}}
                </td>
                <td>
                    {{$orderItem->id}}
                </td>
                <td>

                    {{$orderItem->order->user->ref_id or '-'}}
                    @php
                        if(\App\Entities\Transaction::where('type',8)->where('fromId',$orderItem->order->user->id)->count()>0) {echo ' (Activated)'; }
                    @endphp
                </td>
                <td>
                    {{$orderItem->product->product_name or '-'}}
                </td>
                <td>

                    @if($orderItem->variation)
                        {{stringifyVariations($orderItem->variation->items)}}
                    @else
                        <span class="text-danger">deleted variation</span>
                    @endif
                </td>
                <td>
                    <a href="{{route('shop.orders.show', ['order_id'=>$orderItem->order->id, 'shop_id'=>$orderItem->shop_id])}}">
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
                    {{$orderItem->order->timestamp}}
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        @if(isset($totals))
            <tr>
                <td colspan="6"></td>
                <th>{{$totals->quantity}}</th>
                <th>{{$totals->em}}</th>
                <th>{{$totals->bv}}</th>
                <td></td>
            </tr>
        </tfoot>
        @endif
    </table>
@else
    <div class="callout callout-info">
        Nothing to show here.
    </div>
@endif
