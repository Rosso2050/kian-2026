@extends("layouts.system.master")
@section('title', $node->id.' | Node History')

@section('content')
    <section class="content">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div id="node-history" class="auth-box col-sm-12 col-md-10 col-md-offset-1">
                        <header class="auth-header">
                            <h4>
                                <i class="fa fa-archive"></i>
                                Node 00{{$node->name}} History {{$position==1?'Left':'Right'}}
                                <hr>
                            </h4>
                        </header>
                        <div>
                            @if($history && $history->count()>0)
                                <table class="table table-bordered table-striped dataTable">
                                    <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>IR</th>
                                        <th>Name</th>
                                        <th>CV</th>
                                        <th>Created at</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    <?php $counter =1; $total=0;?>
                                    @foreach($history as $item)
                                            <?php $user = $item->user; $trans_orders = $user->orderTransactions; ?>
                                        @foreach($trans_orders as $trans_order)
                                            <tr>
                                                <td>{{$counter++}}</td>
                                                <td>
                                                    <a target="_blank" href="{{route('users_admin.show',$user->ref_id)}}">
                                                        {{$user->ref_id}}
                                                    </a>
                                                </td>
                                                <td>
                                                    <a target="_blank" href="{{route('users_admin.show',$user->ref_id)}}">
                                                        {{$user->fullname}}
                                                    </a>
                                                </td>
                                                <td>{{abs($trans_order->BvAmount)??'-'}}</td>
                                                <td>{{$trans_order->timestamp}}</td>
                                            </tr>
                                            <?php $total+=abs($trans_order->BvAmount);?>
                                        @endforeach

                                    @endforeach
                                    </tbody>

                                </table>
                            @else
                                <div class="alert">
                                    No history...
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
                <h2>Total : {{$total}} CV</h2>
            </div>
        </div>
    </section>
@endsection
