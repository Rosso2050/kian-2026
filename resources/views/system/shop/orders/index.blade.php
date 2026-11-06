@extends('layouts.system.master')
@section('title', __('lang.orders'))

@section('content')

    <section class="content">
        @include('layouts.system.alert')

        @include('system.shop.orders.search_box')

        <div class="card">
            <div class="card-header">
                <h3>Orders <span class="dimm">({{$orders->total()}})</span></h3>
            </div>


            <div class="card-body">
                @if($orders)
                    @include('system.shop.orders.tables.orders_list', [
                    'orders'=>$orders
                    ])
                @endif
            </div>
            @if($orders->count() > 0)
                <div class="box-footer">
                    {{$orders->links()}}
                </div>
            @endif
        </div>

    </section>
@endsection