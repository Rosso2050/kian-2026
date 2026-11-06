<div id="user-timeline" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
    <header class="auth-header">
        <h4>
            <i class="fa fa-user"></i>
            Commission Summary Total {{$total_comm}}
            <hr>
        </h4>
    </header>

    <div>
        <ul class="nav nav-tabs" role="tablist">

                <li class="nav-item"><a class="nav-link active" data-toggle="tab" href="#cash"
                                        role="tab"
                                        aria-selected="true">@lang('lang.binary_comm')</a></li>
                <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#direct"
                                        role="tab"
                                        aria-selected="true">@lang('lang.dc')</a></li>
            <li class="nav-item"><a class="nav-link" data-toggle="tab" href="#bounce"
                                        role="tab"
                                        aria-selected="true">@lang('lang.bounce')</a></li>

        </ul>



        <!-- TAB CONTENT -->
        <div class="tab-content tabcontent-border">
            <div class="active tab-pane" id="cash">
                <table class="table table-bordered table-bordered  table-hover table-striped">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Node</th>
                        <th>Type</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($commission->cash as $cash)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>{{$cash->node?'00'.$cash->node->name:'NF'}}</td>
                            <td>Cash Commission ({{$cash->check_count}} checks)</td>
                            <td>{{$cash->total_value}}</td>
                            <td><?= new Carbon\Carbon($cash->timestamp) ?></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="tab-pane" id="direct">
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
                    @foreach($commission->direct as $direct)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>{{$direct->fromUser?$direct->fromUser->ref_id:'NF'}}</td>
                            <td>{{$direct->fromUser?$direct->fromUser->fullname:'NF'}}</td>
                            <td>Direct Commission</td>
                            <td>{{$direct->cashAmount}}</td>
                            <td>{{$direct->timestamp}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>

            <div class="tab-pane" id="bounce">
                <table class="table table-bordered table-bordered  table-hover">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>Amount</th>
                        <th>Date</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($commission->bonus as $bonus)
                        <tr>
                            <td>{{$loop->index + 1}}</td>
                            <td>{{$bonus->cashAmount}}</td>
                            <td>{{$bonus->timestamp}}</td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>