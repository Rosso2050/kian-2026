@if(isset($balances))
    <div id="user-balances" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
        <header class="auth-header">
            <h4>
                <i class="fa fa-wallet"></i>
                Balances
                <hr>
            </h4>
        </header>
        <div>
            <table class="table table-bordered table-striped">
                <tbody>
                <tr>
                    <td>E-C</td>
                    <td class="text-capitalize">{{$balances->em}} EGP</td>
                </tr>
                <tr>
                    <td>@lang('lang.holding_balance')</td>
                    <td class="text-capitalize">{{ number_format((float) ($balances->holding ?? 0), 2) }} EGP</td>
                </tr>
                <tr>
                    <td>CV</td>
                    <td class="text-capitalize">{{$balances->bv}} CV</td>
                </tr>

                <tr>
                    <td>Purchase Credit</td>
                    <td class="text-capitalize"> <div class="table-responsive">

                            <table class="table" id="pc_bank_DT">
                                <thead >
                                <tr>
                                    <th>#</th>
                                    <th>@lang('lang.category')</th>
                                    <th>@lang('lang.balance')</th>
                                </tr>
                                </thead>
                                <tbody >
                                @foreach($balances->pc as  $index=>$pc_item)
                                    <tr class="odd">
                                        <td>{{$index+1}}</td>
                                        <td>{{$pc_item['category_name']}}</td>
                                        <td>{{$pc_item['amount']}}</td>

                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div></td>
                </tr>
                </tbody>
            </table>
        </div>
    </div>
@endif