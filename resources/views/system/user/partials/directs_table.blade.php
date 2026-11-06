<div class="table-responsive">
    <table class="table table-bordered table-condensed table-hover">
        <thead>
        <tr>
            <th>#</th>
            <th>ID</th>
            <th>Name</th>
            <th>Directs</th>
            <th>Active Directs</th>
            <th>Qualified</th>
            <th>Join Date</th>
            <th>Latest Checks</th>
        </tr>
        </thead>
        <tbody>
        @foreach($referrals as $direct)
            <tr>
                <td>{{$loop->index + 1}}</td>
                <td>
                    <a href="{{route('users_admin.show', ['ref_id'=>$direct->ref_id])}}"
                    >
                        {{$direct->ref_id}}
                    </a>
                </td>
                <td>{{$direct->fullname}}</td>
                <td><a href="{{route("users_admin.referrals", ['userId'=>$direct->id])}}">
                        {{$direct->directs_count}}
                    </a></td>
                <td>{{'-'}}</td>
                <td>{{$direct->is_qualified?'Yes':'No'}}</td>
                <td>{{$direct->timestamp->format(DATE_FORMAT)}}</td>
                <td>{{!is_null($direct->checks->last())?date('d-m-Y',strtotime($direct->checks->last()['timestamp'])):'--'}}</td>
            </tr>
        @endforeach
        </tbody>
    </table>
</div>