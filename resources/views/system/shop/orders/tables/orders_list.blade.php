<?php

//-----------------------------------

    $total_users=[];
    $total_prices=0;
    $copartner_total_prices=0;
    $total_items=0;
    $copartner_total_items=0;
?>
@if($orders->count()> 0)
    <div class="table-responsive">
        <table class="table table-hover table-bordered">
            <thead>
            <tr>
                <th>#</th>
                <th>ID</th>
                <th>IR</th>
                <th>الرقم القومى</th>

                <th>Full Name</th>
                <th>Mobile</th>
                <th>Governance</th>
                <th>Address</th>
                <th>Total</th>
                <th>Mobile</th>
                <th width="20">Items</th>
                <th>Order Date</th>
                <th>Status</th>
            </tr>
            </thead>
            <tbody>
            @foreach($orders as $key=>$order)
                @php
                    $total_users[]=$order->user_id;
                @endphp
                <tr @if(!is_null($order->user_autopay_id) ) style="    background-color: #a4fbff;" @endif>
                    <td>{{$orders->firstItem()+$key}}
                        <a target="_blank" id="scb-whatsapp-button" href="https://api.whatsapp.com/send/?phone=+2{{$order->user->mobile}}&amp;text=عزيزى عميل شركة كيان&amp;type=phone_number&amp;app_absent=0"  title="WhatsApp" rel="external">
                            <img src="{{asset('WhatsApp_icon.png')}}" style="width: 25px">
                        </a>
                        <a href="javascript:void(0)" onclick="notes_initial_popup('order',{!! $order->id !!},'{{\Illuminate\Support\Str::limit($order->user->fullname,25,'..').' ['.$order->user->ref_id.']'}}')" class="btn btn-primary">
                            <i class="fa fa-edit"></i>
                        </a>
                    </td>

                    <td>
                        <a href="{{route('shop.orders.show', ['order_id'=>$order->id])}}">
                            {{$order->id}}
                        </a>
                    </td>
                    <td><a href="{{route('users_admin.show',$order->user->ref_id)}}" target="_blank">{{$order->user->ref_id}}</a> </td>
                    <td><a href="{{route('users_admin.show',$order->user->ref_id)}}" target="_blank">{{$order->user->national_id}}</a> </td>

                    <td>{{$order->user->fullname}}</td>
                    <td>{{$order->user->mobile}}</td>
                    <td>{{$order->country->name_ar .' - '.$order->city->name_ar}}</td>
                    <td>{{$order->address}}</td>
                    <td><span class="badge bg-yellow">LE {{$order->items->sum(function ($item){
                    return $item->quantity * $item->price;
                    })}}</span></td>
                    <td>{{$order->mobile}}</td>

                    <td><span class="badge bg-blue">{{$order->items->sum('quantity')}}</span></td>
                    <td>{{$order->timestamp}}</td>
                    <td>
                        {{--<select id="change_order_status" name="change_order_status" onchange="if(this.value!=='') {change_order_status({{ $order->id }},this.value)}">--}}
                        {{--<option value="" >Select Status حالة الاوردر</option>--}}
                        {{--<option value="0" @if($order->status==0) selected @endif >Not Delivered لم يتم التجهيز</option>--}}
                        {{--<option value="1" @if($order->status==1) selected @endif >Pending تم التجهيز</option>--}}
                        {{--<option value="2" @if($order->status==2) selected @endif >Delivered تم التوصيل </option>--}}
                        {{--<option value="3" @if($order->status==3) selected @endif >Mistakes مشكلة </option>--}}
                        {{--<option value="4" @if($order->status==4) selected @endif >أرشيف Archive </option>--}}
                        {{--<option value="4" @if($order->status==5) selected @endif >Not Answer لا يرد</option>--}}
                        {{--</select>--}}
                        {{orderStatus($order->status)}}
                        <a class="btn btn-success" target="_blank" href="{{route('shop.orders.print', [ 'order_id'=>$order->id])}}"><i class="fa fa-print"></i> @lang('lang.print')</a>
                        <a class="btn btn-primary" target="_blank" href="{{route('shop.orders.show', ['order_id'=>$order->id])}}"><i class="fa fa-eye"></i> @lang('lang.show')</a>
                    </td>
                </tr>
            @endforeach

            </tbody>
        </table>
    </div>
{{--    @if(isset($total_users))--}}
{{--        <div class="box-header">--}}
{{--            <h3 class="box-title text-info">Total Users <span class="dimm">({{count($total_users)}})</span></h3>--}}
{{--        </div>--}}
{{--    @endif--}}

{{--    @if($user_id==25)--}}
{{--        @if(isset($total_prices))--}}
{{--            <div class="box-header">--}}
{{--                <h3 class="box-title text-maroon">DOX Total Price <span--}}
{{--                            class="dimm">({{$total_prices.' EGP '}})</span></h3>--}}
{{--            </div>--}}
{{--        @endif--}}
{{--        @if(isset($copartner_total_prices))--}}
{{--            <div class="box-header">--}}
{{--                <h3 class="box-title text-maroon">Co Partner Total Price <span class="dimm">({{$copartner_total_prices.' EGP '}})</span>--}}
{{--                </h3>--}}
{{--            </div>--}}
{{--        @endif--}}

{{--        @if(isset($total_prices) && isset($copartner_total_prices) )--}}
{{--            <div class="box-header">--}}
{{--                <h3 class="box-title text-maroon">Total Price <span class="dimm">({{$total_prices+$copartner_total_prices.' EGP '}})</span>--}}
{{--                </h3>--}}
{{--            </div>--}}
{{--        @endif--}}





{{--        @if(isset($total_items))--}}
{{--            <div class="box-header">--}}
{{--                <h3 class="box-title text-olive">DOX Total Items <span class="dimm">({{$total_items}})</span>--}}
{{--                </h3>--}}
{{--            </div>--}}
{{--        @endif--}}
{{--        @if(isset($copartner_total_items))--}}
{{--            <div class="box-header">--}}
{{--                <h3 class="box-title text-olive">Co Partner Total Items <span class="dimm">({{$copartner_total_items}})</span>--}}
{{--                </h3>--}}
{{--            </div>--}}
{{--        @endif--}}
{{--        @if(isset($total_items) && isset($copartner_total_items))--}}
{{--            <div class="box-header">--}}
{{--                <h3 class="box-title text-olive">Total Items <span class="dimm">({{$total_items + $copartner_total_items}})</span>--}}
{{--                </h3>--}}
{{--            </div>--}}
{{--        @endif--}}
{{--    @endif--}}
@else
    <div class="callout callout-info">
        Nothing to show here.
    </div>
@endif