<div class="box box-solid">
    <div class="box-header">
        <h3 class="box-title">Search</h3>
    </div>
    <div class="box-body">
        <form action="{{route('shop.orders.search', ['status'=>$order_status])}}" class="form-horizontal" method="get">

            <div class="form-group">
                <label for="" class="col-sm-2 control-label">ID</label>
                <div class="col-sm-10">
                    <input type="text" name="id" class="form-control" id="" placeholder="" value="{{populateFromRequest('id')}}">
                </div>
            </div>

            <div class="form-group">
                <label for="" class="col-sm-2 control-label">Public ID</label>
                <div class="col-sm-10">
                    <input type="text" name="pid" class="form-control" id="" placeholder="" value="{{populateFromRequest('pid')}}">
                </div>
            </div>

            <div class="form-group">
                <label for="" class="col-sm-2 control-label">IR</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="ref_id" id="" placeholder="" value="{{populateFromRequest('ref_id')}}">
                </div>
            </div>


            <div class="form-group">
                <label for="" class="col-sm-2 control-label">Full Name</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="full_name" id="" placeholder="" value="{{populateFromRequest('full_name')}}">
                </div>
            </div>

            <div class="form-group">
                <label for="" class="col-sm-2 control-label">Address</label>
                <div class="col-sm-10">
                    <input type="text" class="form-control" name="address" id="" placeholder="" value="{{populateFromRequest('address')}}">
                </div>
            </div>

            <div class="form-group">
                <div class="col-sm-offset-2 col-sm-10">
                    <button type="submit" class="btn btn-primary">Search</button>
                </div>
            </div>


        </form>
    </div>
</div>