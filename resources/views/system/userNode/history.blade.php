@extends("layouts.system.master")
@section('title', $history_item->id.' | History Item')

@section('content')
    <section class="content">
        <div class="card">
            <div class="card-body">
                <div class="row">
                    <div id="node-history" class="auth-box col-sm-12 col-md-10 col-md-offset-1">
                        <header class="auth-header">
                            <h4>
                                <i class="fa fa-user"></i>
                                Node History
                                <hr>
                            </h4>
                        </header>
                        <div>
                            <ul>
                                <li><strong>User ID:</strong> {{$user->ref_id}}</li>
                                <li><strong>Node Name:</strong> 00{{$node->name}}</li>
                                <li><strong>Node Position:</strong> {{$node->position}}</li>
                                <li><strong>BV:</strong> {{$history_item->amount}} BV</li>
                            </ul>
                        </div>
                        <div>
                            <table class="table table-bordered table-striped">
                                <thead>
                                <tr>
                                    <th>Node Id</th>
                                    <th>Ref ID</th>
                                    <th>Name</th>
                                    <th>Position</th>
                                    <th>BV</th>
                                    <th>Total BV</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($nodes as $node)
                                    <tr>
                                        <td>{{$node->node->id}}</td>
                                        <td>
                                            {{$node->node->user->ref_id}}
                                        </td>
                                        <td>00{{$node->node->name}}</td>
                                        <td>{{$node->node->position ==1?'Left':'Right'}}</td>
                                        <td>
                            <span class="{{$node->node->getEarn() == 1? 'text-warning':''}}">
                            {{$node->node->bv->bv_left}}
                            </span>
                                            <small class="{{$node->node->bv->bv_left!=$node->node->actual_bv['bv_left']?'text-danger':''}}"
                                            >({{$node->node->actual_bv['bv_left']}})
                                            </small>
                                            :
                                            <span class="{{$node->node->getEarn() == 2? 'text-warning':''}}">
                                {{$node->node->bv->bv_right}}
                            </span>
                                            <small class="{{$node->node->bv->bv_right!=$node->node->actual_bv['bv_right']?'text-danger':''}}">
                                                ({{$node->node->actual_bv['bv_right']}})
                                            </small>
                                        </td>
                                        <td>
                                            {{$node->node->bv->total_bv_left}}
                                            <small>({{$node->node->actual_bv['total_bv_left']}})</small>
                                            :
                                            {{$node->node->bv->total_bv_right}}
                                            <small>({{$node->node->actual_bv['total_bv_right']}})</small>
                                        </td>
                                    </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection