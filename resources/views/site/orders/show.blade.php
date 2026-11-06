@extends('layouts.site.master')
@section('title',__('lang.orders'))
@section('styles')
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/responsive.dataTables.min.css"
          rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">

@endsection
@section('content')
    <section id="content">
        <div class="container">
            <div class="card">
                <div class="card-header">
                    <h3 class="card-title">Order Summary</h3>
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
            @if($orderItems->count()> 0)
                <table class="table table-hover" id="example">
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


        </div>
    </section>
@endsection
@section('scripts')

    <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net-bs4/js/dataTables.responsive.min.js"></script>
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $('#example').dataTable({
            sort: true,
            dom: 'Bfrtip',
            "pageLength": 25,
            "bSort": false,
        });

    </script>
@endsection