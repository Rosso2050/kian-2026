@extends('layouts.system.master')
@section('title',__('lang.admin'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.admin')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{route('admin.employee.create')}}" class="btn btn-success text-white"><i
                        class="fa fa-plus-square"></i> @lang('lang.new')
            </a>
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <!-- /.row -->
            <div class="row">
                <div class="col-12">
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
            <div class="row">
                <div class="col-lg-12">
                    <div style="min-height: 300px;" class="table-responsive">
                        <table class="table table-bordered table-bordered  table-hover " id="example">
                            <thead>
                            <tr>
                                <th>@lang('lang.name') </th>
                                <th>@lang('lang.contact')</th>
                                <th>@lang('lang.Permissions')</th>
                                <th style="width: 10%">@lang('lang.actions')</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($users as $user)
                                <tr style="color: {{$user->nodes()->active()->count()>0?'green':'red'}}; {{$user->block==1?'background-color:crimson;color:white':''}}">

                                    <td>
                                        {{$user->fullname}}<br>
                                        <b class="text-info">{{$user->ref_id}}</b>
                                    </td>
                                    <td>
                                        <b class="text-dark">{{$user->mobile}}</b><br>
                                        <small>{{$user->email}}</small>
                                    </td>

                                    <td>
                                        @if($user->permissions->count()>0)
                                            @foreach($user->permissions as $perm)
                                                <strong>{{$perm->name}}</strong> -
                                            @endforeach
                                        @endif
                                    </td>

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

                                                <li role="presentation">
                                                    <a role="menuitem"
                                                       tabindex="-1"
                                                       target="_blank"
                                                       href="{{route('admin.employee.edit',$user->id)}}">
                                                        @lang('lang.edit')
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
                    @if($users->count() > 0)
                        <div class="box-footer">
                            {{$users->links()}}
                        </div>
                    @endif
                </div>


            </div>

        </div>
    </div>



@endsection

@section('scripts')

    @include('layouts.system.modals.partials.dt_script')

    <script>


    </script>



@endsection
