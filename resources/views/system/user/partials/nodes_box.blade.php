<div id="user-nodes" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
    <header class="auth-header">
        <h4>
            <i class="fa fa-archive"></i>
            Nodes
            <hr>
        </h4>
    </header>
    <div class="box-content">
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Activation</th>
                <th>@lang('lang.Earn Left')</th>
                <th>@lang('lang.Earn Right')</th>
                <th>@lang('lang.Total Left')</th>
                <th>@lang('lang.Total Right')</th>
                <th>Checks</th>
                <th></th>
            </tr>
            </thead>
            <tbody>
            @foreach($nodes as $node)
                <tr>
                    <td>{{$node->id}}</td>
                    <td>00{{$node->name}}<a href="{{route('users_admin.node.child',$node->id)}}"><i class="fa fa-eye"></i> </a> </td>
                    <td>{{bvClassNames($node->active, $node->user->type)['name']}}</td>
                    <td>
                        {{$node->bv->bv_left}}
                        <small class="dim {{equal($node->bv->bv_left, $node->actual_bv['bv_left'])?'text-success':'text-danger'}}">
                            ({{$node->actual_bv['bv_left']}})
                        </small>
                    </td>
                    <td>
                        {{$node->bv->bv_right}}
                        <small class="dim {{equal($node->bv->bv_right, $node->actual_bv['bv_right'])?'text-success':'text-danger'}}">
                            ({{$node->actual_bv['bv_right']}})
                        </small>
                    </td>
                    <td>
                        {{$node->bv->total_bv_left}}
                        <small class="dim {{equal($node->bv->total_bv_left, $node->actual_bv['total_bv_left'])?'text-success':'text-danger'}}">
                            ({{$node->actual_bv['total_bv_left']}})
                        </small>

                    </td>
                    <td>
                        {{$node->bv->total_bv_right}}
                        <small class="dim {{equal($node->bv->total_bv_right, $node->actual_bv['total_bv_right'])?'text-success':'text-danger'}}">
                            ({{$node->actual_bv['total_bv_right']}})
                        </small>
                    </td>
                    <td>
                        {{$node->checks()->count()}}
                        <small class="dim">({{$node->complimentaryChecks()->count()}})</small>
                    </td>
                    <td>
                        <a class="btn btn-danger" href="{{route('users_admin.node.history', ['node_id'=>$node->id, 'type'=>$node->user->type,'position'=>1])}}">
                            Left
                        </a>
                        <a class="btn btn-danger" href="{{route('users_admin.node.history', ['node_id'=>$node->id, 'type'=>$node->user->type,'position'=>2])}}">
                            Right
                        </a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
