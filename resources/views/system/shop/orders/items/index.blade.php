@extends('layouts.system.master')
@section('title', $title)

@section('content')

    <section class="content">
        @include('layouts.system.alert')
        {{--Delivery Status--}}
        <div class="card">
            <div class="card-body">
                <form method="post"
                      action="{{route('shop.orders.change.status', [ 'order_id'=>$order->id])}}">
                    @csrf
                    <div class="form-group">
                        <label for="delivery-status">@lang('lang.Delivery status')</label>
                        <select name="delivery_status"
                                id="delivery-status"
                                class="form-control">
                            <option value="0"> Not Delivered</option>
                            <option {{$order->status == 1? 'selected':''}} value="1"> Pending
                            </option>
                            <option {{$order->status == 2? 'selected':''}} value="2"> Delivered
                            </option>
                            <option {{$order->status == 3? 'selected':''}} value="3"> Mistakes
                            </option>
                            <option {{$order->status == 4? 'selected':''}} value="4"> Archive
                            </option>
                            <option {{$order->status == 5? 'selected':''}} value="5"> Not Answer
                            </option>
                        </select>
                    </div>
                    <div class="">
                        <button type="submit" class="btn btn-primary">
                            Save
                        </button>
                    </div>
                </form>
            </div>
        </div>
        {{--Summary--}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Order Summary
                    <a target="_blank" id="scb-whatsapp-button" href="https://api.whatsapp.com/send/?phone=+2{{$order->user->mobile}}&amp;text=عزيزى عميل شركة كيان&amp;type=phone_number&amp;app_absent=0"  title="WhatsApp" rel="external">
                        <img src="{{asset('WhatsApp_icon.png')}}" style="width: 25px">
                    </a>
                    <a href="javascript:void(0)" onclick="notes_initial_popup('order',{!! $order->id !!},'{{\Illuminate\Support\Str::limit($order->user->fullname,25,'..').' ['.$order->user->ref_id.']'}}')" class="btn btn-primary">
                        <i class="fa fa-edit"></i>
                    </a>
                </h3>
            </div>
            <div class="card-body">
                <h4>Order Info</h4>
                <ul class="list-group">
                    <li class="list-group-item">Status: <strong>{{orderStatus($order->status)}}</strong></li>
                    <li class="list-group-item">Payment Method: <strong>{{$order->payment_method}}</strong></li>
                    <li class="list-group-item">Order Type: <strong>{{$order->type_name}}</strong></li>
                    <li class="list-group-item">Created At: <strong>{{date('Y-m-d',strtotime($order->timestamp))}}</strong></li>
                </ul>
                <br>
                <h4>Delivery Info</h4>
                <ul class="list-group">
                    <li class="list-group-item">@lang('lang.ir') : <strong>{{$order->user->ref_id}}</strong></li>
                    <li class="list-group-item">@lang('lang.fullname'): <strong>{{$order->user->fullname}}</strong></li>
                    <li class="list-group-item">@lang('lang.mobile') : <strong>{{$order->user->mobile}}</strong></li>
                    <li class="list-group-item">@lang('lang.city'): <strong>{{$order->country->name_ar.' - '.$order->city->name_ar}}</strong>
                    <li class="list-group-item">اسم شخص أخر بالمنزل : <strong>{{$order->other_person_name?$order->other_person_name:""}}</strong>
                    <li class="list-group-item">موبايل شخص أخر بالمنزل : <strong>{{$order->other_person_mobile?$order->other_person_mobile:""}}</strong>
                    <li class="list-group-item">الاوقات المناسبة للتوصيل : <strong>{{$order->suit_hours?$order->suit_hours:""}}</strong>
                    <li class="list-group-item">وصف الاوردر : <strong>{{$order->description?$order->description:""}}</strong>
                    </li>
                    <li class="list-group-item">Order Address: <strong>{{$order->address}}</strong></li>
                </ul>
                <br>
                <h4>Price Info</h4>
                <ul class="list-group">
                    <li class="list-group-item">Order Price:
                        <strong>{{$order_em = $order->total('price')['price']}}
                            EGP</strong>
                    </li>
                    <li class="list-group-item">Order CV:<strong>
                            {{$order_bv = $order->total('bv')['bv']}}
                            CV</strong>
                    </li>
                </ul>
                @can('access_admin')
                    <h4>Transaction Info</h4>
                    <ul class="list-group">
                        @php
                            if($order->transactionTo):
                                $trans_type = $order->transactionTo->transType->name;
                                $trans_em = $order->transactionTo->cashAmount;
                                $trans_bv = abs($order->transactionTo->BvAmount);
                                else:
                                $trans_type = 'NF';
                                $trans_em = 'NF';
                                $trans_bv = 'NF';
                            endif;
                        @endphp
                        <li class="list-group-item">
                            Type:
                            <strong>{{$trans_type}}</strong>
                        </li>
                        <li class="list-group-item">Paid
                            Price: <strong>{{$trans_em}}
                                EGP</strong>
                        </li>
                        <li class="list-group-item">Received
                            CV:<strong> {{ $trans_bv}}
                                CV</strong>
                        </li>
                    </ul>
                @endcan
            </div>
        </div>
        {{--Items--}}
        <div class="card">
            <div class="card-header">
                <h3 class="card-title">Items <span class="dimm">({{$order->items->count()}})</span></h3>
            </div>
            <div class="card-body">
                @if($order)
                    @include('system.shop.orders.items.items_table', [
                    'orderItems'=>$order->items,
                    'model'=>$order->items
                    ])
                @endif
            </div>
        </div>

        @include('system.shop.orders.items.cards_table')
        {{--Add Products to Order--}}
        @if(is_null($order->user_autopay_id))
        @can('access_admin')
            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title">Add Products</h3>
                </div>
                <div class="box-body">
                    <div class="edit-order">
                        <form action="{{route('shop.orders.add.item', [ 'order_id'=>$order->id])}}"
                              method="post" role="form">
                            <div class="form-group">
                                <label for="product_select">Product</label>
                                <select name="product_id" id="product_select" data-placeholder="Product"
                                        class="form-control typeahead" required>
                                    <option> -- Select a product --</option>
                                    @if($shop_products->count() > 0)
                                        @foreach($shop_products as $product)
                                            <option value="{{$product->id}}">
                                                {{$product->product_code}}
                                                :
                                                {{$product->product_name}}
                                                ({{$product->product_price}})
                                            </option>
                                        @endforeach
                                    @endif
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="variationSelect">Variations</label>
                                <select name="variation_id" id="variationSelect" class="form-control typeahead"
                                        required>
                                    <option value=""> -- Select One --</option>
                                </select>
                            </div>
                            <div class="form-group">
                                <label for="">Quantity</label>
                                <input type="number" class="form-control" name="quantity" min="0" id="" value="1"
                                       placeholder="">
                            </div>
                            <button type="submit" name="addItemToOrder" class="btn btn-primary"><i
                                        class="fa fa-plus"></i> Add
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        @endcan
        @endif
        {{--Delivery History--}}
        <div class="box box-solid">
            <div class="box-header">
                <h4 class="box-title">Delivery History</h4>
            </div>
            <div class="box-body">
                @if($order->statuses->count()>0)
                    <table class="table table-bordered  table-hover">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>Status</th>
                            <th>Timestamp</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($order->statuses as $status)
                            <tr>
                                <td>{{$status->id}}</td>
                                <td>{{orderStatus($status->status)}}</td>
                                <td>{{date('Y-m-d',strtotime($status->timestamp))}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-info">
                        <strong>Nothing to show here</strong>
                    </p>
                @endif
            </div>
        </div>
        {{--Changes History--}}
        <div class="box box-solid">
            <div class="box-header">
                <h4 class="box-title">Changes History</h4>
            </div>
            <div class="box-body">
                @if($changes_history->count()>0)
                    <table class="table table-bordered  table-hover">
                        <thead>
                        <tr>
                            <th>ID</th>
                            <th>User</th>
                            <th>Action</th>
                            <th>Timestamp</th>
                            <th>User</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach($changes_history as $history)
                            <tr>
                                <td>{{$history->id}}</td>
                                <td>{{$history->user_id}}</td>
                                <td>{{EventLog::getEventName($history->event_id)}}</td>
                                <td>{{date('Y-m-d',strtotime($history->timestamp))}}</td>
                                <td>{{$history->user_id}}</td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                @else
                    <p class="text-info">
                        <strong>Nothing to show here</strong>
                    </p>
                @endif
            </div>
        </div>
        @if(is_null($order->user_autopay_id))
            @include('system.shop.orders.items.refund_box')
        @else
            @include('system.shop.orders.items.order_description')
        @endif
    </section>
@endsection
@push('extra_js')

@endpush