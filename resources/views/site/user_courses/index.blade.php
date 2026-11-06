@extends('layouts.site.master')
@section('title',__('lang.courses'))
@section('styles')
    <link href="{{url('site')}}/node_modules/bootstrap-material-datetimepicker/css/bootstrap-material-datetimepicker.css"
          rel="stylesheet">
    <link href="{{url('system')}}/assets/node_modules/datatables.net-bs4/css/dataTables.bootstrap4.css"
          rel="stylesheet">


@endsection
@section('content')
    @include('layouts.site.modals.general')

    <section id="content">
        <div id="breadcrumb-container">
            <div class="container">
                <ul class="breadcrumb">
                    <li><a href="{{route('home')}}">@lang('lang.home')</a></li>
                    <li class="active">@lang('lang.courses')</li>
                </ul>
            </div>
        </div>
        <div class="container">
            <div class="row">
                <div class="col-md-12">
                    @if(isset($recorded) && $recorded->count()>0)
                        <header class="content-title">
                            <h2 class="title">@lang('lang.recorded_courses')</h2>
                        </header>
                        <div class="row">
                            @foreach($recorded as $urc)
                                <div class="col-md-4 mb-4">
                                    <div class="card h-100 shadow-sm" style="border-radius: 10px; overflow: hidden; border: 1px solid #eee;">
                                        @if($urc->recordedCourse->image)
                                            <img src="{{url('courses/'.$urc->recordedCourse->image)}}" class="card-img-top" alt="{{getDataOfLang($urc->recordedCourse->title)}}" style="height: 200px; object-fit: cover;">
                                        @else
                                            <div style="height: 200px; background-color: #f8f9fa; display: flex; align-items: center; justify-content: center; color: #aaa;">
                                                <i class="fa fa-image fa-3x"></i>
                                            </div>
                                        @endif
                                        <div class="card-body" style="padding: 20px;">
                                            <h4 class="card-title text-center" style="margin-bottom: 15px;">{{getDataOfLang($urc->recordedCourse->title)}}</h4>
                                            <p class="card-text" style="color: #666; font-size: 14px; margin-bottom: 20px; min-height: 40px;">
                                                {{\Illuminate\Support\Str::limit(strip_tags(getDataOfLang($urc->recordedCourse->description)), 100)}}
                                            </p>

                                            <div class="d-flex flex-column gap-2">
                                                <a href="{{ route('site.my_courses.show', $urc->recordedCourse->id) }}" class="btn btn-info btn-block mb-2" style="border-radius: 5px;">
                                                    <i class="fa fa-play-circle"></i> @lang('lang.view_course')
                                                </a>

                                                @if($urc->recordedCourse->exam_questions_count > 0)
                                                    <a href="{{ route('site.my_courses.exam.show', $urc->recordedCourse->id) }}" class="btn btn-primary btn-block mb-2" style="border-radius: 5px;">
                                                        <i class="fa fa-file-text-o"></i> @lang('lang.start_exam')
                                                    </a>
                                                @endif

                                                <a href="{{ route('site.my_courses.exam.show', $urc->recordedCourse->id) }}" class="btn btn-success btn-block" style="border-radius: 5px;">
                                                    <i class="fa fa-list-alt"></i> @lang('lang.my_results')
                                                </a>
                                            </div>
                                        </div>
                                        <div class="card-footer text-muted text-center" style="background: #f8f9fa; border-top: 1px solid #eee; padding: 10px;">
                                            <small><i class="fa fa-video-camera"></i> {{$urc->recordedCourse->videos->count()}} @lang('lang.lectures')</small>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                        <div class="md-margin2x"></div>
                    @endif

                    @php
                        $finishedCourses = isset($data) ? $data->where('status', 3) : collect();
                    @endphp
                    @if($finishedCourses->count() > 0)
                        <header class="content-title">
                            <h2 class="title">Certificates</h2>
                        </header>
                        <div class="row mb-4">
                            <div class="col-md-12">
                                <div class="table-responsive">
                                    <table class="table cart-table">
                                        <thead>
                                        <tr>
                                            <th class="table-title">#</th>
                                            <th class="table-title">@lang('lang.courses')</th>
                                            <th class="table-title">Certificate</th>
                                        </tr>
                                        </thead>
                                        <tbody>
                                        @foreach($finishedCourses as $finished)
                                            @php
                                                $certCourseName = null;
                                                if ($finished->course && $finished->course->title) {
                                                    $certCourseName = getDataOfLang($finished->course->title) ?? $finished->course->title;
                                                }
                                                if (!$certCourseName && $finished->group && $finished->group->title) {
                                                    $certCourseName = $finished->group->title;
                                                }
                                                $certCourseName = $certCourseName ?? '-';
                                            @endphp
                                            <tr>
                                                <td>{{$loop->iteration}}</td>
                                                <td>{{ $certCourseName }}</td>
                                                <td>
                                                    <a
                                                        class="btn btn-primary downloadCertificate"
                                                        href="javascript:"
                                                        data-course-id="{{ $finished->id }}"
                                                        data-course-name="{{ $certCourseName }}"
                                                        data-cert-date="{{ $finished->updated_at ? $finished->updated_at->format('Y-m-d') : '' }}"
                                                        data-fullname="{{ $finished->fullname ?? (\Illuminate\Support\Facades\Auth::user()->fullname ?? '') }}"
                                                    >
                                                        Certificate
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                        <canvas id="certificateCnv" style="display:none;"></canvas>
                        <div class="md-margin2x"></div>
                    @endif
                    @foreach($data as $item)
                        <header class="content-title">
                            @php
                                $product = $item->order ? $item->order->products->first() : null;
                                $group = $item->group ?? null;
                            @endphp
                            <p class="lead"><strong>@lang('lang.student_name'):</strong> {{$item->fullname}}<br/>
                                @lang('lang.package'): {{ $product ? getDataOfLang($product->product_name) : '-' }}  <strong>@lang('lang.datetime'):</strong>{{ $item->order->timestamp ?? '' }}<br>
                                <strong>@lang('lang.status'):</strong> {{CourseStatus[$item->status]}}<br/>
                                <strong>@lang('lang.group'): </strong>{{ $group->title ?? '-' }}<br/>
                                {{ $group->description ?? '' }}
                            </p>
                        </header>


                        <div class="row">
                            <div class="col-md-12 table-responsive">
                            <h3>@lang('lang.lectures')</h3>
                                <table class="table cart-table lecturesTable">
                                    <thead>
                                    <tr>
                                        <th class="table-title">#</th>
                                        <th class="table-title">@lang('lang.datetime')</th>
                                        <th class="table-title">@lang('lang.meeting_details')</th>
                                    </tr>
                                    </thead>
                                    <tbody>
                                    @if($group && $group->lectures && $group->lectures->count() > 0)
                                        @foreach($group->lectures as $i=>$lecture)
                                            <tr>
                                                <td>{{$i+1}}</td>
                                                <td>{{$lecture->datetime}}</td>
                                                <td>{{$lecture->meeting_details}}</td>
                                            </tr>
                                        @endforeach
                                    @else
                                        <tr>
                                            <td>-</td>
                                            <td>-</td>
                                            <td>-</td>
                                        </tr>
                                    @endif
                                    </tbody>
                                </table>
                            </div>
                        </div>
                        <div class="md-margin2x"></div>
                    @endforeach

                </div>
            </div>
        </div>
    </section>
