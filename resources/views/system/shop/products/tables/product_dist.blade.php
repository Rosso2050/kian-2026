<div id="product_dist_area" style="{{isset($product)?$product->product_type!=2?'display: none':'':'display: none'}};">
@if(isset($product_dist))
    @if(!is_null($product_dist))
        <script>   var product_dist_arr= {!! json_encode($product_dist)!!}; </script>
    @endif
@else
    <script>var product_dist_arr= [];</script>
@endif
<input type="hidden" id="product_dist_holder" name="product_dist_holder">
<h4 class="text-success">@lang('lang.product_dist') </h4>
    <div class="row">
        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><label>@lang('lang.product')</label></div>

        <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
            <select style="width: 100%" id="product_dist_product_id" class="form-control">
                <option selected value=""> -- </option>
                @foreach(\App\Entities\Product::where('hide',0)->where('product_type',0)->get(['id','product_name','product_price','product_code']) as $item)
                    <option value="{{$item->id}}">{{$item->product_code}} : {{$item->product_price}} : {{getDataOfLang($item->product_name)}}</option>
                @endforeach
            </select>
        </div>
        <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12"><label>@lang('lang.product_amount')</label></div>
        <div class="col-lg-3 col-md-3 col-sm-3 col-xs-12">
            <input type="number" min="0" id="product_dist_amount" class="form-control">
        </div>
        <div class="col-lg-1 col-md-1 col-sm-1 col-xs-12">
<a href="javascript:void(0)" onclick="product_dist_add()" class="btn btn-primary text-white"><i class="fa fa-plus-square"></i> </a>
        </div>
    </div>
    <br>

    <div class="form-group row">
        <table class="table display table-bordered table-striped"
               cellspacing="0" width="100%" role="grid"
               aria-describedby="example23_info" id="product_dist_DT">
            <thead>
            <tr role="row">

                <th> @lang('lang.category')</th>
                <th> @lang('lang.product_amount')</th>
                <th> @lang('lang.delete')</th>
            </tr>
            </thead>
            <tbody id="product_distDTable">

            </tbody>
        </table>
    </div>
</div>