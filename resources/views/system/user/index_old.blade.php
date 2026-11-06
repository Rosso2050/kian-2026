@extends('layouts.system.master')
@section('title', __('lang.users'))


@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.messages')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        <div class="card-body">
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

        </div>
    </div>

    <div class="box box-solid">
        <div class="box-header">
            <h3 class="box-title">Users ({{$users->total()}})</h3>
        </div>
        <div class="box-body">
            <div class="table-responsive" style="padding-bottom: 400px">
                <table class="table table-bordered table-hover table-striped table-bordered "
                       data-scroll-x="true"
                       data-scroll-y="false"
                       data-ordering="false"
                       data-searching="false"
                       data-paging="false"
                       data-info="false"
                       width="100%"
                       cellspacing="0">
                    <thead>
                    <tr>
                        <th>ID</th>
                        <th>Ref ID</th>
                        <th>OLDID</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Gender</th>
                        <th>Phone</th>
                        <th>Team</th>
                        <th>Active Nodes</th>
                        <th>National ID</th>
                        <th>Joined</th>
                        <th>Last Login</th>
                        <th></th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($users as $user)
                        <tr>
                            <td>{{$user->id}}</td>
                            <th>{{$user->ref_id}}</th>
                            <td>{{$user->old? $user->old->ref_id: '-'}}</td>
                            <td>{{$user->fullname}}</td>
                            <td>{{$user->email}}</td>
                            <td>{{$user->gender==1?'M':'F'}}</td>
                            <td>{{$user->mobile}}</td>
                            <td>{{teamName($user->team_id)}}</td>
                            <td>{{$user->nodes()->active()->count()}}</td>
                            <td>{{$user->national_id}}</td>
                            <td>@datetime($user->timestamp)</td>
                            <td>
                                -
                                {{--@if($user->lastLogin)--}}
                                {{--@datetime($user->lastLogin->timestamp)--}}
                                {{--@else--}}
                                {{-----}}
                                {{--@endif--}}
                            </td>
                            <td>
                                <div class="dropdown">
                                    <button class="btn btn-default dropdown-toggle" type="button"
                                            id="dropdownMenu1"
                                            data-toggle="dropdown">
                                        <i class="fa fa-cog"></i>
                                        <span class="caret"></span>
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-right"
                                        role="menu"
                                        aria-labelledby="dropdownMenu1">

                                        <li role="presentation">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="/admin-showdata.php?ref_id={{$user->ref_id}}">
                                                Quick Admin
                                            </a>
                                        </li>

                                        <li role="presentation" class="">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="{{route('users_admin.show', ['ref_id'=>$user->ref_id])}}">
                                                Summary
                                            </a>
                                        </li>

                                        <li role="presentation" class="disabled">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="#">
                                                Auth & Profile
                                            </a>
                                        </li>

                                        <li role="presentation" class="disabled">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="#">
                                                Transactions
                                            </a>
                                        </li>

                                        <li role="presentation" class="disabled">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="#">
                                                Commission
                                            </a>
                                        </li>

                                        <li role="presentation" class="disabled">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="#">
                                                Nodes &amp; Network
                                            </a>
                                        </li>

                                        <li role="presentation">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="{{route('super_admin.user.permissions', ['id'=>$user->id])}}">
                                                Permissions
                                            </a>
                                        </li>

                                        <li role="presentation" class="disabled">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="#">
                                                Logs
                                            </a>
                                        </li>

                                        <li role="separator" class="divider"></li>

                                        <li role="presentation" class="disabled">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="#">
                                                Reset Password
                                            </a>
                                        </li>

                                        <li role="presentation" class="disabled">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               href="#">
                                                Reset PIN
                                            </a>
                                        </li>

                                        <li role="presentation" class="disabled">
                                            <a role="menuitem"
                                               tabindex="-1"
                                               target="_blank"
                                               class="text-danger"
                                               href="#">
                                                Block
                                            </a>
                                        </li>

                                    </ul>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>

            </div>

        </div>
    </div>




    <style>
        .dropdown-menu-right {
            right: 0;
            left: auto;
        }

        .table-scroll-y {
            overflow-x: scroll;
            overflow-y: visible !important;
        }
    </style>
@endsection