@endsection
@section('scripts')
    <script src="{{url('site')}}/node_modules/moment/moment.js"></script>
    <script src="{{url('system')}}/assets/node_modules/datatables.net/js/jquery.dataTables.min.js"></script>
    {{--<script src="{{url('site')}}/node_modules/bootstrap-datepicker/bootstrap-datepicker.min.js"></script>--}}
    <script src="{{url('site')}}/node_modules/bootstrap-material-datetimepicker/js/bootstrap-material-datetimepicker.js"></script>

    @include('layouts.system.modals.partials.dt_script')
    <script>
        if ($.fn.bootstrapMaterialDatePicker && $("#trans_datetime").length) {
            $("#trans_datetime").bootstrapMaterialDatePicker({
                format: 'YYYY-MM-DD',
                time: false,
                date: true
            });
        }

        if ($.fn.dataTable) {
            $('.lecturesTable').each(function () {
                $(this).dataTable({
                    sort: true,
                    dom: 'Bfrtip',
                    "pageLength": 25,
                    "bSort": false,
                });
            });
        }

        (function () {
            var canvas = document.getElementById('certificateCnv');
            if (!canvas) return;
            var ctx = canvas.getContext('2d');

            function sanitizeFilename(value) {
                return String(value || '').replace(/[^\w\-]+/g, '_').substring(0, 80) || 'certificate';
            }

            function fitFontSize(text, maxWidth, startSize) {
                var size = startSize;
                while (size > 18) {
                    ctx.font = "bold " + size + "px Tahoma, Arial, sans-serif";
                    if (ctx.measureText(text).width <= maxWidth) return size;
                    size -= 2;
                }
                return size;
            }

            function forceDownload(dt, filename) {
                var a = document.createElement('a');
                a.href = dt;
                a.download = sanitizeFilename(filename) + '.png';
                document.body.appendChild(a);
                a.click();
                document.body.removeChild(a);
            }

            $(document).on('click', '.downloadCertificate', function (e) {
                e.preventDefault();
                var btn = this;
                var fullname = btn.getAttribute('data-fullname') || '';
                var courseName = btn.getAttribute('data-course-name') || '';
                var courseId = btn.getAttribute('data-course-id') || '';
                var certDate = btn.getAttribute('data-cert-date') || '';

                var imageObj = new Image();
                imageObj.onload = function () {
                    btn.innerHTML = 'Preparing...';
                    canvas.width = imageObj.width;
                    canvas.height = imageObj.height;
                    ctx.clearRect(0, 0, canvas.width, canvas.height);
                    ctx.drawImage(imageObj, 0, 0);

                    var centerX = canvas.width / 2;
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';

                    ctx.fillStyle = '#1b1b1b';
                    var nameFontSize = fitFontSize(fullname, canvas.width * 0.78, Math.round(canvas.width * 0.06));
                    ctx.font = "bold " + nameFontSize + "px Tahoma, Arial, sans-serif";
                    ctx.fillText(fullname, centerX, canvas.height * 0.58);

                    if (certDate) {
                        ctx.fillStyle = '#efef00';
                        ctx.textAlign = 'right';
                        ctx.textBaseline = 'top';
                        ctx.font = "bold " + Math.max(22, Math.round(canvas.width * 0.03)) + "px Tahoma, Arial, sans-serif";
                        ctx.fillText(certDate, canvas.width * 0.90, canvas.height * 0.30);
                        ctx.textAlign = 'center';
                        ctx.textBaseline = 'middle';
                    }

                    ctx.fillStyle = '#d08b1f';
                    var courseFontSize = fitFontSize(courseName, canvas.width * 0.78, Math.round(canvas.width * 0.04));
                    ctx.font = "bold " + courseFontSize + "px Tahoma, Arial, sans-serif";
                    ctx.fillText(courseName, centerX, canvas.height * 0.67);

                    var dt = canvas.toDataURL('image/png');
                    var filename = "certificate-" + (courseId ? courseId : sanitizeFilename(courseName));

                    btn.href = dt;
                    btn.download = sanitizeFilename(filename) + ".png";
                    btn.innerHTML = 'Download';
                    forceDownload(dt, filename);
                };
                imageObj.src = "/certificate.png";
            });
        })();

    </script>
@endsection
