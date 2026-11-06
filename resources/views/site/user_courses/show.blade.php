@extends('layouts.site.master')
@section('title', getDataOfLang($recorded->recordedCourse->title))
@section('content')
    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li><a href="{{route('site.user.user_courses')}}">@lang('lang.courses')</a></li>
                    <li class="active">{{getDataOfLang($recorded->recordedCourse->title)}}</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    <header class="content-title">
                        <h2 class="title">{{getDataOfLang($recorded->recordedCourse->title)}}</h2>
                    </header>
                    <div class="row">
                        <div class="col-md-8">
                            {{-- Course Cover & Description --}}
                            <div class="card mb-4 shadow-sm">
                                @if($recorded->recordedCourse->image)
                                    <img src="{{url('courses/'.$recorded->recordedCourse->image)}}" class="card-img-top w-100" alt="{{getDataOfLang($recorded->recordedCourse->title)}}" style="max-height: 380px; object-fit: cover;">
                                @endif
                                <div class="card-body mt-3">
                                    <h4>@lang('lang.description')</h4>
                                    <p class="text-muted" style="line-height: 1.8;">{!! nl2br(e(getDataOfLang($recorded->recordedCourse->description))) !!}</p>
                                </div>
                            </div>

                            {{-- PDF Attachment Section (If Exists) --}}
                            @if($recorded->recordedCourse->pdf_file)
                                <div class="card mb-4 border-danger shadow-sm" style="border-width: 2px;">
                                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center">
                                        <div class="d-flex align-items-center mb-2 mb-md-0">
                                            <div class="mr-3 ml-2 text-danger">
                                                <i class="fa fa-file-pdf-o fa-3x"></i>
                                            </div>
                                            <div>
                                                <h5 class="mb-1 font-weight-bold text-dark">
                                                    {{ $recorded->recordedCourse->pdf_title ?: __('lang.course_pdf_file') }}
                                                </h5>
                                                <span class="badge badge-danger">PDF</span>
                                                <small class="text-muted ml-2 mr-2">{{ __('lang.course_materials') }}</small>
                                            </div>
                                        </div>
                                        <div>
                                            <a href="{{ url('courses/pdf/' . $recorded->recordedCourse->pdf_file) }}" target="_blank" class="btn btn-danger btn-sm px-3">
                                                <i class="fa fa-eye"></i> {{ __('lang.view_pdf') }}
                                            </a>
                                            <a href="{{ url('courses/pdf/' . $recorded->recordedCourse->pdf_file) }}" download class="btn btn-outline-danger btn-sm px-3 ml-1 mr-1">
                                                <i class="fa fa-download"></i> {{ __('lang.download_pdf') }}
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Course Images Gallery (If Exists) --}}
                            @if($recorded->recordedCourse->images && $recorded->recordedCourse->images->count() > 0)
                                <div class="card mb-4 shadow-sm">
                                    <div class="card-header bg-white d-flex justify-content-between align-items-center border-bottom">
                                        <h4 class="mb-0 text-primary">
                                            <i class="fa fa-picture-o text-info mr-2"></i> {{ __('lang.course_gallery') }}
                                        </h4>
                                        <span class="badge badge-info">{{ $recorded->recordedCourse->images->count() }}</span>
                                    </div>
                                    <div class="card-body">
                                        <div class="row">
                                            @foreach($recorded->recordedCourse->images as $cImg)
                                                <div class="col-lg-3 col-md-4 col-sm-6 col-6 mb-3">
                                                    <div class="course-gallery-item position-relative overflow-hidden rounded border shadow-sm" style="cursor: pointer;">
                                                        <img src="{{ url('courses/images/' . $cImg->image) }}"
                                                             class="w-100"
                                                             alt="{{ $cImg->title ?: getDataOfLang($recorded->recordedCourse->title) }}"
                                                             style="height: 140px; object-fit: cover; transition: transform 0.3s ease;"
                                                             onclick="openCourseImageModal('{{ url('courses/images/' . $cImg->image) }}', '{{ addslashes($cImg->title ?: '') }}')"
                                                             onmouseover="this.style.transform='scale(1.06)'"
                                                             onmouseout="this.style.transform='scale(1)'">
                                                        @if($cImg->title)
                                                            <div class="p-1 text-center bg-light text-truncate small" title="{{ $cImg->title }}">
                                                                {{ $cImg->title }}
                                                            </div>
                                                        @endif
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif

                            {{-- Course Lectures / Videos --}}
                            <div class="card shadow-sm">
                                <div class="card-header bg-white border-bottom">
                                    <h3 class="mb-0"><i class="fa fa-video-camera text-primary mr-2"></i> @lang('lang.lectures')</h3>
                                </div>
                                <div class="card-body">
                                    @forelse($recorded->recordedCourse->videos as $index => $vid)
                                        <div class="mb-4 p-3 border rounded shadow-sm bg-white">
                                            <h5 class="mb-3 font-weight-bold">{{$index + 1}}. {{$vid->title}}</h5>
                                            <div class="embed-responsive embed-responsive-16by9 mt-2">
                                                {!! $vid->embed_iframe_code !!}
                                            </div>
                                        </div>
                                    @empty
                                        <p class="text-muted text-center py-4">@lang('lang.no_data_available')</p>
                                    @endforelse
                                </div>
                            </div>
                        </div>

                        {{-- Sidebar --}}
                        <div class="col-md-4">
                            {{-- PDF Quick Box in Sidebar --}}
                            @if($recorded->recordedCourse->pdf_file)
                                <div class="card shadow-sm mb-4 border-danger">
                                    <div class="card-body text-center">
                                        <div class="mb-2">
                                            <i class="fa fa-file-pdf-o fa-3x text-danger"></i>
                                        </div>
                                        <h5 class="card-title font-weight-bold mb-1">
                                            {{ $recorded->recordedCourse->pdf_title ?: __('lang.course_pdf_file') }}
                                        </h5>
                                        <p class="text-muted small mb-3">{{ __('lang.course_materials') }}</p>
                                        <a href="{{ url('courses/pdf/' . $recorded->recordedCourse->pdf_file) }}" target="_blank" class="btn btn-danger btn-block mb-2">
                                            <i class="fa fa-eye"></i> {{ __('lang.view_pdf') }}
                                        </a>
                                        <a href="{{ url('courses/pdf/' . $recorded->recordedCourse->pdf_file) }}" download class="btn btn-outline-danger btn-block">
                                            <i class="fa fa-download"></i> {{ __('lang.download_pdf') }}
                                        </a>
                                    </div>
                                </div>
                            @endif

                            {{-- Actions Box --}}
                            <div class="card shadow-sm">
                                <div class="card-body">
                                    <h4 class="mb-3 border-bottom pb-2">@lang('lang.actions')</h4>

                                    @if($recorded->recordedCourse->exam_questions_count > 0)
                                        <a href="{{ route('site.my_courses.exam.show', $recorded->recordedCourse->id) }}" class="btn btn-primary btn-block mb-3 btn-lg">
                                            <i class="fa fa-file-text-o"></i> @lang('lang.start_exam')
                                        </a>
                                    @endif

                                    <a href="{{ route('site.my_courses.exam.show', $recorded->recordedCourse->id) }}" class="btn btn-success btn-block mb-3">
                                        <i class="fa fa-list-alt"></i> @lang('lang.my_results')
                                    </a>

                                    <a href="{{ route('site.user.user_courses') }}" class="btn btn-secondary btn-block">
                                        <i class="fa fa-arrow-left"></i> @lang('lang.back_to_courses')
                                    </a>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Image Lightbox Modal --}}
    <div class="modal fade" id="courseImagePreviewModal" tabindex="-1" role="dialog" aria-hidden="true" style="z-index: 9999;">
        <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
            <div class="modal-content bg-dark text-white border-0 shadow-lg">
                <div class="modal-header border-0 pb-0">
                    <h5 class="modal-title text-white" id="courseImagePreviewTitle"></h5>
                    <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close" style="opacity: 0.9;">
                        <span aria-hidden="true">&times;</span>
                    </button>
                </div>
                <div class="modal-body text-center p-3">
                    <img id="courseImagePreviewImg" src="" class="img-fluid rounded" style="max-height: 75vh; object-fit: contain;">
                </div>
                <div class="modal-footer border-0 pt-0 justify-content-center">
                    <a id="courseImagePreviewDownload" href="" target="_blank" download class="btn btn-outline-light btn-sm">
                        <i class="fa fa-download"></i> @lang('lang.download')
                    </a>
                    <button type="button" class="btn btn-secondary btn-sm ml-2" data-dismiss="modal">@lang('lang.close')</button>
                </div>
            </div>
        </div>
    </div>

    <script>
    function openCourseImageModal(imgUrl, imgTitle) {
        document.getElementById('courseImagePreviewImg').src = imgUrl;
        document.getElementById('courseImagePreviewTitle').innerText = imgTitle || '';
        document.getElementById('courseImagePreviewDownload').href = imgUrl;
        $('#courseImagePreviewModal').modal('show');
    }
    </script>
@endsection
