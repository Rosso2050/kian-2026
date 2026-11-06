@if($history && $history->count()>0)
    <table class="table table-bordered table-striped dataTable">
        <thead>
        <tr>
            <th>#</th>
            <th>ID</th>
            <th>Status</th>
            <th>Position</th>
            <th>From</th>
            <th>Action</th>
            <th>CV</th>
            <th>Created at</th>
        </tr>
        </thead>
        <tbody>
        @foreach($history->all() as $item)
            <tr>
                <td>{{$loop->index+1}}</td>
                <td>
                    <a href="{{route('users_admin.bv_history.show', ['id'=>$item->id])}}">
                        {{$item->id}}
                    </a>
                </td>
                <td>{{$item['status']==1?'Accepted':'Rejected'}}</td>
                <td>{{$item['position']==1?'Left':'Right'}}</td>

                @if(in_array($item['type'], [2,3]))
                    <td>
                        <a href="{{route('users_admin.show', ['ref_id'=>$item['user']->ref_id])}}"
                        >
                            {{ $item['user']->ref_id or 'NF'}}
                        </a>
                        @if(!$item['node']->isSelfOrDescendantOf($node))
                            <i class="fa fa-exclamation-triangle"></i>
                        @endif
                    </td>
                    <td>
                        @if ($item['type'] == 2)
                            Activated Node 00{{$item['node']->name}}
                        @else
                            {{$item['name']}}
                        @endif
                    </td>
                @else
                    @if($item['node'] && $item['order'])
                        <td>
                            <a href="{{route('users_admin.show', ['ref_id'=>$item['order']->user->ref_id])}}"
                            >
                                {{$item['order']->user->ref_id}}
                            </a>
                            @if(!$item['node']->isSelfOrDescendantOf($node))
                                <i class="fa fa-exclamation-triangle"></i>
                            @endif
                        </td>
                        <td>
                            {{$item['name']}}

                            - Order Id: {{$item['order']->id or 'NF'}}
                            - BV: {{$item['order']->items->sum(function ($item){return $item->bv * $item->quantity;})}}
                        </td>
                    @else
                        <td></td>
                        <td>
                            {{$item['name'].'??'}}
                        </td>
                    @endif
                @endif

                <td>{{$item['amount']}}</td>
                <td>{{$item['created_at']}}</td>
            </tr>
        @endforeach
        </tbody>
        <tfoot>
        <tr>
            <td colspan="3"></td>
            <td colspan="3">
                Total Left: {{$history->sum(function ($item){
                                    if($item['position'] == 1)
                                        return $item['amount'];
                                    return false;
                                })}}
                -
                Total Right: {{$history->sum(function ($item){
                                    if($item['position'] == 2)
                                        return $item['amount'];
                                    return false;
                                })}}
            </td>
        </tr>
        </tfoot>
    </table>
@else
    <div class="alert">
        No history...
    </div>
@endif