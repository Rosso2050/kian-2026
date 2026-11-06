<?php $content=\App\Entities\SiteContent::find(1); ?>
<div class="newsletter-popup mfp-hide bg-img" id="newsletter-popup-form"
     style="background: #f1f1f1 no-repeat center/cover ">

    <img src="{{asset('site')}}/images/logo5.png" width="111" height="44" alt="Logo"
         class="logo-newsletter text-center">
    <h2 style="text-align: center">@lang('lang.terms and Usage Agreement')</h2>

    <p style="font-size: 16px;color: black;text-align: right;direction: rtl;">
        {!! nl2br(getDataOfLang($content->terms)) !!}
    </p>


    <!-- End .newsletter-popup-content -->

    <button title="Close (Esc)" type="button" class="mfp-close">
        ×
    </button>
</div>
<!-- End .newsletter-popup -->