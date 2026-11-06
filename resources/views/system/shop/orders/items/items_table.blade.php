@if($orderItems->count()> 0)
    <table class="table table-bordered  table-hover">
        <thead>
        <tr>
            <th width="20">@lang('lang.name')</th>

            <th width="300">Image</th>
            <th width="300">Code</th>

            <th width="400">Variation</th>
            <th width="100">Quantity</th>
            <th width="100">Price</th>
            <th width="100">CV</th>
            <th width="100">@lang('lang.total')</th>
            <th width="100">@lang('lang.delete')</th>

        </tr>
        </thead>
        <tbody>
        @foreach($orderItems as $orderItem)
            <tr>
                <td>
                    {{getDataOfLang($orderItem->product->product_name) }}
                </td>

                <td>
                    @if($orderItem->variation && isset($orderItem->variation->images->first()->url))
                        <img src="{{ thumbnail($orderItem->variation->images->first()->url, 'xs')}}" alt="">
                    @else
                        No image
                    @endif
                </td>
                <td>
                    {{$orderItem->product->product_code}}
                </td>

                <td>
                    @if($orderItem->variation)
                        {{stringifyVariations($orderItem->variation->items)}}
                    @else
                        <span class="text-danger">deleted variation</span>
                    @endif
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
                    {{$orderItem->price*$orderItem->quantity}}
                </td>
                <td>
                    @if($order->status==0)
                    <form action="{{route('shop.orders.delete.product',$order->id)}}" method="post" >
                        @csrf
                        <input type="hidden" name="item_id" value="{{$orderItem->id}}">
                        <button class="text-white btn btn-danger" type="submit" onclick="return confirm('Delete ?')"><i class="fa fa-minus-square"></i> </button>
                    </form>
                        @endif
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        @if(isset($model))
            <tr>
                <td colspan="4"></td>
                <th>{{$model->sum('quantity')}}</th>
                <th> -</th>
                <th>{{$model->sum(function ($item){
                    return $item->quantity * $item->bv;
                    })}}</th>
                <td>{{$model->sum(function ($item){
                    return $item->quantity * $item->price;
                    })}}</td>
            </tr>
        </tfoot>
        @endif
    </table>
@else
    <div class="callout callout-info">
        Nothing to show here.
    </div>
@endif
