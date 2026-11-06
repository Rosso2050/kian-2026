@extends('layouts.system.master')
@section('title',__('lang.activated_courses'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.activated_courses')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        <div class="card-header">
            @lang('lang.total'): <strong>{{ $data->total() }}</strong>
        </div>
        @include('layouts.system.alert')
        <div class="card-body">
            <h3 class="text-info">اذا اردت تغيير بيانات الطالب يجب ارجاع الكورس الى حالة جديد ثم ادخال الاسم
                 مرة اخرى من قسم الكورسات الجديدة</h3>

            <div class="row">
                <div class="col-lg-12">
                    <form class="row" method="get">
                        <div class="col-lg-1 col-ms-1 col-sm-1 col-xs-2">
                            <label for="search">Search</label>
                        </div>
                        <div class="col-lg-5 col-ms-5 col-sm-5 col-xs-10">
                            <input name="search" id="search" class="form-control"
                                   placeholder="@lang('lang.search_by_name_ir_nid')"
                                   value="{{isset($_GET['search'])?$_GET['search']:''}}">
                        </div>
                        <div class="col-lg-1 col-ms-1 col-sm-1 col-xs-2">
                            <label for="course_id">Course</label>
                        </div>
                        <div class="col-lg-3 col-ms-3 col-sm-3 col-xs-10">
                            <select name="course_id" id="course_id" class="form-control">
                                <option value="">(All)</option>
                                @foreach($courses as $course)
                                    <option value="{{$course->id}}" {{request('course_id') == $course->id ? 'selected' : ''}}>
                                        {{getDataOfLang($course->title)}}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-lg-1 col-ms-1 col-sm-1 col-xs-2">
                            <input class="btn btn-success" type="submit" value="Search">
                        </div>
                        @if(request()->has('search') || request()->has('course_id'))
                            <div class="col-lg-1 col-ms-1 col-sm-1 col-xs-2">
                                <a href="{{route('admin.user_course.activated_users')}}"
                                   class="btn btn-danger">@lang('lang.cancel_search')</a>
                            </div>
                        @endif

                    </form>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-ms-12 col-sm-12 col-xs-12">
                    @csrf


                    <div class="table-responsive">
                        <table class="table table-bordered table-bordered  " id="example">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('lang.fullname')</th>
                                <th>@lang('lang.ir')</th>
                                <th>@lang('lang.order')</th>
                                <th>@lang('lang.datetime')</th>
                                <th>@lang('lang.student_name')</th>
                                <th>@lang('lang.contact_attempt_proof')</th>
                                <th>@lang('lang.status')</th>
                            </tr>
                            </thead>
                            <tbody>

                            @foreach($data as $i=>$item)

                                <tr>
                                    <td>{{$i+1}}</td>
                                    <td><a target="_blank" href="{{route('users_admin.show',$item->user->ref_id)}}">{{$item->user->fullname}}</a>
                                        <a target="_blank" id="scb-whatsapp-button" href="https://api.whatsapp.com/send/?phone=+2{{$item->user->mobile}}&amp;text=عزيزى عميل شركة كيان&amp;type=phone_number&amp;app_absent=0"  title="WhatsApp" rel="external">
                                            <img src="{{asset('WhatsApp_icon.png')}}" style="width: 25px">
                                        </a>
                                    </td>
                                    <td>{{$item->user->ref_id}}</td>
                                    <?php $product = $item->order->products->where('has_medical_card',1)->first();?>
                                    <td>
                                        @if(!is_null($product))
                                            {{getDataOfLang($product->product_name)}}
                                        @endif
                                    </td>
                                    <td>{{$item->order->timestamp}}</td>
                                    <td>
                                        <b>{{$item->fullname}}</b>
                                    </td>
                                    <td>
                                        @php
                                            $proofsCount = $item->contactProofs ? $item->contactProofs->count() : 0;
                                        @endphp
                                        <a href="javascript:void(0);"
                                           id="proof-btn-{{ $item->id }}"
                                           onclick="course_contact_proof_draw({{ $item->id }})"
                                           class="btn btn-sm {{ $proofsCount > 0 ? 'btn-danger' : 'btn-info' }}" style="white-space: nowrap;">
                                            <i class="fa fa-camera"></i> @lang('lang.contact_attempt_proof')
                                            <span class="badge badge-light" id="proof-count-{{ $item->id }}" style="font-size: 11px;">{{ $proofsCount }}</span>
                                        </a>
                                    </td>
                                    <td>
                                        <form action="{{route('admin.user_course.change_status')}}" method="post"
                                              enctype="multipart/form-data">
                                            @csrf
                                            <input type="hidden" name="id" value="{{$item->id}}">
                                            <select style="font-weight: 700" class="form-control" name="status">
                                                @foreach(CourseStatus as $i=>$medCardsStatus)
                                                    <option value="{{$i}}" {{$item->status==$i?'selected':''}}>{{__('lang.'.$medCardsStatus)}}</option>
                                                @endforeach
                                            </select>
                                            <button type="submit"
                                                    onclick="return confirm('تأكيـــد')">@lang('lang.submit')</button>
                                        </form>
                                    </td>
                                </tr>




                            @endforeach
                            </tbody>
                        </table>
                    </div>


                    <div class="box-footer">
                        {{$data->links()}}
                    </div>


                </div>

            </div>
        </div>
    </div>

@endsection

@section('scripts')
    @include('layouts.system.modals.partials.dt_script')
    <script>
        $(document).ready(function () {
            $('#example').dataTable({
                sort: true,
                dom: 'Bfrtip',
                paging: false,
                "bSort": false,
            });
            $("#permissions").select2({placeholder: 'Select One Or More'});
            $("#clinic_ids").select2({placeholder: 'Select One Or More'});
            $("#nationality_id").select2({placeholder: 'Select One'});
            $("#position_id").select2({placeholder: 'Select One'});
            $("#class_id").select2({placeholder: 'Select One'});
            $("#nationality_id").select2({placeholder: 'Select One'});
        });
    </script>





@endsection
