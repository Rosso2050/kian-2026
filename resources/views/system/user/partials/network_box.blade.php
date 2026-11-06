
@if($user->nodes->count()>0)
    <div id="user-network" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
        <header class="auth-header">
            <h4>
                <i class="fa fa-tree"></i>
                Network
                <hr>
            </h4>
        </header>
        <div>
            <ul id="tree-con" class="hide">
                @include("system.user.partials.node", ['nodes'=>$tree])
            </ul>
            <div>
                <a
                   class="btn btn-danger"
                   href="{{route('users_admin.fix_cv',$user->id)}}">
                    @lang('lang.FIX_CV')
                </a>
                @if($user->primaryNode->parent)
                    <a href="{{route('users_admin.show', ['ref_id'=>$user->primaryNode->parent->user->ref_id])}}"
                       class="btn btn-primary">
                        UP one level
                        ({{$user->primaryNode->parent->user->ref_id}})</a>
                @endif
            </div>
            <div id="main-network">
            </div>
            <div>
                <table class="table table-bordered table-striped">
                    <tbody>
                    <tr>
                        <td>Total Nodes</td>
                        <td>{{$network_stats->total_nodes}}</td>
                    </tr>

                    <tr>
                        <td>Total Active Nodes</td>
                        <td>{{$network_stats->total_nodes_active}}</td>
                    </tr>

                    <tr>
                        <td>Total Users</td>
                        <td>{{$network_stats->total_users}}</td>
                    </tr>
                    <tr>
                        <td>Total Active Users</td>
                        <td>{{$network_stats->total_users_active}}</td>
                    </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    @push("extra_css")
        <style>
            div.node {
                padding: 10px 0 !important;
            }

            div.node.doxonly {
                background: #5C6098 !important;
            }

            .orgChart a {
                color: #FCD20A;
            }
        </style>
    @endpush
    @push("extra_js")
        <script>
            $("#tree-con").orgChart({container: $("#main-network"), interactive: true, showLevels: 3});
        </script>
    @endpush
@endif