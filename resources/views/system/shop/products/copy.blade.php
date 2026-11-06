@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')

        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title"></h3>
            </div>
            <div class="box-body">

                <div class="form-group">
                    <label for="shop">From Shop</label>
                    <input id="shop" type="text" class="form-control" readonly value="{{$product->shop->name}}">
                </div>

                <div class="form-group">
                    <label for="variations">Variations</label>
                    <input id="variation" type="text" class="form-control" readonly
                           value="{{$product->variations()->count()}}">
                </div>

                @if($product->product_type >0)
                    <div class="form-group">
                        <label for="coupon">Coupons</label>
                        <input id="coupon" type="text" class="form-control" readonly
                               value="{{$product->coupons()->count()}}">
                    </div>
                @endif

                <form action="{{route('shop_admin.product.duplicate', ['shop_id'=>$product->shop->id, 'product_id'=>$product->id])}}"
                      class="confirm" method="post">
                    <div class="form-group">
                        <label for="to_shops">To Shops</label>
                        <select name="to_shops[]" id="to_shops" class="typeahead form-control" multiple size="9" required>
                            @foreach($shops as $shop)
                                <option value="{{$shop->id}}">{{$shop->name}}: {{$shop->status==1?'OPEN':'CLOSED'}}</option>
                            @endforeach
                        </select>

                    </div>

                    <div>
                        <button class="btn btn-primary">Copy</button>
                        <a href="/admin/editproduct.php?shop_id={{$product->shop->id}}&product_id={{$product->id}}"
                           class="btn btn-info">Back to product</a>
                    </div>
                </form>
            </div>
        </div>


    </section>
@endsection