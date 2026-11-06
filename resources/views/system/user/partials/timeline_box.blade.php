<div id="user-timeline" class="auth-box col-sm-12 col-md-12 col-sm-12 col-xs-12">
    <header class="auth-header">
        <h4>
            <i class="fa fa-user"></i>
            Timeline
            <hr>
        </h4>
    </header>

    <div>
        <table class="table table-bordered table-striped">
            <thead>
            <tr>
                <th>#</th>
                <th>Action</th>
                <th>Created At</th>
            </tr>
            </thead>
            <tbody>
            @foreach($timeline as $item)
                <tr>
                    <td>{{$loop->index +1}}</td>
                    <td>
                        {{$item['action_name']}}

                        @if($item['action_id']==1)
                        @elseif($item['action_id']==2)
                            (By {{$item['user']->ref_id}})
                        @elseif($item['action_id']==3)
                            (Order: {{$item['order']?$item['order']->id:'NF'}}
                            -
                            BV: {{$item['bv']}})

                        @elseif($item['action_id']==5)
                            (Order: {{$item['order']?$item['order']->id:'NF'}}
                            -
                            PC: {{$item['pc']}})
                        @elseif($item['action_id']==4)
                            00{{$item['node']?$item['node']->name:'NF'}}
                            ({{$item['bv']}} BV)
                        @endif
                    </td>
                    <td>{{$item['date']}}</td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>