@extends('layouts.system.master')
@section('title','Services List')
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">
@endsection
@section('content')
    @include('system.ins_policies.partials.update_cost_import_excel')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">Services ({{$policy->title}})</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">

        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h3>New Service</h3>
        </div>
        <div class="card-body">
            <div class="row">
                &nbsp;
            </div>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        @include('layouts.system.alert')
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <form role="form" method="post" action="{{url('ins_policies/service/store')}}"
                                          enctype="multipart/form-data" id="myform">
                                        {{csrf_field()}}
                                        <input type="hidden" name="policy_id" id="policy_id" value="{{$policy->id}}">
                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label> Service Type <i class="fa fa-asterisk"
                                                                        style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <select name="type_id" id="type_id" class="form-control" required>
                                                    <option value="">Choose</option>
                                                    @foreach(service_types() as $service_type)
                                                        <option
                                                            value="{{$service_type->id}}">{{$service_type->title}}</option>
                                                    @endforeach
                                                </select>
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Code <i class="fa fa-asterisk"
                                                                    style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="text" value="{{old('code')}}" placeholder="Service Code"
                                                       name="code" id="code" class="form-control">
                                            </div>
                                        </div>

                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Name <i class="fa fa-asterisk"
                                                                    style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input required type="text" value="{{old('title')}}"
                                                       placeholder="Service Name "
                                                       name="title" id="title" class="form-control">
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Price <i class="fa fa-asterisk"
                                                                     style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="number"  min="0"  step="0.01" placeholder="Service Price" required
                                                       value="{{old('price')}}" name="price"
                                                       id="price" class="form-control">
                                            </div>
                                        </div>
                                        <div class="form-group row">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service VAT <i class="fa fa-asterisk"
                                                                   style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>

                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="number"  min="0" placeholder="Service VAT " required
                                                       value="{{old('vat')}}" name="vat" id="vat"
                                                       class="form-control">
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    Service Discount <i class="fa fa-asterisk"
                                                                        style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>

                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input type="number" min="0" placeholder="Service Discount" required
                                                       value="{{old('discount')}}" name="discount" id="discount"
                                                       class="form-control">
                                            </div>
                                        </div>

                                        <div class="row form-group">

                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    @lang('lang.Global_Code')<i class="fa fa-asterisk"
                                                                    style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input required type="text" value="{{old('global_code')}}"
                                                       placeholder="@lang('lang.Global_Code') "
                                                       name="global_code" id="global_code" class="form-control">
                                            </div>
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 "><label
                                                    for="pre_approval">@lang('lang.Preapproval')</label></div>
                                            <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                                                <input value="1" type="checkbox" name="pre_approval" id="pre_approval"
                                                       class="form-control"
                                                       style="width: 20px !important;    margin-top: -5px;">
                                            </div>


                                        </div>
                                        <div class="row form-group">
                                            <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                                <label>
                                                    @lang('lang.Service_Cost') <i class="fa fa-asterisk"
                                                                    style="color: red; font-size: 8px"></i>
                                                </label>
                                            </div>
                                            <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 ">
                                                <input required  type="number" min="0" value="{{old('cost')}}"
                                                       placeholder="Service Cost "
                                                       name="cost" id="cost" class="form-control">
                                            </div>
                                        </div>
                                        <button type="submit" class="btn btn-block btn-primary">Create</button>
                                    </form>
                                </div>
                                <!-- /.col-lg-6 (nested) -->

                            </div>
                            <!-- /.row (nested) -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h3>Services List ({{$policy->title}}) <a  title="Update Cost Services Sheet " onclick="update_cost_services_excel_import_modal()" class="btn btn-primary text-white" >
                    Update Cost <i class="fa fa-cloud-upload-alt"></i>
                </a></h3>
        </div>
        <div class="card-body">
            @include('layouts.system.alert')
            <form method="get" enctype="multipart/form-data">
                {{csrf_field()}}

                <div class="row form-group">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <label>Service Name Or Code</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <input type="text" name="service_search" id="service_search" value="{{$service_search}}"
                               class="form-control" autocomplete="off">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <label>Category</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                        <select class="form-control" name="service_category" id="service_category">
                            <option value=""> --All--</option>
                            @foreach(\App\ServiceType::all() as $serviceType)
                                <option
                                    {{!is_null($service_category)?($service_category==$serviceType->id?'selected':''):''}} value="{{$serviceType->id}}">{{$serviceType->title}}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                        <button type="submit" class="btn btn-primary "><i class="fa fa-search"></i></button>
                    </div>
                    @if(!is_null($service_category) || !is_null($service_search))
                        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12 ">
                            <a href="{{\Illuminate\Support\Facades\Request::url()}}" class="btn btn-danger " title="Cancel Search"><i
                                    class="fa fa-minus-square"></i></a>
                        </div>

                    @endif
                </div>

            </form>
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">
                    <div class="panel panel-default">
                        <div class="panel-body">
                            <div class="row">
                                <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                                    <div class="panel-body">
                                        <div class="table-responsive">
                                            <table class="table" id="example">
                                                <thead>
                                                <tr>
                                                    <th>ID</th>
                                                    <th>Service Type</th>
                                                    <th>Service Code</th>
                                                    <th>Service Name</th>
                                                    <th>Cost</th>
                                                    <th>Service Price</th>
                                                    <th>Service VAT</th>
                                                    <th>Service Discount</th>
                                                    <th>Pre Approval</th>
                                                    <th>Actions</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($services as  $index=>$service)
                                                    <tr class="odd">
                                                        <td>{{$service->id}}</td>
                                                        <td><strong class="text-info">{{$service->ServiceType->title}}</strong></td>
                                                        <td>{{$service->code}}</td>
                                                        <td>{{$service->title}}</td>
                                                        <td>{{$service->cost}}</td>
                                                        <td>{{$service->price}}</td>
                                                        <td>{{$service->vat}}</td>
                                                        <td>{{$service->discount}}</td>
                                                        <td>{{$service->pre_approval==1?'Yes':'No'}}</td>
                                                        <td>
                                                            <a class="btn btn-success" title="Edit Policy"
                                                               href="{{url('services/edit/'.$service->id)}}">
                                                                <i class="fa fa-edit blue"></i>
                                                            </a>
                                                            <a style="cursor: pointer" title="Change Status"
                                                               onclick="confirm_action(this, 'Are You sure about this Action..','{{url('services/status/'.$service->id)}}')">
                                                                <img
                                                                    src="{{url('assets/images/'.$service->status.'.png')}}"
                                                                    width="50px" height="50px">
                                                            </a>
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
{{--                                            <nav aria-label="Page navigation example">--}}
{{--                                                {{ $services->links() }}--}}
{{--                                            </nav>--}}
                                        </div>
                                        <!-- /.table-responsive -->
                                    </div>
                                </div>
                                <!-- /.col-lg-6 (nested) -->

                            </div>
                            <!-- /.row (nested) -->
                        </div>
                        <!-- /.panel-body -->
                    </div>
                    <!-- /.panel -->
                </div>
                <!-- /.col-lg-12 -->
            </div>
        </div>
    </div>


@endsection
@section('scripts')
    @include('layouts.dt_script')
    <script>
        $(document).ready(function () {

            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
