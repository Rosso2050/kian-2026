<div class="card">
    <br>
    <div class="container">
        <div class="row" style="{{app()->getLocale()=='ar'?'direction:rtl;text-align:right;':'direction:ltr;text-align:left;'}}">
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12" style="padding: 5px 20px">@lang('lang.actions')</div>
            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                <select name="bulk_status" id="bulk_status_{{$key}}" class="form-control" id="bulk_status">
                    @foreach(FollowerStatuses as $b=>$bulk_status)
                        @if($b!=4)
                        @if(($key<6&&$b!=$key))
                            <option value="{{$b}}">{{__('lang.'.$bulk_status)}}</option>
                        @elseif($key==6&&$b!=6)
                            <option value="{{$b}}">{{__('lang.'.$bulk_status)}}</option>
                        @endif
                        @endif
                    @endforeach
                </select>
            </div>

            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                <a class="btn btn-danger btn-block" onclick="bulk_change_prospect_status({{$key}})" href="javascript:void(0)">@lang('lang.execute')</a>
            </div>
        </div>
    </div>
    <div class="table-responsive">

        <table class="table" id="example_{{$status}}" style="{{app()->getLocale()=='ar'?'direction:rtl;text-align:right;':'direction:ltr;text-align:left;'}}">
            <thead>
            <tr>
                <th>#</th>
                <th>@lang('lang.fullname')</th>
                <th>@lang('lang.mobile')</th>
                <th>@lang('lang.age')</th>
                <th>@lang('lang.country')</th>
                <th>@lang('lang.governorate')</th>
                <th>@lang('lang.city')</th>
                <th>@lang('lang.fb')</th>
                <th>@lang('lang.actions')</th>
            </tr>
            </thead>
            <tbody>
            @foreach($items as  $index=>$item)
                <tr class="odd">
                    <td><input type="checkbox" value="{{$item->id}}" class="form-control" name="selected[]"></td>
                    <td>{{$item->Follower->fullname}}
                    @if($key==4)
                        <br><strong class="text-danger">{{$item->new_user_id}}</strong>
                        @endif
                    </td>
                    <td>{{$item->Follower->mobile}}</td>
                    <td>{{$item->Follower->age}}</td>
                    <td>{{optional($item->Follower->Country)['name_'.app()->getLocale()] ?? optional($item->Follower->Country)->name_ar ?? '-'}}</td>
                    <td>{{optional($item->Follower->Governorate)->name ?? (app()->getLocale() == 'en' ? (optional($item->Follower->Governorate)->name_en ?: optional($item->Follower->Governorate)->name) : optional($item->Follower->Governorate)->name) ?? optional($item->Follower->City)->name_ar ?? '-'}}</td>
                    <td>{{optional($item->Follower->City)['name_'.app()->getLocale()] ?? optional($item->Follower->City)->name_ar ?? '-'}}</td>
                    <td><a target="_blank" class="btn-sm btn-info" href="{{$item->Follower->fb}}">@lang('lang.fb')</a>
                    </td>
                    <td>
                        <div class="dropdown btn-block">

                            <button class="btn-sm btn-block btn-primary dropdown-toggle"
                                    type="button"
                                    id="dropdownMenuButton"
                                    data-toggle="dropdown"
                                    aria-haspopup="true"
                                    aria-expanded="false">
                                @lang('lang.status')
                            </button>
                            <div class="dropdown-menu "
                                 aria-labelledby="dropdownMenuButton">
                                @foreach(FollowerStatuses as $i=>$followerStatus)

                                        @if(($key<6&&$i!=$key))
                                            <a class="dropdown-item"
                                               onclick="change_prospect_status('{{$item->id}}','{{$i}}')"
                                               href="javascript:void(0)">{{__('lang.'.$followerStatus)}}</a>
                                        @elseif($key==6&&$i!=6)
                                            <a class="dropdown-item"
                                               onclick="change_prospect_status('{{$item->id}}','{{$i}}')"
                                               href="javascript:void(0)">{{__('lang.'.$followerStatus)}}</a>
                                        @endif

                                @endforeach
                            </div>

                        </div>

                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
