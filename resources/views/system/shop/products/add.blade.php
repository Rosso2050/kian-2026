@extends('layouts.system.master')
@section('title', __('lang.products').' | '.__('lang.Add_New'))
@section('styles')

    <link
            href="{{url('system')}}/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
            type="text/css" rel="stylesheet">

@endsection
@section('content')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{__('lang.products').' | '.__('lang.Add_New')}}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">

            </div>
        </div>
    </div>
    @include('layouts.system.alert')
    <form role="form" method="post" action="{{route('admin.products.store')}}"
          enctype="multipart/form-data" id="myform">
        {{csrf_field()}}
        <div class="card">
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


                                {!! BuildFields('product_name',old(__('website.product_name')),'text',null,['required'=>'required']) !!}
                                {!! BuildFields('product_desc',old(__('website.product_desc')),'textarea',null,['required'=>'required']) !!}

                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_type')}} <i class="fa fa-asterisk"
                                                                               style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <select id="product_type" name="product_type" class="form-control">
                                            <option value="">--</option>
                                            @foreach(ProductTypes as $i=>$item)
                                                <option {{$i==0?'selected':''}} value="{{$i}}">{{$item}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_code')}}</label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="text" maxlength="50" required class="form-control"
                                               name="product_code"
                                               id="product_code">
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 text-center">
                                        <input value="1" name="new" id="new" type="checkbox">
                                        <label for="new" style="vertical-align: middle"> {{__('lang.new')}} </label>&nbsp;
                                        &nbsp; &nbsp;
                                        <input value="1" name="sale" id="sale" type="checkbox">
                                        <label for="sale"
                                               style="vertical-align: middle"> {{__('lang.on_sale')}} </label>&nbsp;
                                        &nbsp; &nbsp;
                                        <input value="1" name="hide" id="hide" type="checkbox">
                                        <label for="hide" style="vertical-align: middle"> {{__('lang.hide')}} </label>
                                        <br>


                                        &nbsp; &nbsp;
                                        <input value="1" name="has_medical_card" id="has_medical_card" type="checkbox">
                                        <label for="has_medical_card" style="vertical-align: middle"> {{__('lang.has_medical_card')}} </label>
                                    </div>
                                </div>


                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_cost')}}</label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="number" min="0" class="form-control" name="product_cost"
                                               id="product_cost">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_price_discounted')}} <i class="fa fa-asterisk"
                                                                                           style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="number" min="0" class="form-control"
                                               name="product_price_discounted"
                                               id="product_price_discounted">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_price')}} <i class="fa fa-asterisk"
                                                                                style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input style="border: 1px solid green" type="number" min="1" required
                                               class="form-control " name="product_price" id="product_price">
                                    </div>
                                </div>
                                <div class="form-group row">


                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.category')}} <i class="fa fa-asterisk"
                                                                           style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <select id="product_cat" name="product_cat" class="form-control">
                                            <option value=""> --</option>
                                            @foreach(\App\Entities\Category::where('status',1)->get(['id','name']) as $item)
                                                <option value="{{$item->id}}">{{getDataOfLang($item->name)}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.cv_amount')}} <i class="fa fa-asterisk"
                                                                            style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="number" value="0" min="0" step="0.25" max="1000" class="form-control"
                                               name="product_bv" id="product_bv">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.dc')}} </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="number" class="form-control"
                                               name="product_cashback" id="product_cashback">
                                    </div>

                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12">
                                        <input value="1" name="has_medical_card" id="has_medical_card" type="checkbox">
                                        <label for="new" style="vertical-align: middle"> {{__('lang.has_medical_card')}} </label>&nbsp;
                                        &nbsp; &nbsp;

                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label for="has_course"
                                               style="vertical-align: middle"> {{__('lang.has_course')}} </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input class="form-control" value="1" name="has_course" id="has_course"
                                               type="number" min="0" max="3">
                                    </div>
                                </div>
                                <div class="form-group row" id="recorded_courses_area" style="display:none;">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label for="number_of_selective_recorded_courses"
                                               style="vertical-align: middle"> {{__('lang.number_of_selective_recorded_courses')}} </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input class="form-control" value="0" name="number_of_selective_recorded_courses" id="number_of_selective_recorded_courses"
                                               type="number" min="0">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.recorded_courses')}}</label>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                                        <select style="width: 100%" multiple class="form-control" id="recorded_courses_select" name="package_recorded_courses[]">
                                            @foreach(\App\Entities\RecordedCourse::where('status',1)->get(['id','title']) as $rc)
                                                <option value="{{$rc->id}}">{{getDataOfLang($rc->title)}}</option>
                                            @endforeach
                                        </select>
                                        <small class="text-muted">{{__('lang.recorded_courses')}} attached directly to package</small>
                                    </div>
                                </div>

                                <hr>


                                @include('system.shop.products.tables.pc_dist')
                                @include('system.shop.products.tables.product_dist')
                                <button type="submit" class="btn btn-primary">
                                    {{__('lang.save')}}
                                </button>
                                <button onclick="$('#myform')[0].reset()" type="reset" class="btn btn-warning">
                                    {{__('lang.cancel')}}
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </form>
    <!-- /.row -->

@endsection
@section('scripts')

    <script src="{{url('system')}}/assets/node_modules/moment/moment.js"></script>

    <script
            src="{{url('system')}}/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/classic/ckeditor.js"></script>

    <script>
        CKEDITOR.editorConfig = function( config ) {
            config.versionCheck = false;
        };
        CKEDITOR.replace('product_desc_en');
        CKEDITOR.replace('product_desc_ar');
        $('#pc_dist_category_id').select2();
        $('#product_type').select2();
        $('#product_cat').select2();
        $(document).ready(function () {
            $('#pc_dist_category_id').select2();
            $('#product_dist_product_id').select2();
            $('#recorded_courses_select').select2();
            function togglePackageAreas() {
                var t = $('#product_type').val();
                if (t == 1) {
                    $('#product_dist_area').hide();
                    $('#pc_dist_area').show();
                    $('#recorded_courses_area').show();
                } else if (t == 2) {
                    $('#product_dist_area').show();
                    $('#pc_dist_area').hide();
                    $('#recorded_courses_area').show();
                } else {
                    $('#pc_dist_area').hide();
                    $('#product_dist_area').hide();
                    $('#recorded_courses_area').hide();
                }
            }
            $('#product_type').on('change', togglePackageAreas);
            togglePackageAreas();
            // $("#dob").bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     time: false,
            //     date: true
            // });
            // $("#insurance_expire_at").bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     time: false,
            //     date: true
            // });
            // $("#passport_expire_at").bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     time: false,
            //     date: true
            // });
            // $("#proof_expire_at").bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     time: false,
            //     date: true
            // });
            // $('#dob').datepicker({ format:'dd-mm-yyyy', minDate: new Date() });
            // $('#dob').bootstrapMaterialDatePicker({
            //     format: 'YYYY-MM-DD',
            //     time: false,
            //     date: true,
            //     maxDate: new Date()
            // });
            // $("#insurance_company_id").select2({placeholder: 'Select One'});
            // $("#insurance_policy_id").select2({placeholder: 'Select One Or More'});
            // $("#nationality_id").select2({placeholder: 'Select One'});
            // $("#position_id").select2({placeholder: 'Select One'});
            // $("#class_id").select2({placeholder: 'Select One'});
            // $("#nationality_id").select2({placeholder: 'Select One'});
            // $('#AttachDT').DataTable({
            //
            //     "paging": false,
            //     "responsive": true,
            //     "ordering": false,
            //     "info": false,
            //     "searching": false
            // });
        });


        function select_change(country_input, city_input, url) {
            if ($(country_input).val() !== "") {
                $(city_input).empty();
                $.ajax({
                    url: url + $(country_input).val(),
                    type: 'get',
                    dataType: 'json',
                    success: function (response) {
                        console.log(response);
                        var out = '';
                        for (var i = 0; i < response.length; i++) {
                            out += '<option value="' + response[i]['id'] + '">' + response[i]['name_{{app()->getLocale()}}'] + ' </option>'
                        }
                        $(city_input).html(out);
                        $(city_input).change();
                    }
                });
            } else {
                $(city_input).empty();
            }
        }
    </script>

@endsection
