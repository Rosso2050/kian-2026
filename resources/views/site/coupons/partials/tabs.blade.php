<div class="card">
    <div class="row">
        @foreach($items as  $index=>$item)
        <div  class="col-lg-6 col-md-6 col-sm-6 col-xs-12 ">
            <div class="row" style="{{app()->getLocale()=='ar'?'direction:rtl;text-align:right;':''}} {{$i==0?'background:linear-gradient(to right top, #051937, #004d7a, #008793, #00bf72, #a8eb12);':($i==1?'background:linear-gradient(to right, #bdc3c7, #2c3e50);':'background-color:grey')}};color: #fff;border-radius: 15px;padding: 30px;margin: 5px">
                <div class="col-lg-8 col-md-8 col-sm-8 col-xs-12 ">
                    <h3 style="color: yellow;line-height: 30px">{{getDataOfLang($item->description)}}</h3>
                    <h4>@lang('lang.Max Discount Limit') : {{$item->coupon_discount}} @lang('lang.egp')</h4>
                </div>
                <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12 " style="text-align: -webkit-left;">


                    @if($i==0)
                        <a href="javascript:void(0)" class="btn btn-info btn-block text-white"
                           onclick="confirm_action(this, 'تاكيد تفعيل الكوبون..','{{route('site.coupons.activate',$item->pivot->id)}}')">@lang('lang.activate')</a>
                    @elseif($i==1)
                        <h3 class="text-white">@lang('lang.activated')</h3>
                    @elseif($i==2)
                        <h3 class="text-white">@lang('lang.Used')</h3>
                    @endif
                </div>
            </div>

        </div>
        @endforeach
    </div>

</div>
