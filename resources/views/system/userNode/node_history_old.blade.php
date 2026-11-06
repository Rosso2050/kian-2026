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
                                Node 00{{$node->name}} History
                                <hr>
                            </h4>
                        </header>
                        <div>
                            @include('system.userNode.partials.node_history_table')
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection