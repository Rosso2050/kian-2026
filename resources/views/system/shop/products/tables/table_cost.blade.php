@if($table_products->count()> 0)
    <table class="table table-hover">
        <thead>
        <tr>
            <th width="20">ID</th>
            <th width="100">Code</th>
            <th width="400">Name</th>
            <th width="100">Stock</th>
            <th width="100">Sold</th>
            <th width="100">Remaining</th>
            <th width="100">Unit Cost</th>
            <th width="100">Total</th>
            <th width="300">Created At</th>
        </tr>
        </thead>
        <tbody>
        @foreach($table_products as $product)
            <tr>
                <td>
                    {{$product->id}}
                </td>
                <td>
                    {{$product->product_code}}
                </td>
                <td>
                    <a href="/admin/editproduct.php?shop_id={{$shop->id}}&product_id={{$product->id}}" target="_blank">
                        {{$product->product_name}}
                    </a>
                </td>
                <td>
                    {{$product->stock->sum('stock_in')}}
                </td>
                <td>
                    {{$product->orders->sum('quantity')}}
                </td>
                <td>
                    {{$stock = $product->stock->sum('stock_in') - $product->orders->sum('quantity')}}
                </td>
                <td>
                    {{$product->product_cost}}
                </td>
                <td>
                    {{number_format($product->product_cost * $stock)}}
                </td>
                <td>
                    @datetime($product->timestamp)
                </td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        @if(isset($model))
            <tr>
                <td colspan="2"></td>
                @php
                    $total_stock = 0;
                    $total_cost = 0;
                    $total_remaining_cost = 0;
                    $total_remaining_stock = 0;
                    $total_products = $model->with('orders')->get();
                    foreach ($total_products as $product){
                        $product_stock = $product->stock->sum('stock_in');
                        $total_stock += $product_stock;
                        $remaining_stock = $product_stock - $product->orders->sum('quantity');
                        $total_remaining_stock += $remaining_stock;
                        $total_remaining_cost+= $remaining_stock * $product->product_cost;
                        $total_cost += $product_stock * $product->product_cost;
                    }
                @endphp
                <th colspan="2">Total Stock:  {{number_format($total_stock)}}</th>
                <th colspan="2">Total Cost:  {{number_format($total_cost)}}</th>
                <th colspan="2">Total Remaining: {{number_format($total_remaining_stock)}}</th>
                <th colspan="2">Remaining Cost: {{number_format($total_remaining_cost)}}</th>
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
