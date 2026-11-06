@extends('layouts.system.master')
@section('title', $pageTitle ?? __('lang.users'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{ $pageTitle ?? __('lang.users') }}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <!-- /.row -->
            <div class="row">
                <div class="col-12">
                    @if(!empty($isFreeActivatedPage))
                        <form method="get" action="{{ route('users_admin.transferred') }}">
                            <div class="row">
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('lang.fullname')</label>
                                        <input type="text" name="fullname" class="form-control"
                                               value="{{ request('fullname') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('lang.ref_id')</label>
                                        <input type="text" name="ref_id" class="form-control"
                                               value="{{ request('ref_id') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('lang.mobile')</label>
                                        <input type="text" name="mobile" class="form-control"
                                               value="{{ request('mobile') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('lang.national_id')</label>
                                        <input type="text" name="national_id" class="form-control"
                                               value="{{ request('national_id') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('lang.join_date') - @lang('lang.month')</label>
                                        <input type="month" name="join_month" class="form-control"
                                               value="{{ request('join_month') }}">
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('lang.contract_status')</label>
                                        <select name="contract_status" class="form-control">
                                            <option value="">@lang('lang.all')</option>
                                            @foreach(UserContractStatus as $contractStatusId => $contractStatusName)
                                                <option value="{{ $contractStatusId }}"
                                                    {{ (string) request('contract_status') === (string) $contractStatusId ? 'selected' : '' }}>
                                                    {{ __('lang.' . $contractStatusName) }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>@lang('lang.transferred_voice_recording')</label>
                                        <select name="voice_status" class="form-control">
                                            <option value="">@lang('lang.all')</option>
                                            <option value="recorded" {{ request('voice_status') === 'recorded' ? 'selected' : '' }}>
                                                @lang('lang.transferred_voice_recorded')
                                            </option>
                                            <option value="missing" {{ request('voice_status') === 'missing' ? 'selected' : '' }}>
                                                @lang('lang.transferred_voice_missing')
                                            </option>
                                        </select>
                                    </div>
                                </div>
                                <div class="col-md-2">
                                    <div class="form-group">
                                        <label>&nbsp;</label>
                                        <div>
                                            <button type="submit" class="btn btn-primary">
                                                <i class="fa fa-search"></i> @lang('lang.search')
                                            </button>
                                            <a href="{{ route('users_admin.transferred') }}"
                                               class="btn btn-secondary">
                                                @lang('lang.reset_filters')
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </form>
                    @else
                    <form action="">
                        <div class="form-group">
                            <label for="column">Column</label>
                            <select name="searchFields" id="column" class="form-control">
                                @foreach ($searchOptions as $value => $name)
                                    <option {{ $value
                                == populateFromRequest('searchFields') ? "selected" : "" }}
                                            value="{{ $value }}">{{$name}}</option>
                            @endforeach

                            <!--                                    <option value="fullname">Full Name</option>-->
                                <!--                                    <option value="national_id">National ID</option>-->
                                <!--                                    <option value="email">E-mail</option>-->
                                <!--                                    <option value="mobile">Mobile</option>-->
                                <!--                                    <option value="mobile">Referrer DOXID</option>-->
                            </select>
                        </div>
                        <div class="form-group">
                            <label for="query">Search</label>
                            <input type="text" name="search" id="query" class="form-control"
                                   value="{{populateFromRequest('search')}}" title=""
                            >
                        </div>
                        <div>
                            <button type="submit" class="btn btn-primary"><i class="fa fa-search"></i> Search
                            </button>
                        </div>
                    </form>
                    @endif
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div style="min-height: 300px;" class="table-responsive">
                        <table class="table table-bordered table-bordered  table-hover " id="example">
                            <thead>
                            <tr>
                                <th>Team / Ref ID</th>
                                <th>Name / NID</th>
                                <th>Gender / Mobile / Email</th>
                                <th>Active Nodes</th>
                                <th>Joined</th>
                                <th>Upline</th>
                                <th class="text-right" style="min-width: 7rem">Binary check</th>
                                @if(!empty($isFreeActivatedPage))
                                    <th style="min-width: 22rem">@lang('lang.contract_status')</th>
                                    <th style="min-width: 20rem">@lang('lang.transferred_voice_recording')</th>
                                @endif
                                <th style="width: 10%">actions</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($users as $user)
                                <tr style="color: {{$user->nodes()->active()->count()>0?'green':'red'}}; {{$user->block==1?'background-color:crimson;color:white':''}}">

                                    <th>
                                        <a style="float: left;" href="javascript:void(0)" onclick="user_alert_initial_popup({!! $user->id !!})" class="btn btn-danger {{!is_null($user->userAlert)?'text-dark':''}}">
                                            <i class="fa fa-bell"></i>
                                        </a>
                                        &nbsp;
                                        <b class="text-success">{{$user->team->title??'-'}}</b>
                                        <a style="float: right;" href="javascript:void(0)" onclick="notes_initial_popup('user',{!! $user->id !!},'{{\Illuminate\Support\Str::limit($user->fullname,25,'..').' ['.$user->ref_id.']'}}')" class="btn btn-primary">
                                            <i class="fa fa-edit"></i>
                                        </a>


                                        <br>{{$user->ref_id}}
                                    </th>
                                    <td>{{\Illuminate\Support\Str::limit($user->fullname,20,'..')}}<br><small>{{$user->national_id}}</small></td>
                                    <td>
                                        <b class="text-info">{{GENDERS[$user->gender][app()->getLocale()]??'-'}}</b><br>
                                        <b class="text-dark">{{$user->mobile}}</b><br>
                                        <small>{{$user->email}}</small>
                                        <br>
                                        {!! check_annual_renew_remaining($user) !!}
                                    </td>

                                    <td>{{$user->nodes()->active()->count()}}</td>

                                    <td>
                                        <small>{{$user->timestamp}}</small>
                                    </td>
                                    <td>{{$user->referrer->ref_id??''}}<br>{{\Illuminate\Support\Str::limit($user->referrer->fullname??'',15,'..')}}</td>

                                    @php
                                        $binaryCtx = get_user_binary_check_context($user);
                                        $maxCond = 0;
                                        foreach ($binaryCtx['tiers'] as $t) {
                                            $maxCond = max($maxCond, (float) $t['condition']);
                                        }
                                        $cv = (float) ($binaryCtx['total_cv_last_month'] ?? 0);
                                        $pct = $maxCond > 0 ? min(100, ($cv / $maxCond) * 100) : 0;
                                    @endphp
                                    <td class="text-right align-middle" style="min-width: 9.5rem;">
                                        <span class="badge badge-pill badge-info px-3 py-2" style="font-size:0.9rem;font-weight:600;">
                                            {{ format_binary_check_amount($binaryCtx['amount']) }}
                                        </span>
                                        <div class="text-muted small mt-1">@lang('lang.egp')</div>
                                        <div class="progress mt-2" style="height:6px;">
                                            <div class="progress-bar bg-info" role="progressbar" style="width: {{ $pct }}%"></div>
                                        </div>
                                        <div class="text-muted small mt-1">
                                            @if($binaryCtx['reason'] === 'custom_binary_promo')
                                                @lang('lang.custom_promo')
                                            @elseif($binaryCtx['reason'] === 'tier_by_last_month_cv')
                                                @lang('lang.station') {{ $binaryCtx['matched_station'] }}
                                            @elseif($binaryCtx['reason'] === 'new_member_binary_check')
                                                @lang('lang.new_member_binary_check')
                                            @elseif($binaryCtx['reason'] === 'default_check_amount')
                                                @lang('lang.default')
                                            @else
                                                @lang('lang.inactive_primary_node')
                                            @endif
                                        </div>
                                    </td>

                                    @if(!empty($isFreeActivatedPage))
                                        <td>
                                            @php
                                                $currentContractStatus = (int) ($user->contract_status ?? 0);
                                            @endphp
                                            <div class="mb-2">
                                                <span class="badge badge-primary">
                                                    {{ __('lang.' . (UserContractStatus[$currentContractStatus] ?? UserContractStatus[0])) }}
                                                </span>
                                            </div>
                                            <a class="btn btn-info btn-sm mb-2"
                                               target="_blank"
                                               href="{{ route('users_admin.transferred.contract', $user->id) }}">
                                                <i class="fa fa-print"></i> @lang('lang.Print')
                                            </a>
                                            @if($user->contract_file)
                                                <a class="btn btn-success btn-sm mb-2"
                                                   target="_blank"
                                                   href="{{ asset('contracts/' . $user->contract_file) }}">
                                                    <i class="fa fa-eye"></i>
                                                    @lang('lang.transferred_contract_file_view')
                                                </a>
                                            @else
                                                <div class="text-danger small mb-2">
                                                    @lang('lang.transferred_contract_file_required_hint')
                                                </div>
                                            @endif
                                            <form action="{{ route('users_admin.transferred.contract_file', $user->id) }}"
                                                  method="post"
                                                  enctype="multipart/form-data"
                                                  class="mb-2">
                                                @csrf
                                                <div class="input-group input-group-sm">
                                                    <input type="file"
                                                           name="contract_file"
                                                           class="form-control"
                                                           accept="image/jpeg,image/png"
                                                           required>
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-dark">
                                                            <i class="fa fa-upload"></i>
                                                            {{ $user->contract_file ? __('lang.transferred_contract_file_replace') : __('lang.transferred_contract_file_upload') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                            <select class="form-control form-control-sm"
                                                    onchange="if (this.value && confirm('{{ __('lang.transferred_contract_status_confirm') }}')) { window.location.href = this.value; } else { this.selectedIndex = 0; }">
                                                <option value="">@lang('lang.transferred_change_status')</option>
                                                @foreach(UserContractStatus as $contractStatusId => $contractStatusName)
                                                    @if((int) $contractStatusId !== $currentContractStatus)
                                                        <option
                                                            value="{{ route('users_admin.transferred.contract_status', [$user->id, $contractStatusId]) }}"
                                                            {{ (int) $contractStatusId === 2 && empty($user->contract_file) ? 'disabled' : '' }}>
                                                            {{ __('lang.' . $contractStatusName) }}
                                                            @if((int) $contractStatusId === 2 && empty($user->contract_file))
                                                                - @lang('lang.transferred_contract_file_required_short')
                                                            @endif
                                                        </option>
                                                    @endif
                                                @endforeach
                                            </select>
                                        </td>
                                        <td>
                                            <div class="mb-2">
                                                @if($user->voiceRecording)
                                                    <span class="badge badge-success">@lang('lang.transferred_voice_recorded')</span>
                                                    <button type="button"
                                                            onclick="playVoice('{{ asset('uploads/voice_recordings/' . $user->voiceRecording->file_path) }}')"
                                                            class="btn btn-success btn-sm">
                                                        <i class="fa fa-play"></i> @lang('lang.transferred_voice_play')
                                                    </button>
                                                @else
                                                    <span class="badge badge-warning">@lang('lang.transferred_voice_missing')</span>
                                                @endif
                                            </div>
                                            <form action="{{ route('users_admin.transferred.voice', $user->id) }}"
                                                  method="post"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                <div class="input-group input-group-sm">
                                                    <input type="file"
                                                           name="recording"
                                                           class="form-control"
                                                           accept="audio/*,video/webm"
                                                           required>
                                                    <div class="input-group-append">
                                                        <button type="submit" class="btn btn-success">
                                                            <i class="fa fa-upload"></i>
                                                            {{ $user->voiceRecording ? __('lang.transferred_voice_replace') : __('lang.transferred_voice_upload') }}
                                                        </button>
                                                    </div>
                                                </div>
                                            </form>
                                        </td>
                                    @endif

                                    <td>
                                        <div class="dropdown">
                                            <button class="btn btn-primary dropdown-toggle"
                                                    type="button"
                                                    id="dropdownMenu1"
                                                    data-toggle="dropdown">
                                                <i class="fa fa-cog"></i>
                                                @lang('lang.actions')
                                            </button>
                                            <ul class="dropdown-menu dropdown-menu-right"
                                                role="menu"
                                                aria-labelledby="dropdownMenu1">
                                                @if((int) auth()->id() === 1)
                                                    <li role="presentation">
                                                        <a role="menuitem"
                                                           tabindex="-1"
                                                           href="{{ route('users_admin.custom_binary_promo.create', $user->id) }}">
                                                            Custom binary promo
                                                        </a>
                                                    </li>
                                                    <li role="separator" class="divider"></li>
                                                @endif
                                                @if($user->ref_id)
                                                <li role="presentation">
                                                    <a role="menuitem"
                                                       tabindex="-1"
                                                       target="_blank"
                                                       href="{{route('users_admin.show',$user->ref_id)}}">
                                                        User Admin
                                                    </a>
                                                </li>

                                                <li role="presentation">
                                                    <a role="menuitem"
                                                       tabindex="-1"
                                                       target="_blank"
                                                       href="{{route('users_admin.profile',$user->id)}}">
                                                        @lang('lang.profile')
                                                    </a>
                                                </li>

                                                <li role="presentation">
                                                    <a role="menuitem"
                                                       tabindex="-1"
                                                       href="{{route('users_admin.fix_cv',$user->id)}}">
                                                        @lang('lang.FIX_CV')
                                                    </a>
                                                </li>

                                                <li role="presentation">
                                                    @if($user->block==0)
                                                        <a role="menuitem"
                                                           tabindex="-1"
                                                           class="text-danger"
                                                           onclick="return confirm('Confirm ?')"
                                                           href="{{route('users_admin.block',[$user->id,1])}}" >
                                                            @lang('lang.Block')
                                                        </a>
                                                    @else
                                                        <a role="menuitem"
                                                           tabindex="-1"
                                                           class="text-success"
                                                           onclick="return confirm('Confirm ?')"
                                                           href="{{route('users_admin.block',[$user->id,0])}}" >
                                                            @lang('lang.Unblock')
                                                        </a>

                                                    @endif
                                                </li>
                                                <li role="separator" class="divider"></li>
                                                <li role="presentation">
                                                    <a role="menuitem"
                                                       tabindex="-1"
                                                       onclick="give_bounce_draw({{$user->id}})"
                                                       href="javascript:void(0);">
                                                        @lang('lang.give_Bonus')
                                                    </a>
                                                </li>
                                                <li role="presentation">
                                                    <a role="menuitem"
                                                       tabindex="-1"
                                                       onclick="give_virtual_check_draw({{$user->id}})"
                                                       href="javascript:void(0);">
                                                        @lang('lang.give_virtual_check')
                                                    </a>
                                                </li>
                                                <li role="presentation">
                                                    <a role="menuitem"
                                                       tabindex="-1"
                                                       onclick="give_pc_draw({{$user->id}})"
                                                       href="javascript:void(0);">
                                                        @lang('lang.send_pc')
                                                    </a>
                                                </li>
                                                <li role="separator" class="divider"></li>
                                                @php
                                                    // Check if user has paid for packages (orders with transactionTo.type == 3)
                                                    $hasPaidPackages = $user->orders()
                                                        ->whereHas('transactionTo', function($query) {
                                                            $query->where('type', 3);
                                                        })
                                                        ->where('status', '!=', 'pending')
                                                        ->exists();
                                                @endphp
                                                @if($hasPaidPackages)
                                                    <li role="presentation">
                                                        <a role="menuitem"
                                                           tabindex="-1"
                                                           href="{{ route('users_admin.affected_uplines', $user->id) }}"
                                                           class="text-info">
                                                            <i class="fa fa-users"></i> Affected Uplines
                                                        </a>
                                                    </li>
                                                    <li role="separator" class="divider"></li>
                                                @endif
                                                @if(empty($isFreeActivatedPage) && $user->nodes->count()<15)
                                                    <li>
                                                        <a onclick="admin_node_activate({{$user->id}})"
                                                           href="javascript:void(0)">
                                                            FREE Activate
                                                        </a>
                                                    </li>
                                                @endif

                                                @endif

                                            </ul>
                                        </div>
                                        {{--<a title=" User Admin" class="btn btn-warning"--}}
                                           {{--target="_blank"--}}
                                           {{--href="{{route('users_admin.show',$user->ref_id)}}">--}}
                                           {{--<i class="fa fa-eye"></i>--}}
                                        {{--</a> &nbsp;--}}
                                        {{--<a title="@lang('lang.profile')" class="btn-sm btn-success"--}}
                                           {{--target="_blank"--}}
                                           {{--href="{{route('users_admin.profile',$user->id)}}">--}}
                                            {{--<i class="fa fa-user"></i>--}}
                                        {{--</a> &nbsp;--}}
                                        {{--<a title="@lang('lang.FIX_CV')" class="btn-sm btn-dark"--}}
                                           {{--href="{{route('users_admin.fix_cv',$user->id)}}">--}}
                                            {{--<i class="ti-settings"></i>--}}
                                        {{--</a>--}}
                                        {{--<br>--}}
                                        {{--<a title="@lang('lang.give_Bonus')" class="btn btn-skype"--}}
                                           {{--onclick="give_bounce_draw({{$user->id}})"--}}
                                           {{--href="javascript:void(0);">--}}
                                            {{--<i class="fa fa-gift"></i>--}}
                                        {{--</a> &nbsp;--}}
                                        {{--<a title="@lang('lang.give_virtual_check')" class="btn btn-danger"--}}
                                           {{--onclick="give_virtual_check_draw({{$user->id}})"--}}
                                           {{--href="javascript:void(0);">--}}
                                            {{--<i class="fa fa-gift"></i>--}}
                                        {{--</a> &nbsp;--}}
                                        {{--@if($user->nodes->count()<15)--}}
                                                {{--<a title="FREE Activate تفعيل مجانى" class="btn btn-success"--}}
                                                   {{--onclick="admin_node_activate({{$user->id}})"--}}
                                                   {{--href="javascript:void(0)">--}}
                                                    {{--<i class="fa fa-gift"></i>--}}
                                                {{--</a> &nbsp;--}}
                                        {{--@endif--}}
                                        {{--<a  title="@lang('lang.send_pc')" class="btn btn-success"--}}
                                           {{--onclick="give_pc_draw({{$user->id}})"--}}
                                           {{--href="javascript:void(0);">--}}
                                            {{--<i class="fa fa-gift"></i>--}}
                                        {{--</a>--}}
                                        {{--@if($user->block==0)--}}
                                            {{--<a title="Block" class="btn-sm btn-danger"--}}
                                               {{--target="_blank"--}}

                                               {{--href="#">--}}
                                                {{--<i class="fa fa-minus-square"></i>--}}
                                            {{--</a> &nbsp;--}}
                                        {{--@else--}}
                                            {{--<a title="Unblock" class="btn-sm btn-info"--}}
                                               {{--target="_blank"--}}
                                               {{--href="#">--}}

                                            {{--</a> &nbsp;--}}

                                        {{--@endif--}}

                                        @if(empty($isFreeActivatedPage) && $user->voiceRecording)
                                            <a href="javascript:void(0)" onclick="playVoice('{{asset('uploads/voice_recordings/'.$user->voiceRecording->file_path)}}')" class="btn btn-success btn-circle" title="Play Voice Recording"><i class="fa fa-microphone"></i></a>
                                        @endif
                                    </td>
                                </tr>
                            @endforeach
                            </tbody>
                        </table>
                    </div>
                    @if($users->count() > 0)
                        <div class="box-footer">
                            {{$users->links()}}
                        </div>
                    @endif
                </div>


            </div>

        </div>
    </div>

    <!-- Audio Modal -->
    <div class="modal fade" id="audioModal" tabindex="-1" role="dialog" aria-labelledby="audioModalLabel" aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="audioModalLabel">Voice Recording</h5>
                    <button type="button" class="close" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center">
                    <audio id="audioPlayer" controls class="w-100"></audio>
                </div>
            </div>
        </div>
    </div>

    <script>
        function playVoice(url) {
            var audio = document.getElementById('audioPlayer');
            audio.src = url;
            $('#audioModal').modal('show');
            audio.play();
        }

        $('#audioModal').on('hidden.bs.modal', function () {
            var audio = document.getElementById('audioPlayer');
            audio.pause();
            audio.currentTime = 0;
        });
    </script>
@endsection

@section('scripts')

    @include('layouts.system.modals.partials.dt_script')

    <script>


    </script>



@endsection
