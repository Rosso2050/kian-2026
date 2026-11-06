@extends('layouts.system.master')
@section('title', __('lang.recorded_courses') . ' | ' . __('lang.edit'))
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h3 class="text-themecolor">@lang('lang.recorded_courses') | @lang('lang.edit')</h3>
        </div>
        <div class="col-md-7 align-self-center text-right">
            <a href="{{ route('admin.recorded_courses.index') }}" class="btn btn-secondary">
                <i class="fa fa-arrow-right"></i> @lang('lang.back')
            </a>
        </div>
    </div>

    <div class="card">
        <div class="card-header">
            <h4>{{ getDataOfLang($course->title) }}</h4>
        </div>
        <div class="card-body">
            @include('layouts.system.alert')

            <form role="form" method="post" action="{{ route('admin.recorded_courses.update', $course->id) }}"
                  enctype="multipart/form-data" id="myform">
                {{ csrf_field() }}

                {!! BuildFields('title', is_array($course->title) ? $course->title : (json_decode($course->title, true) ?: []), 'text', null, ['required' => 'required']) !!}
                {!! BuildFields('description', is_array($course->description) ? $course->description : (json_decode($course->description, true) ?: []), 'textarea', null, []) !!}

                <div class="form-group row">
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>@lang('lang.status')</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <select name="status" class="form-control">
                            <option value="1" {{ $course->status == 1 ? 'selected' : '' }}>@lang('lang.active')</option>
                            <option value="0" {{ $course->status == 0 ? 'selected' : '' }}>@lang('lang.hide')</option>
                        </select>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>has_live_sessions</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <input name="has_live_sessions" type="number" min="0" value="{{ $course->has_live_sessions ?? 0 }}" class="form-control">
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        <label>@lang('lang.image') (الغلاف)</label>
                    </div>
                    <div class="col-lg-2 col-md-2 col-sm-2 col-xs-12">
                        @if($course->image)
                            <div class="mb-2">
                                <img src="{{ url('courses/' . $course->image) }}" style="width: 80px; height: 80px; object-fit: cover; border-radius: 4px;" class="border">
                            </div>
                        @endif
                        <input name="image" type="file" accept="image/*" class="form-control">
                        <small class="text-muted">اتركه فارغاً للإبقاء على الصورة الحالية</small>
                    </div>
                </div>

                <hr>

                {{-- PDF Section --}}
                <div class="card bg-light border mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fa fa-file-pdf-o text-danger"></i> {{ __('lang.course_pdf_file') }}</h5>
                    </div>
                    <div class="card-body">
                        @if($course->pdf_file)
                            <div class="alert alert-secondary d-flex justify-content-between align-items-center mb-3">
                                <div>
                                    <i class="fa fa-file-pdf-o fa-2x text-danger mr-2"></i>
                                    <strong>{{ $course->pdf_title ?: $course->pdf_file }}</strong>
                                </div>
                                <div>
                                    <a href="{{ url('courses/pdf/' . $course->pdf_file) }}" target="_blank" class="btn btn-info btn-sm">
                                        <i class="fa fa-eye"></i> {{ __('lang.view_pdf') }}
                                    </a>
                                    <a href="{{ url('courses/pdf/' . $course->pdf_file) }}" download class="btn btn-secondary btn-sm ml-1">
                                        <i class="fa fa-download"></i> {{ __('lang.download_pdf') }}
                                    </a>
                                    <button type="button" class="btn btn-danger btn-sm ml-1" onclick="deletePdf()">
                                        <i class="fa fa-trash"></i> {{ __('lang.delete_pdf_file') }}
                                    </button>
                                </div>
                            </div>
                        @endif

                        <div class="row">
                            <div class="col-md-6">
                                <label>{{ $course->pdf_file ? 'استبدال ملف الـ PDF' : 'رفع ملف PDF' }}</label>
                                <input name="pdf_file" type="file" accept="application/pdf" class="form-control">
                                <small class="text-muted">PDF فقط (الحد الأقصى 50MB)</small>
                            </div>
                            <div class="col-md-6">
                                <label>{{ __('lang.pdf_title') }}</label>
                                <input name="pdf_title" type="text" value="{{ $course->pdf_title }}" class="form-control" placeholder="{{ __('lang.pdf_title') }}">
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Multiple Images Gallery Section --}}
                <div class="card bg-light border mb-4">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fa fa-picture-o text-info"></i> {{ __('lang.course_images') }}</h5>
                    </div>
                    <div class="card-body">
                        @if($course->images->count() > 0)
                            <label class="d-block mb-2"><strong>الصور الحالية:</strong></label>
                            <div class="row mb-3">
                                @foreach($course->images as $img)
                                    <div class="col-lg-2 col-md-3 col-sm-4 col-6 mb-3 text-center">
                                        <div class="card shadow-sm p-1">
                                            <a href="{{ url('courses/images/' . $img->image) }}" target="_blank">
                                                <img src="{{ url('courses/images/' . $img->image) }}" class="img-fluid rounded" style="height: 110px; width: 100%; object-fit: cover;">
                                            </a>
                                            <div class="mt-2 d-flex justify-content-between align-items-center px-1">
                                                <small class="text-truncate" style="max-width: 80px;" title="{{ $img->title }}">{{ $img->title }}</small>
                                                <button type="button" class="btn btn-danger btn-sm py-0 px-2" onclick="deleteImage({{ $img->id }})" title="حذف الصورة">
                                                    <i class="fa fa-trash"></i>
                                                </button>
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted"><i class="fa fa-info-circle"></i> {{ __('lang.no_course_images') }}</p>
                        @endif

                        <div class="row">
                            <div class="col-md-8">
                                <label><strong>إضافة صور جديدة:</strong></label>
                                <input name="images[]" type="file" multiple accept="image/*" class="form-control">
                                <small class="text-muted d-block mt-1">{{ __('lang.upload_multiple_images_hint') }} (JPG, PNG, GIF, WEBP)</small>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="form-group row">
                    <div class="col-lg-3 col-md-4 col-sm-6 col-xs-12">
                        <button type="submit" class="btn btn-primary btn-block">
                            <i class="fa fa-check"></i> @lang('lang.save')
                        </button>
                    </div>
                    <div class="col-lg-2 col-md-3 col-sm-4 col-xs-12">
                        <a href="{{ route('admin.recorded_courses.index') }}" class="btn btn-secondary btn-block">
                            @lang('lang.cancel')
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- Hidden Delete Forms --}}
    <form id="deletePdfForm" action="{{ route('admin.recorded_courses.delete_pdf', $course->id) }}" method="POST" style="display: none;">
        {{ csrf_field() }}
        {{ method_field('DELETE') }}
    </form>

    <form id="deleteImageForm" action="" method="POST" style="display: none;">
        {{ csrf_field() }}
        {{ method_field('DELETE') }}
    </form>
@endsection

@section('scripts')
<script>
function deletePdf() {
    if (confirm('{{ __("lang.confirm_delete_pdf") }}')) {
        document.getElementById('deletePdfForm').submit();
    }
}

function deleteImage(imageId) {
    if (confirm('{{ __("lang.confirm_delete_image") }}')) {
        var form = document.getElementById('deleteImageForm');
        form.action = '{{ route("admin.recorded_courses.delete_image", [$course->id, ":imageId"]) }}'.replace(':imageId', imageId);
        form.submit();
    }
}
</script>
@endsection
