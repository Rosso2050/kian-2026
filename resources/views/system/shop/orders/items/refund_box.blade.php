@if (
 (Gate::allows('can-refund_pc') && $order->payment_method == 'Purchase Credit')
||
 (Gate::allows('can-refund_em') && $order->payment_method == 'E-money')

)
    <div class="box box-danger">
        <div class="box-header">
            <h4 class="box-title">Update Order</h4>
        </div>
        <div class="box-body">
            @if($order->transactionTo && $refund->has_refund)
                <div class="callout callout-danger">
                    <p>This action will do the following:</p>
                    @php
                        $diff_em = $refund->price;
                        $diff_bv = $refund->bv;
                    @endphp
                    <ul>
                        @if($diff_em)
                            <li><strong>{{$diff_em>0?'Return':'Deduct'}}</strong> {{$diff_em}} {{$refund->type}} (User)</li>
                        @endif
                        @if($diff_bv)
                            <li><strong>{{$diff_bv>0?'Add':'Deduct'}}</strong> {{$diff_bv}} BV (User & Network)
                            </li>
                        @endif
                    </ul>
                </div>
                <form method="post" action="{{route('shop.orders.confirm_update',
                            ['shop_id' => $shop->id, 'order_id'=>$order->id]
                        )}}" class="confirm">
                    <button type="submit" name="addItemToOrder" class="btn btn-danger"><i
                                class="fa fa-undo"></i> Confirm Update
                    </button>
                </form>
            @else
                <div class="callout callout-info">
                    Nothing to Update
                </div>
            @endif
        </div>
    </div>
@endif
