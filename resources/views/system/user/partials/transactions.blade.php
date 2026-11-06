<div id="user-timeline" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
    <header class="auth-header">
        <h4>
            <i class="fa fa-user"></i>
            Transaction Summary
            <hr>
        </h4>
    </header>

    <div>
        <!-- TAB NAVIGATION -->
        <ul class="nav nav-tabs" role="tablist">

            <li class="nav-item">
                <a class="nav-link active" data-toggle="tab" href="#dtIn" role="tab" aria-selected="true">
                    Direct Transfer (IN)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " data-toggle="tab" href="#dtOut" role="tab" aria-selected="true">
                    Direct Transfer (OUT)
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " data-toggle="tab" href="#purchases" role="tab" aria-selected="true">
                    Purchases
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link " data-toggle="tab" href="#DATA" role="tab" aria-selected="true">
                    FOLLOWERS
                </a>
            </li>


        </ul>

        <!-- TAB CONTENT -->
        <div class="tab-content  tabcontent-border">
            <div class="active tab-pane" id="dtIn">
                <table class="table table-bordered table-bordered  table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>IR</th>
                        <th>From</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions->dtIn as $item)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>{{$item->fromUser?$item->fromUser->ref_id:'NF'}}</td>
                            <td>{{$item->fromUser?$item->fromUser->fullname:'NF'}}</td>
                            <td>Direct Transfer</td>
                            <td>{{$item->cashAmount}}</td>
                            <td>{{$item->timestamp}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="tab-pane" id="dtOut">
                <table class="table table-bordered table-bordered  table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>IR</th>
                        <th>To</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions->dtOut as $item)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>
                                @if((int)($item->toId ?? 0) === -3)
                                    @lang('lang.holding_balance')
                                @else
                                    {{$item->to?$item->to->ref_id:($item->affecting ?? ($item->type==9?'Clearance':'NF'))}}
                                @endif
                            </td>
                            <td>
                                @if((int)($item->toId ?? 0) === -3)
                                    @lang('lang.holding_balance')
                                @else
                                    {{$item->to?$item->to->fullname:($item->affecting ?? ($item->type==9?'Clearance':'NF'))}}
                                @endif
                            </td>
                            <td>Direct Transfer</td>
                            <td>{{$item->cashAmount}}</td>
                            <td>{{$item->timestamp}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="tab-pane" id="purchases">
                <table class="table table-bordered table-bordered  table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Order</th>
                        <th>Items</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>CV</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($transactions->purchases as $item)
                        @php
                            $transaction = $item->transactionTo;

                        @endphp
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>
                                <a href="{{route('shop.orders.show', ['shop_id'=>1, 'order_id'=>$item->id])}}">
                                    {{$item->id}}</a>
                            </td>
                            <td>
                                @foreach($item->products as $product)
                                    <b>{{getDataOfLang($product->product_name)}}</b>
                                @endforeach
                            </td>
                            <td>{{$transaction?$transaction->transType->name:'No Transaction'}}</td>
                            <td>{{$item->total()['price']}}</td>
                            <td>{{$item->total()['bv']}}</td>
                            <td>{{$item->timestamp}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
            <div class="tab-pane" id="DATA">
                <table class="table table-bordered table-bordered  table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @php $data_buyed_pc=0; $data_buyed_em=0; @endphp
                    @foreach($transactions->data_buyes as $item)
                        @php if($item->type==1){$data_buyed_em+=$item->cashAmount;}else{$data_buyed_pc+=$item->cashAmount;} @endphp

                        <tr>
                            <td>{{$loop->index + 1}}</td>

                            <td>{{$item->type==1?'E Money':'Purchase Credit'}}</td>
                            <td>{{$item->cashAmount}}</td>

                            <td>{{$item->timestamp}}</td>
                        </tr>
                    @endforeach
                    <tr>
                        <td><h4>Total EC</h4></td>
                        <td ><b>{{$data_buyed_em}}</b></td>
                        <td><h4>Total PC</h4></td>
                        <td ><b>{{$data_buyed_pc}}</b></td>
                    </tr>
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
