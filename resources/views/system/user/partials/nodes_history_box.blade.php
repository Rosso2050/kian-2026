<div id="user-profile" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
    <header class="auth-header">
        <h4>
            <i class="fa fa-archive"></i>
            Nodes History
            <hr>
        </h4>
    </header>

    @foreach($nodes as $node)
        @php
            $node_history = $nodes_history->get($node->id);
        @endphp
        <div class="box-content">
            <h3>00{{$node->name}}
                <small>ID:{{$node->id}}</small>
            </h3>

        </div>
    @endforeach
</div>
