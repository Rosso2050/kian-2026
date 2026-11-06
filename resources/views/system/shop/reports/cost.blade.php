@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')


        <div class="box box-solid">
            <div class="box-header">
                <h3 class="box-title">Products <span class="dimm">({{$products->total()}})</span></h3>
            </div>
            <div class="box-body">
                @if($products)
                    @include('backend.shop.products.tables.table_cost', [
                    'table_products'=>$products
                    //'model' => $salesModel
                    ])
                @endif
            </div>
            @if($products->count() > 0)
                <div class="box-footer">
                    {{$products->links()}}
                </div>
            @endif
        </div>

    </section>
@endsection