@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Description</h3>
            </div>
            <div class="box-body">
                <form action="{{route('shop_admin.product.variation.desc.edit',['shop_id'=>$variation->product->shop_id, 'product_id'=>$variation->product->id])}}" method="post">
                    {{csrf_field()}}
                    <input type="hidden" name="variation_id" value="{{$variation->id}}">
                    <textarea name="desc" class="form-control">{{$variation->desc}}</textarea>
                    <br>
                    <button class="btn btn-success" type="submit">Update Description</button>
                </form>
            </div>
        </div>
        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Images</h3>
            </div>
            <div class="box-body">
                @if($variation->images)
                    @include('backend.image.table', ['images'=>$variation->images, 'size'=>'xs'])
                @endif
            </div>
        </div>


        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Attributes</h3>
            </div>
            <div class="box-body">
                @if($variation->items)
                    @include('system.shop.variations.attributes.table', ['attributes'=>$variation->items])
                @endif
            </div>
        </div>


        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Stock</h3>
            </div>
            <div class="box-body">
                @if($variation->items)
                    @include('system.shop.variations.stock.table', ['stock_history'=>$variation->stock,'variation_id'=>$variation->id])
                @endif
            </div>
        </div>

        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Orders <span class="dimm">({{$orderItems->total()}})</span></h3>
            </div>
            <div class="box-body">
                @if($orderItems)
                    @include('system.shop.orders.items.table', [
                    'orderItems'=>$orderItems,
                    'model' => $variation->orderItems()
                    ])
                @endif
            </div>
            @if($orderItems->count() > 0)
                <div class="box-footer">
                    {{$orderItems->links()}}
                </div>
            @endif
        </div>

    </section>
@endsection