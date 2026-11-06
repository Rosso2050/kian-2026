@php
    if(!isset($shop))
        $shop = new \App\Entities\Shop()
@endphp

<div class="form-group">
    <label for="name">Shop Name</label>
    <input type="text" name="name" id="name" value="{{$shop->name}}" class="form-control">
</div>

<div class="form-group">
    <label for="name_ar">Shop Name (Arabic)</label>
    <input type="text" name="name_ar" id="name_ar" value="{{ $shop->{'name:ar'} }}" class="form-control">
</div>

<div class="form-group">
    <label for="status">Shop Status</label>
    <select name="status" id="status" class="form-control">
        <option {{$shop->status==0?'selected':''}} value="0">Closed</option>
        <option {{$shop->status==1?'selected':''}} value="1">Open</option>
    </select>
</div>