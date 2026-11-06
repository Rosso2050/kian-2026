@extends('layouts.system.master')
@section('title', __('lang.recorded_courses'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.recorded_courses')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.recorded_courses') | @lang('lang.Add_New')</h4>
        </div>
        <div class="card-body">
            @include('layouts.system.alert')
            <form role="form" method="post" action="{{route('admin.recorded_courses.store')}}"
                  enctype="multipart/form-data" id="myform">
                {{csrf_field()}}
                {!! BuildFields('title',old(__('lang.title')),'text',null,['required'=>'required']) !!}
                {!! BuildFields('description',old(__('lang.description')),'textarea',null,[]) !!}
                <div class="form-group row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label> @lang('lang.status')</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <select name="status" class="form-control">
                            <option value="1">@lang('lang.active')</option>
                            <option value="0">@lang('lang.hide')</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label> has_live_sessions</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <input name="has_live_sessions" type="number" min="0" value="0" class="form-control">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label> @lang('lang.image') (الغلاف)</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <input name="image" type="file" accept="image/*" class="form-control">
                    </div>
                </div>

                {{-- PDF and Multiple Images Upload --}}
                <div class="form-group row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label><i class="fa fa-file-pdf-o text-danger"></i> {{ __('lang.course_pdf_file') }}</label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <input name="pdf_file" type="file" accept="application/pdf" class="form-control">
                        <input name="pdf_title" type="text" class="form-control mt-1" placeholder="{{ __('lang.pdf_title') }} (اختياري)">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label><i class="fa fa-picture-o text-info"></i> {{ __('lang.course_images') }}</label>
                    </div>
                    <div class="col-lg-4 col-md-4 col-sm-4 col-xs-12">
                        <input name="images[]" type="file" multiple accept="image/*" class="form-control">
                        <small class="text-muted d-block mt-1">{{ __('lang.upload_multiple_images_hint') }}</small>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <button type="submit" class="btn btn-primary btn-block">@lang('lang.save')</button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>@lang('lang.recorded_courses')</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered">
                    <thead>
                    <tr>
                        <th>#</th>
                        <th>@lang('lang.title')</th>
                        <th>@lang('lang.description')</th>
                        <th>@lang('lang.image')</th>
                        <th>{{ __('lang.course_materials') }}</th>
                        <th>@lang('lang.status')</th>
                        <th>@lang('lang.lectures')</th>
                        <th>@lang('lang.users_count')</th>
                        <th>@lang('lang.actions')</th>
                    </tr>
                    </thead>
                    <tbody>
                    @foreach($courses as $index => $item)
                        <tr>
                            <td>{{$index+1}}</td>
                            <td><strong>{{getDataOfLang($item->title)}}</strong></td>
                            <td>{{\Illuminate\Support\Str::limit(strip_tags(getDataOfLang($item->description)), 60)}}</td>
                            <td>
                                @if($item->image)
                                    <img src="{{url('courses/'.$item->image)}}" style="width: 50px; height: 50px; object-fit: cover; border-radius: 4px;">
                                @else
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->pdf_file)
                                    <a href="{{url('courses/pdf/'.$item->pdf_file)}}" target="_blank" class="badge badge-danger text-white mb-1" title="{{ $item->pdf_title }}">
                                        <i class="fa fa-file-pdf-o"></i> PDF
                                    </a>
                                @endif
                                @if($item->images_count > 0)
                                    <span class="badge badge-info" title="{{ __('lang.course_images') }}">
                                        <i class="fa fa-picture-o"></i> {{ $item->images_count }}
                                    </span>
                                @endif
                                @if(!$item->pdf_file && $item->images_count == 0)
                                    <span class="text-muted">-</span>
                                @endif
                            </td>
                            <td>
                                @if($item->status == 1)
                                    <span class="badge badge-success">On</span>
                                @else
                                    <span class="badge badge-secondary">Off</span>
                                @endif
                            </td>
                            <td><span class="badge badge-light border">{{$item->videos_count}}</span></td>
                            <td><span class="badge badge-light border">{{$item->users_count}}</span></td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="{{route('admin.recorded_courses.edit', $item->id)}}" class="btn btn-primary btn-sm" title="{{ __('lang.edit') }}">
                                        <i class="fa fa-edit"></i>
                                    </a>
                                    <a href="{{route('admin.recorded_courses.videos', $item->id)}}" class="btn btn-info btn-sm" title="Videos">
                                        <i class="fa fa-video-camera"></i>
                                    </a>
                                    <a href="{{route('admin.recorded_courses.exam.index', $item->id)}}" class="btn btn-warning btn-sm" title="Exam">
                                        <i class="fa fa-file-text-o"></i>
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
