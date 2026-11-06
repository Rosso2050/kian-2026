
<form method="post" action="{{route('shop.orders.add.description',['order_id'=>$order->id])}}" class="confirm" >
    <div class="box box-danger">
        <div class="box-header">
            <h4 class="box-title">Order Description</h4>
        </div>
        <div class="box-body">
            <input name="update_order_description" type="hidden" id="update_order_description">
            <textarea name="order_description" class="form-control" rows="5" > {{(!is_null($order->description)?$order->description:'')}}</textarea>
            <br>
            <button class="btn btn-primary" value="Submit" type="submit" >Submit</button>
        </div>
    </div>
</form>
