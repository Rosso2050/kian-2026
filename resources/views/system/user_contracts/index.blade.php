@extends('layouts.system.master')
@section('title',__('lang.contract'))
@section('styles')
    <style>
        .scb-button-md {
            padding: 0.5rem 0.5rem;
            font-size: 1.25rem;
            border-radius: 7px;
        }
    </style>
@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.contract') [{{__('lang.'.UserContractStatus[$status])}}]</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.contract') [{{$data->total()}}]</h4>
        </div>
        <div class="card-body">
            @include('layouts.system.alert')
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
                            <button type="submit" class="btn btn-primary"><i
                                        class="fa fa-search"></i> @lang('lang.search')
                            </button>
                        </div>
                    </form>
                </div>
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <div class="table-responsive">
                        <table class="table table-bordered  table-bordered  " id="example">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('lang.user')</th>
                                <th>@lang('lang.mobile')</th>
                                <th>@lang('lang.date')</th>
                                <th>@lang('lang.file')</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as  $index=>$item)
                                <tr class="odd">
                                    <td>
                                        <a target="_blank" id="scb-whatsapp-button"
                                           href="https://api.whatsapp.com/send/?phone=+2{{$item->mobile}}&amp;text=عزيزى عميل شركة كيان&amp;type=phone_number&amp;app_absent=0"
                                           title="WhatsApp" rel="external">
                                            <img src="{{asset('WhatsApp_icon.png')}}" style="width: 25px">
                                        </a>
                                        <a href="javascript:void(0)"
                                           onclick="notes_initial_popup('contract',{!! $item->id !!},'{{\Illuminate\Support\Str::limit($item->fullname,25,'..').' ['.$item->ref_id.']'}}')"
                                           class="btn btn-primary">
                                            <i class="fa fa-edit"></i>
                                        </a>
                                    </td>
                                    <td><a target="_blank"
                                           href="{{route('users_admin.show',$item->ref_id)}}">
                                            {{\Illuminate\Support\Str::limit($item->fullname,25,'..').' ['.$item->ref_id.']'}}
                                        </a>
                                        <a style="font-size: 22px" class="pull-right text-info"
                                           href="{{route('admin.contracts.contract',$item->id)}}" target="_blank"><i
                                                    class="fa fa-print"></i> </a>
                                    </td>
                                    <td>{{$item->mobile}}</td>
                                    <td>{{$item->created_at}}</td>
                                    <td>
                                        @if(!is_null($item->contract_file))
                                            <a class="text-info" href="{{asset('contracts/'.$item->contract_file)}}"
                                               target="_blank"><i
                                                        class="fa fa-eye"></i> </a>
                                        @else
                                            <form action="{{route('admin.contracts.file')}}" method="post"
                                                  enctype="multipart/form-data">
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{$item->id}}">
                                                <div class="form-group" style="display: flex;">
                                                    <input style="width: 50%;" type="file" name="file">
                                                    <button class="btn-sm btn-dark"
                                                            type="submit">@lang('lang.save')</button>
                                                </div>

                                                <div class="row">
                                                    <div class="col-9">

                                                    </div>
                                                    <div class="col-3">

                                                    </div>
                                                </div>


                                            </form>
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
                                                @if($item->contract_status!=0)
                                                    <li role="presentation">
                                                        <a onclick="confirm_action(this,'تأكيد confirm','{{route('admin.contracts.status',[$item->id,0])}}')"
                                                           href="javascript:void(0)">
                                                            @lang('lang.New')
                                                        </a>
                                                    </li>
                                                @endif
                                                @if($item->contract_status!=1)
                                                    <li role="presentation">
                                                        <a onclick="confirm_action(this,'تأكيد confirm','{{route('admin.contracts.status',[$item->id,1])}}')"
                                                           href="javascript:void(0)">
                                                            @lang('lang.Print')
                                                        </a>
                                                    </li>
                                                @endif
                                                
                                                <li role="presentation">
                                                    <a onclick="confirm_action(this,'تأكيد confirm','{{route('admin.contracts.status',[$item->id,7])}}')"
                                                       href="javascript:void(0)">
                                                        @lang('lang.withOut_Confession')
                                                    </a>
                                                </li>
                                            </ul>
                                        </div>
                                        {{--@if($item->file)--}}
                                        {{--<img src="{{url('contracts/'.$item->file)}}"--}}
                                        {{--style="width: 50px"--}}
                                        {{--onclick="enlarge_img('{{url('contracts/'.$item->file)}}')">--}}
                                        {{--@else--}}
                                        {{--<form action="{{route('admin.contracts.file')}}"--}}
                                        {{--method="post" enctype="multipart/form-data">--}}
                                        {{--@csrf--}}
                                        {{--<input type="hidden" name="id"--}}
                                        {{--value="{{$item->id}}">--}}
                                        {{--<small for="file{{$item->id}}">@lang('lang.photo')</small>--}}
                                        {{--<input type="file" name="file" style="width: 10vw;">--}}

                                        {{--<input class="btn-sm btn-primary" type="submit">--}}
                                        {{--</form>--}}
                                        {{--@endif--}}
                                    </td>


                                </tr>
                            @endforeach
                            </tbody>
                        </table>

                    </div>

                    <div class="box-footer">
                        {{$data->links()}}
                    </div>

                </div>
                <!-- /.panel-body -->

                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>

@endsection
@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            hide_menu();
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                "pageLength": 100,
                "bSort": false,
            });
            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
