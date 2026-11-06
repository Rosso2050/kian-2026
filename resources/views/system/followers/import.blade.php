@extends('layouts.system.master')
@section('title', __('lang.import_followers'))
@section('content')
@include('layouts.system.alert')
<div class="row page-titles">
    <div class="col-md-8 align-self-center">
        <h3 class="text-themecolor">@lang('lang.import_followers')</h3>
    </div>
    <div class="col-md-4 text-right">
        <a href="{{ route('admin.followers.import.sample') }}" class="btn btn-success btn-sm">@lang('lang.download_sample')</a>
        <a href="{{ route('admin.followers.index') }}" class="btn btn-secondary btn-sm">@lang('lang.back')</a>
    </div>
</div>

<div class="card">
    <div class="card-body">
        <p class="text-muted">@lang('lang.followers_import_help')</p>
        <pre class="bg-light p-3">name,mobile,age,country,city,fb
Ahmed Ali,01000000000,30,Egypt,Cairo,https://facebook.com/...
Sara Mohamed,01111111111,25,Egypt,Giza,
</pre>
        <p>@lang('lang.followers_import_or_ids')</p>
        <pre class="bg-light p-3">name,mobile,age,country_id,city_id,fb
Ahmed Ali,01000000000,30,1,1,
</pre>
        <p class="text-muted">@lang('lang.followers_import_formats')</p>

        <form method="POST" action="{{ route('admin.followers.import.store') }}" enctype="multipart/form-data">
            @csrf
            <div class="form-group">
                <label>@lang('lang.file') (CSV / XLSX)</label>
                <input type="file" name="file" class="form-control" accept=".csv,.txt,.xlsx" required>
            </div>
            <button type="submit" class="btn btn-primary">
                <i class="fa fa-upload"></i> @lang('lang.upload')
            </button>
        </form>
    </div>
</div>
@endsection
