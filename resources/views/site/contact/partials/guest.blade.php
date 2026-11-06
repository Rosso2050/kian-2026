<div class="row form-group">
    <div class="col-md-2 col-sm-2 col-xs-12"><label for="guest_name">@lang('lang.name_or_ir')</label></div>
    <div class="col-md-10 col-sm-10 col-xs-12">
        <input type="text" name="guest_name" id="guest_name" required="" class="form-control ">
    </div>

</div>
<div class="row form-group">

    <div class="col-md-2 col-sm-2 col-xs-12"><label for="guest_name">@lang('lang.mobile')</label></div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <input type="text" name="guest_mobile" id="guest_mobile" required="" class="form-control ">
    </div>
    <div class="col-md-2 col-sm-2 col-xs-12"><label for="name">@lang('lang.question_category')</label></div>
    <div class="col-md-4 col-sm-4 col-xs-12">
        <select name="category_id" id="category_id" required="" class="form-control">
            @foreach(QuestionCategories as $i=>$cat)
                <option value="{{$i}}">{{$cat}}</option>
            @endforeach
        </select>
    </div>
</div>
<div class="row form-group">
    <div class="col-md-2 col-sm-2 col-xs-12">
        <label for="name">@lang('lang.message')</label>
    </div>
    <div class="col-md-10 col-sm-10 col-xs-12">
        <textarea name="message" id="message" required="" class="form-control"></textarea>
    </div>
</div>
<div class="row form-group">
    <div class="col-md-2 col-sm-2 col-xs-12">
        <label for="name">@lang('lang.photo')</label></div>
    <div class="col-md-10 col-sm-10 col-xs-12">
        <input type="file" name="photo" id="photo"  class="form-control">
    </div>
</div>