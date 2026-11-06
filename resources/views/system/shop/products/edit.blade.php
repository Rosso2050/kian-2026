@extends('layouts.system.master')
@section('title', __('lang.products').' | '.__('lang.edit'))
@section('styles')

    <link
        href="{{url('system')}}/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
        type="text/css" rel="stylesheet">

@endsection
@section('content')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{__('lang.products').' | '.__('lang.edit')}}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">
                <a href="{{ route('admin.regional_pricing.index', ['search' => $product->product_code ?: $product->product_name]) }}" class="btn btn-info text-white">
                    <i class="fa fa-globe mr-1"></i> تسعير وعمولات الدول لهذا المنتج
                </a>
            </div>
        </div>
    </div>
    @include('layouts.system.alert')
    <form role="form" method="post" action="{{route('admin.products.update')}}"
          enctype="multipart/form-data" id="myform">
        {{csrf_field()}}
        <input type="hidden" name="id" value="{{$product->id}}">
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

                                {!! BuildFields('product_name',null,'text',$product->product_name,['required'=>'required']) !!}
                                {!! BuildFields('product_desc',null,'textarea',$product->product_desc,['required'=>'required']) !!}

                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_type')}} <i class="fa fa-asterisk"
                                                                               style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <select id="product_type" name="product_type" class="form-control">
                                            <option value="">--</option>
                                            @foreach(ProductTypes as $i=>$item)
                                                <option
                                                    {{$product->product_type==$i?'selected':''}} value="{{$i}}">{{$item}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_code')}}</label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="text" maxlength="50" required class="form-control"
                                               name="product_code"
                                               id="product_code" value="{{$product->product_code}}">
                                    </div>
                                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 text-center">
                                        <input value="1" name="new" {{$product->new==1?'checked':''}} id="new"
                                               type="checkbox">
                                        <label for="new" style="vertical-align: middle"> {{__('lang.new')}} </label>&nbsp;
                                        &nbsp; &nbsp;
                                        <input value="1" name="sale" {{$product->sale==1?'checked':''}} id="sale"
                                               type="checkbox">
                                        <label for="sale"
                                               style="vertical-align: middle"> {{__('lang.on_sale')}} </label>&nbsp;
                                        &nbsp; &nbsp;
                                        <input value="1" name="hide" {{$product->hide==1?'checked':''}} id="hide"
                                               type="checkbox">
                                        <label for="hide" style="vertical-align: middle"> {{__('lang.hide')}} </label>

                                        &nbsp; &nbsp;
                                        <input value="1" name="has_medical_card"
                                               {{$product->has_medical_card==1?'checked':''}} id="has_medical_card"
                                               type="checkbox">
                                        <label for="has_medical_card"
                                               style="vertical-align: middle"> {{__('lang.has_medical_card')}} </label>
                                    </div>
                                </div>

                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_cost')}}</label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="number" min="0" value="{{$product->product_cost}}"
                                               class="form-control" name="product_cost" id="product_cost">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_price_discounted')}} <i class="fa fa-asterisk"
                                                                                           style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="number" min="0" value="{{$product->product_price_discounted}}"
                                               class="form-control" name="product_price_discounted"
                                               id="product_price_discounted">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.product_price')}} <i class="fa fa-asterisk"
                                                                                style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input style="border: 1px solid green" value="{{$product->product_price}}"
                                               type="number" min="1" required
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
                                            @foreach(\App\Entities\Category::where('status',1)->orWhere('id',$product->product_cat)->get(['id','name']) as $item)
                                                <option
                                                    {{$product->product_cat==$item->id?'selected':''}} value="{{$item->id}}">{{getDataOfLang($item->name)}}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.cv_amount')}} <i class="fa fa-asterisk"
                                                                            style="color: red; font-size: 8px"></i></label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="number" step="0.25" min="0" max="1000" class="form-control"
                                               value="{{$product->product_bv}}" name="product_bv" id="product_bv">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.dc')}} </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input type="number" class="form-control"
                                               value="{{$product->product_cashback}}" name="product_cashback"
                                               id="product_cashback">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label for="has_course"
                                               style="vertical-align: middle"> {{__('lang.has_course')}} </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input class="form-control" value="{{$product->has_course}}" name="has_course" id="has_course"
                                               type="number" min="0" max="3">
                                    </div>
                                </div>
                                <div class="form-group row" id="recorded_courses_area" style="display:none;">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label for="number_of_selective_recorded_courses"
                                               style="vertical-align: middle"> {{__('lang.number_of_selective_recorded_courses')}} </label>
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <input class="form-control" value="{{$product->number_of_selective_recorded_courses ?? 0}}" name="number_of_selective_recorded_courses" id="number_of_selective_recorded_courses"
                                               type="number" min="0">
                                    </div>
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.recorded_courses')}}</label>
                                    </div>
                                    <div class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
                                        <select style="width: 100%" multiple class="form-control" id="recorded_courses_select" name="package_recorded_courses[]">
                                            @php
                                                $attached_rc = $product->package_recorded_courses->pluck('recorded_course_id')->toArray();
                                            @endphp
                                            @foreach(\App\Entities\RecordedCourse::where('status',1)->get(['id','title']) as $rc)
                                                <option value="{{$rc->id}}" {{ in_array($rc->id,$attached_rc)?'selected':'' }}>{{getDataOfLang($rc->title)}}</option>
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
    <script src="//cdn.ckeditor.com/4.22.1/standard/ckeditor.js"></script>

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
            @if(isset($pc_dist))
            @if(!is_null($pc_dist))
            pc_dist_reload();
            @endif
            @endif
            @if(isset($product_dist))
            @if(!is_null($product_dist))
            product_dist_reload();
            @endif
            @endif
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
