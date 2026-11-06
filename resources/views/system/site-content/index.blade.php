@extends('layouts.system.master')
@section('title', __('lang.website_content'))
@section('styles')

    <link
            href="{{url('system')}}/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
            type="text/css" rel="stylesheet">

@endsection
@section('content')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{__('lang.website_content')}}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">

            </div>
        </div>
    </div>
    @include('layouts.system.alert')
    <form role="form" method="post" action="{{route('admin.contents.update')}}"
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
                        <form method="post" action="{{route('admin.contents.update')}}" enctype="multipart/form-data">
                            @csrf
                            @include('layouts.system.alert')

                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> فيديو (منطقة اللوجو) <br><small style="font-size: 12px">(600px * 200px) GIF</small></label>
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                    <input  type="file" class="form-control"
                                           name="logo_video">
                                </div>
                            </div>
                            <h2>@lang('lang.terms')</h2>
                            {!! BuildFields('terms',old('terms'),'textarea',$content['terms'],['required'=>'required']) !!}
                            <hr>
                            <h2>@lang('lang.Home')</h2>
                            @for($i=1;$i<=5;$i++)
                                <div class="form-group row">
                                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                        <label> {{__('lang.slider') .$i}} <br><small style="font-size: 12px">(1920px * 500px)</small></label>
                                    </div>
                                    <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                        <input {{($i==1&&is_null($content->slide_1))?'required':''}} type="file" class="form-control"
                                               name="slide_{{$i}}">
                                    </div>
                                </div>
                            @endfor
                            <hr>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> MIDDLE IMG <br><small style="font-size: 12px">(1920px * 500px)</small></label>
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="big_middle_img">
                                </div>
                            </div>
                            <hr>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> small_img_1<br><small style="font-size: 12px">(370px * 200px)</small></label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="small_img_1">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> small_img_2<br><small style="font-size: 12px">(370px * 200px)</small></label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="small_img_2">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> small_img_3<br><small style="font-size: 12px">(370px * 200px)</small></label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="small_img_3">
                                </div>
                            </div>
                            <hr>
                            {!! BuildFields('news1',old('news1'),'textarea',$content['news1'],['required'=>'required']) !!}
                            {!! BuildFields('news2',old('news2'),'textarea',$content['news2'],['required'=>'required']) !!}
                            {!! BuildFields('news3',old('news3'),'textarea',$content['news3'],['required'=>'required']) !!}
                            <hr>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> news_img_1 <br><small style="font-size: 12px">(370px * 200px)</small></label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="news_img_1">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> news_img_2<br><small style="font-size: 12px">(370px * 200px)</small></label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="news_img_2">
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> news_img_3<br><small style="font-size: 12px">(370px * 200px)</small></label>
                                </div>
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="news_img_3">
                                </div>
                            </div>


                            <hr>
                            <h2>@lang('lang.About Us')</h2>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> {{__('lang.About Us').' '.__('lang.photo')  }}</label>
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="about_img">
                                </div>
                            </div>
                            {!! BuildFields('aboutarticle',old('aboutarticle'),'textarea',$content['aboutarticle'],['required'=>'required']) !!}
                            <hr>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> {{__('lang.cp_sentence').' '.__('lang.photo') }}<br><small style="font-size: 12px">(360px * 414px)</small></label>
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="cp_img">
                                </div>
                            </div>
                            {!! BuildFields('cparticle',old('cparticle'),'textarea',$content['cparticle'],['required'=>'required']) !!}

                            <hr>
                            <h2>@lang('lang.Contact Us')</h2>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> {{__('lang.Contact Us').' '.__('lang.photo') }} <br><small style="font-size: 12px">(1920px * 500px)</small></label>
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="contact_us_img">
                                </div>
                            </div>
                            <hr>
                            <h2>@lang('lang.followers')</h2>
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> {{__('lang.followers').' '.__('lang.video') }}( MP4 Only )</label>
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="followers_video">
                                </div>
                            </div>
                            @for($i=1;$i<=5;$i++)
                            <div class="form-group row">
                                <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12 ">
                                    <label> {{__('lang.followers').' '.__('lang.photo') .' '.$i}} <br><small style="font-size: 12px">(1920px * 500px)</small></label>
                                </div>
                                <div class="col-lg-10 col-md-10 col-sm-10 col-xs-12 ">
                                    <input type="file" class="form-control"
                                           name="followers_img_{{$i}}">
                                </div>
                            </div>
                            @endfor
                            <button type="submit" class="btn btn-primary">
                                {{__('lang.save')}}
                            </button>
                            <button onclick="$('#myform')[0].reset()" type="reset" class="btn btn-warning">
                                {{__('lang.cancel')}}
                            </button>

                        </form>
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
        CKEDITOR.replace('product_desc_en');
        CKEDITOR.replace('product_desc_ar');
        $('#pc_dist_category_id').select2();
        $('#product_type').select2();
        $('#product_cat').select2();
        $(document).ready(function () {
            $('#pc_dist_category_id').select2();
            $('#product_dist_product_id').select2();
            $('#product_type').on('change', function () {
                if ($('#product_type').val() == 1) {
                    $('#product_dist_area').hide();
                    $('#pc_dist_area').show();
                } else if ($('#product_type').val() == 2) {
                    $('#product_dist_area').show();
                    $('#pc_dist_area').hide();
                } else {
                    $('#pc_dist_area').hide();
                    $('#product_dist_area').hide();
                }
            });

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
