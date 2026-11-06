<div class="card">
    <div class="table-responsive">
        <table class="table" id="example_{{$status}}">
            <thead>
            <tr>
                <th>@lang('lang.fullname')</th>
                <th>@lang('lang.mobile')</th>
                <th>@lang('lang.age')</th>
                <th>@lang('lang.country')</th>
                <th>@lang('lang.city')</th>
                <th>@lang('lang.fb')</th>
                <th>@lang('lang.actions')</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as  $index=>$item)
                <tr class="odd">
                    <td>{{$item->Follower->fullname}}</td>
                    <td>{{$item->Follower->mobile}}</td>
                    <td>{{$item->Follower->age}}</td>
                    <td>{{$item->Follower->Country['name_'.app()->getLocale()]}}</td>
                    <td>{{$item->Follower->City['name_'.app()->getLocale()]}}</td>
                    <td><a class="btn-sm btn-info" href="{{$item->Follower->fb}}">@lang('lang.fb')</a> </td>
                    <td></td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
