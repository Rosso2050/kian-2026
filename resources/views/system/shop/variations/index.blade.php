@extends('layouts.system.master')
@section('title','Products')
@section('styles')
    <link href="{{url('system/css/image-picker.css')}}" rel="stylesheet" type="text/css"/>

@endsection
@section('content')
    @include('system.shop.products.partials.variation_add')
    @csrf
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.products')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
<a href="{{route('admin.products.create')}}" class="btn btn-primary text-white"><i class="fa fa-plus-square"></i> @lang('lang.Add_New')</a>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.products') <b id="test_time"></b></h4>
            @include('layouts.system.alert')
        </div>
        <div class="card-body">
            <div class="row">
                &nbsp;
            </div>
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
                                                    <th>#</th>
                                                    <th>@lang('lang.product')</th>
                                                    <th>@lang('lang.code')</th>
                                                    <th>@lang('lang.type')</th>
                                                    <th>@lang('lang.cv')</th>
                                                    <th>@lang('lang.product_price')</th>
                                                    <th>@lang('lang.variations')</th>
                                                    <th>@lang('lang.remaining')</th>
                                                    <th>@lang('lang.actions')</th>
                                                </tr>
                                                </thead>
                                                <tbody>
                                                @foreach($items as  $index=>$item)
                                                    <tr class="odd">
                                                        <td>
                                                            @if($item->images->count()>0)
                                                                <img src="{{asset('uploads/thumbs/xs_thumb_'.$item->images->first()->url)}}">
                                                                @endif
                                                        </td>
                                                        <td>{{getDataOfLang($item->product_name)}}</td>
                                                        <td>{!! $item->product_code !!}</td>
                                                        <td>{!! ProductTypes[$item->product_type] !!}</td>
                                                        <td>{!! $item->product_bv !!}</td>
                                                        <td>{!! $item->product_price !!}</td>
                                                        <td>{!! $item->variations->count() !!}</td>
                                                        <td>{!! getRemainingOfProduct($item->variations) !!}</td>
                                                        <td>
                                                            {{--@can('Clinic Edit')--}}
                                                                <a class="btn btn-warning text-white" title="@lang('lang.edit')"
                                                                   href="{{route('admin.products.edit',$item->id)}}">
                                                                    <i class="fa fa-edit "></i> </a>
                                                                <a class="btn btn-dark text-white" title="@lang('lang.add_variation')"
                                                                   href="javascript:void(0)" onclick="variation_add_draw({!! $item->id !!})">
                                                                    <i class="fa fa-plus-square "></i> </a>
                                                            {{--@endcan--}}
                                                            @can('Clinic Status')
                                                                <a onclick="confirm_action(this, 'Are You sure about this Action..','{{url('clinics/status/'.$clinic->id)}}')">
                                                                    <img src="{{url('assets/images/'.$item->status.'.png')}}" width="50px" height="50px">
                                                                </a>
                                                            @endcan
                                                        </td>
                                                    </tr>
                                                @endforeach
                                                </tbody>
                                            </table>
                                            <nav aria-label="Page navigation example">
                                                {{ $items->links() }}
                                            </nav>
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
    @include('layouts.system.modals.partials.dt_script')
    <script src="{{asset('system/js/image-picker.min.js')}}" type="text/javascript"></script>

    <script>
        $(document).ready(function () {
            $('#example').dataTable({ sort: true,
                dom: 'Bfrtip',
                lengthMenu: [
                    [10, 25, 50, -1],
                    ['10 rows', '25 rows', '50 rows', 'Show all']
                ],
                "pageLength": 25,
                buttons:
                    [
                        'excel',
                        'pdf',
                        'pageLength',
                    ],
                "bSort": false,});
            CKEDITOR.replace('description_en');
            CKEDITOR.replace('description_ar');
            $(".image-picker").imagepicker();
            $("#add-new-variation").on("click", function (e) {
                e.preventDefault();
                var repeater = $(".repeat-field");
                var count = repeater.length;
                var parent = repeater.parent();
                var clone = repeater.first().clone();
                clone.find("input").each(function () {
                    $(this).val("");
                    var fieldname = $(this).attr("name").replace("0", count + 1);
                    $(this).attr("name", fieldname);
                });
                clone.find('legend').html(count + 1);
                parent.append(clone);
            });
            $(".ajaxPagination").on("click", function (e) {
                loading_on();
                e.preventDefault();
                var $this = $(this);
                var page = $(this).data('page');
                var gallery_id = $(this).data('gallery');
                var _token = $('input[name="_token"]').val();
                var container = $($(this).attr('href'));
                var output = "";

                $this.addClass("disabled");
                $.get('/images/pagination/'+gallery_id+'?page='+page, function (data) {
                    $.each(JSON.parse(data), function (key, value) {
                        output += '<option data-img-src="' + value.url + '" value="' + value.id + '"></option>';
                    });
                    container.html(output);
                    //console.log(data);
                    container.imagepicker();
                    $(".ajaxPagination.next").data('page', page + 1);
                    $(".ajaxPagination.prev").data('page', page - 1);
                    $this.removeClass("disabled");
                });
                loading_off();
            });

// $.ajax({
//     url: "/test_api/"+$('#title').val(),
//     type: 'get',
//     dataType: 'json',
//     async: false,
//     success: function (data) {
//         alert(data);
//     }
// });
            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>

@endsection
