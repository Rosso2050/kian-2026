@extends('layouts.system.master')
@section('title', __('lang.products').' | '.__('lang.edit'))
@section('styles')

    <link href="{{url('system')}}/assets/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
          type="text/css" rel="stylesheet">
    <link href="{{url('system/css/image-picker.css')}}" rel="stylesheet" type="text/css"/>
@endsection
@section('content')

    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">{{__('lang.products').' | '.__('lang.edit')}}</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <div class="d-flex justify-content-end align-items-center">

            </div>
        </div>
    </div>
    @include('layouts.system.alert')
    <div class="card">
        <div class="card-body">
            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title">Description</h3>
                </div>
                <div class="box-body">
                    <form action="{{route('admin.variations.edit_desc')}}"
                          method="post">
                        <input type="hidden" name="product_id" value="{{$variation->product->id}}">
                        {{csrf_field()}}
                        <input type="hidden" name="variation_id" value="{{$variation->id}}">
                        {!! BuildFields('description',null,'textarea',$variation->description,['required'=>'required']) !!}

                        <br>
                        <button class="btn btn-success" type="submit">Update Description</button>
                    </form>
                </div>
            </div>
            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title">Images</h3>
                </div>
                <div class="box-body">
                    @if($variation->images)
                        @include('system.image.table', ['images'=>$variation->images, 'size'=>'xs'])
                    @endif
                </div>
                <legend>Gallery</legend>
                <form method="post" action="{{route('admin.variations.add_images') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="variation_id" id="variation_id" value="{{$variation->id}}">
                    <div class="form-group image-gallery">

                        <select class="form-control image-picker" name="p_images[]" multiple="multiple"
                                id="gallery-select">
                            <option></option>

                        </select>
                        <nav aria-label="Page navigation example">
                            <nav>
                                <ul class="pagination">
                                    <li>
                                        <a class="ajaxPagination prev" href="#gallery-select" data-page="0"
                                           data-gallery="0" aria-label="Prev ‹‹">‹ @lang('lang.prev')</a>
                                    </li>
                                    <li>
                                        <a class="ajaxPagination next" id="btn-next" href="#gallery-select"
                                           data-page="2"
                                           data-gallery="0" aria-label="Next »">@lang('lang.next') ›</a>
                                    </li>
                                </ul>
                            </nav>
                        </nav>
                    </div>
                    <button class="btn btn-success btn-block" type="submit">@lang('lang.Save New Images')</button>
                </form>
            </div>


            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title">Attributes</h3>
                </div>
                <div class="box-body">
                    @if($variation->items)
                        @include('system.shop.variations.attributes.table', ['attributes'=>$variation->items])
                    @endif
                </div>
            </div>


            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title">Stock</h3>
                </div>
                <div class="box-body">
                    @if($variation->items)
                        @include('system.shop.variations.stock.table', ['stock_history'=>$variation->stock,'variation_id'=>$variation->id])
                    @endif
                </div>
            </div>

            <div class="box box-solid">
                <div class="box-header">
                    <h3 class="box-title">Orders <span class="dimm">({{$orderItems->total()}})</span></h3>
                </div>
                <div class="box-body">
                    @if($orderItems)
                        @include('system.shop.orders.items.table', [
                        'orderItems'=>$orderItems,
                        'model' => $variation->orderItems()
                        ])
                    @endif
                </div>
                @if($orderItems->count() > 0)
                    <div class="box-footer">
                        {{$orderItems->links()}}
                    </div>
                @endif
            </div>
        </div>
    </div>

@endsection
@section('scripts')

    <script src="{{url('system')}}/assets/node_modules/moment/moment.js"></script>

    <script
            src="{{url('system')}}/assets/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>
    <script src="https://cdn.ckeditor.com/ckeditor5/35.3.2/classic/ckeditor.js"></script>
    <script src="{{asset('system/js/image-picker.min.js')}}" type="text/javascript"></script>
    <script>
        CKEDITOR.replace('description_en');
        CKEDITOR.replace('description_ar');

        $('#pc_dist_category_id').select2();
        $('#product_type').select2();
        $('#product_cat').select2();
        $(document).ready(function () {

            @if(isset($pc_dist))
            @if(!is_null($pc_dist))
            pc_dist_reload();
            @endif
            @endif
        });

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
            $.get('/images/pagination/' + gallery_id + '?page=' + page, function (data) {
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
        $(document).ready(function () {
            var $this = $(this);
            var page = 1;
            var gallery_id = 0;
            var container = $('#gallery-select');
            var output = "";
            $this.addClass("disabled");
            $.get('/images/pagination/' + gallery_id + '?page=' + page, function (data) {
                $.each(JSON.parse(data), function (key, value) {
                    output += '<option data-img-src="' + value.url + '" value="' + value.id + '"></option>';
                });
                container.html(output != "" ? output : 'لا يوجد المزيد من الصور');

                container.imagepicker();
                $(".ajaxPagination.next").data('page', page + 1);
                $(".ajaxPagination.prev").data('page', page - 1);
                $this.removeClass("disabled");
            });
        });

    </script>

@endsection
