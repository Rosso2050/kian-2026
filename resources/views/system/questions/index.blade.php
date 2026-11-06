@extends('layouts.system.master')
@section('title',__('lang.messages'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.messages')
                <b class="text-primary">[ {{__('lang.'.CustomerServiceStatuses[$status])}} ]</b>
                <b class="text-danger"> [ {{__('lang.'.QuestionCategories[$category])}} ] </b>
            </h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')
        @include('system.questions.modals')
        <div class="card-body">
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                    <!-- Modal -->


                    <section class="content">
                        @csrf


                        <div class="box box-solid">
                            <div class="box-header">
                                <h3 class="box-title">@lang('lang.messages') ({{$messages->total()}})</h3>
                            </div>
                            <div class="box-body">

                                <form method="get">
                                    <input type="hidden" name="status" id="status"
                                           value="{{$status}}">
                                    <div class="row">
                                        <div class="col-1">
                                            <label for="search">Search</label>
                                        </div>
                                        <div class="col-2">
                                            <select class="form-control" name="category">
                                                @foreach(QuestionCategories as $category_id=>$category_title)
                                                    <option
                                                        value="{{$category_id}}" {{$category_id==$category?'selected':''}}>{{__('lang.'.$category_title)}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-2">
                                            <select class="form-control" name="solved">

                                                <option
                                                    value="0" {{$solved==0?'selected':''}}>{{__('lang.new')}}</option>
                                                <option
                                                    value="1" {{$solved==1?'selected':''}}>{{__('lang.solved')}}</option>

                                            </select>
                                        </div>
                                        <div class="col-2">
                                            <select class="form-control" name="assigned_user">
                                                <option value="">{{__('lang.all')}}</option>
                                                <option
                                                    value="0" {{isset($_GET['assigned_user']) && $_GET['assigned_user'] == '0' ? 'selected' : ''}}>{{__('lang.no_assign')}}</option>
                                                @foreach(\App\Entities\User::where('type', 3)->where('id', '!=', auth()->id())->get() as $admin)
                                                    <option
                                                        value="{{$admin->id}}" {{isset($_GET['assigned_user']) && $_GET['assigned_user'] == $admin->id ? 'selected' : ''}}>{{$admin->fullname}}</option>
                                                @endforeach
                                            </select>
                                        </div>
                                        <div class="col-2">
                                            <input class="form-control" name="search" id="search"
                                                   value="{{isset($_GET['search'])?$_GET['search']:''}}">
                                        </div>

                                        <div class="col-2">
                                            <input class="btn btn-dark btn-block" type="submit" value="Search 🔍">
                                        </div>
                                        <div class="col-2">
                                            @isset($_GET['search'])
                                                <a href="{{route('admin.questions.index',['status'=>$status])}}"
                                                   class="btn btn-danger">@lang('lang.cancel_search')</a>
                                            @endisset
                                        </div>
                                    </div>


                                </form>
                                <div class="table-responsive">
                                    <table class="table table-bordered table-bordered  ">
                                        <thead>
                                        <tr>
                                            <th>#</th>
                                            <th>@lang('lang.ir')</th>
                                            <th>@lang('lang.team')</th>
                                            <th>@lang('lang.name')</th>
                                            <th>@lang('lang.category')</th>
                                            <th>@lang('lang.message')</th>
                                            <th>@lang('lang.photo')</th>
                                            <th>@lang('lang.answer')</th>
                                            <th>@lang('lang.solved')</th>
                                            <th>@lang('lang.solving_note')</th>
                                            @can('خدمة العملاء')
                                                <th>@lang('lang.Assigned For')</th>
                                            @endcan
                                            <th>@lang('lang.datetime')</th>
                                            <th>Actions</th>
                                        </tr>
                                        </thead>
                                        <tbody>

                                        @foreach($messages as $i=>$item)
                                            @if(!is_null($item->guest_name))
                                                <tr id="{{$item->id}}"
                                                    style="color:purple;">
                                                    <td>{{$i+1}}</td>

                                                    <td>@lang('lang.visitor')</td>
                                                    <td>@lang('lang.visitor')</td>
                                                    <td>{{$item->guest_name}}<br>{{$item->guest_mobile}}</td>
                                                    <td>{{QuestionCategories[$item->category_id]}}</td>
                                                    <td>{{$item->message}}</td>
                                                    <td>
                                                        @if(!is_null($item->photo))
                                                            <a class="btn btn-primary text-white"
                                                               onclick="show_img_modal('{{url("/cust_service/".$item->photo)}}')"
                                                               data-target="#show_question_file_modal">
                                                                عرض الصورة </a>
                                                        @endif </td>
                                                    <td>برجاء التواصل معه</td>
                                                    <td>
                                                        @if($item->solved==0)
                                                            <a class="btn btn-success" href="javascript:void(0)"
                                                               onclick="make_solved({{$item->id}})">@lang('lang.solved')
                                                                ?</a>
                                                        @else
                                                            @lang('lang.solved')
                                                        @endif
                                                    </td>
                                                    <td></td>

                                                    @can('خدمة العملاء')
                                                        <td>
                                                            @if($item->AssignedTo)
                                                                {{$item->AssignedTo->fullname}}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                    @endcan

                                                    <td>
                                                        <small>{{$item->created_at->format('d-m-Y h:i a')}}</small>
                                                    </td>

                                                    <td>
                                                        @can('خدمة العملاء')
                                                            <div class="d-flex align-items-center">
                                                                <select
                                                                    class="form-control mr-2 action-assign-select"
                                                                    data-question-id="{{$item->id}}"
                                                                    style="width: 150px; display: inline-block;">
                                                                    <option
                                                                        value="">@lang('lang.Assign to Admin')</option>
                                                                    @foreach(\App\Entities\User::where('type', 3)->where('id', '!=', auth()->id())->get() as $admin)
                                                                        <option
                                                                            value="{{$admin->id}}" {{$item->assigned_to == $admin->id ? 'selected' : ''}}>{{$admin->fullname}}</option>
                                                                    @endforeach
                                                                </select>
                                                                <button class="btn btn-success btn-sm"
                                                                        onclick="assignFromActions({{$item->id}}, this)">
                                                                    <i class="fa fa-check"></i> @lang('lang.Assign')
                                                                </button>
                                                            </div>
                                                        @endcan
                                                    </td>

                                                </tr>
                                            @else
                                                <tr id="{{$item->id}}"
                                                    style="{{!is_null($item->answer)?'color:green':'color:blue;font-weight: 600;font-size: 16px;'}}">
                                                    <td>{{$i+1}}</td>
                                                    <td>{{$item->User->ref_id}}</td>
                                                    <td>{{$item->User->team->title??''}}</td>
                                                    <td>{{$item->User->fullname}}</td>
                                                    <td>{{QuestionCategories[$item->category_id]}}</td>
                                                    <td>{{$item->message}}</td>
                                                    <td>@if(!is_null($item->photo))
                                                            <a class="btn btn-primary text-white"
                                                               onclick="show_img_modal('{{url("/cust_service/".$item->photo)}}')"
                                                               data-target="#show_question_file_modal">
                                                                عرض الصورة </a>
                                                        @endif </td>
                                                    <td>
                                                        @if(!is_null($item->answer))
                                                            {{$item->answer}}
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($item->solved==0)
                                                            <a class="btn btn-success" href="javascript:void(0)"
                                                               onclick="make_solved({{$item->id}})">@lang('lang.solved')
                                                                ?</a>
                                                        @else
                                                            @lang('lang.solved')
                                                        @endif
                                                    </td>
                                                    <td></td>
                                                    @can('خدمة العملاء')
                                                        <td>
                                                            @if($item->AssignedTo)
                                                                {{$item->AssignedTo->fullname}}
                                                            @else
                                                                -
                                                            @endif
                                                        </td>
                                                    @endcan
                                                    <td>
                                                        <small>{{$item->created_at->format('d-m-Y h:i a')}}</small>
                                                    </td>

                                                    <td>
                                                        <a data-toggle="modal" data-target="#question_answer_modal"
                                                           id="question_answer_modal_show_btn"
                                                           style="visibility: hidden"></a>
                                                        <a data-toggle="modal"
                                                           data-target="#show_question_file_modal"
                                                           id="question_file_modal_show_btn"
                                                           style="visibility: hidden"></a>
                                                        @if(is_null($item->answer))
                                                            <a class="btn btn-dark btn-block text-white"
                                                               onclick="show_answer_modal({{$item->id}},this)"><i
                                                                    class="fa fa-microphone"></i> @lang('lang.answer')
                                                            </a>
                                                        @else
                                                            تم الاجابة بواسطة
                                                            <br> {{!is_null($item->Answerer)?$item->Answerer->fullname:' - '}}
                                                        @endif
                                                        @can('خدمة العملاء')
                                                            <div class="d-flex align-items-center">
                                                                <select class="form-control mr-2 action-assign-select"
                                                                        data-question-id="{{$item->id}}"
                                                                        style="width: 150px; display: inline-block;">
                                                                    <option
                                                                        value="">@lang('lang.Assign to Admin')</option>
                                                                    @foreach(\App\Entities\User::where('type', 3)->where('id', '!=', auth()->id())->get() as $admin)
                                                                        <option
                                                                            value="{{$admin->id}}" {{$item->assigned_to == $admin->id ? 'selected' : ''}}>{{$admin->fullname}}</option>
                                                                    @endforeach
                                                                </select>
                                                                <button class="btn btn-success btn-sm"
                                                                        onclick="assignFromActions({{$item->id}}, this)">
                                                                    <i class="fa fa-check"></i> @lang('lang.Assign')
                                                                </button>
                                                            </div>
                                                        @endcan
                                                    </td>

                                                </tr>
                                            @endif

                                        @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                            @if($messages->count() > 0)
                                <div class="box-footer">
                                    {{$messages->links()}}
                                </div>
                            @endif
                        </div>

                    </section>

                </div>
                <div class="col-md-12">
                    <div class="row">
                        <div class="col-md-1 col-sm-1 col-xs-1 ">
                            <div style="float:right;background-color: purple;width: 25px;height:25px;"></div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2 ">@lang('lang.visitor')</div>


                        <div class="col-md-1 col-sm-1 col-xs-1 ">
                            <div style="float:right;background-color: blue;width: 25px;height:25px;"></div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2 ">@lang('lang.new_questions')</div>


                        <div class="col-md-1 col-sm-1 col-xs-1 ">
                            <div style="float:right;background-color: green;width: 25px;height:25px;"></div>
                        </div>
                        <div class="col-md-2 col-sm-2 col-xs-2 ">@lang('lang.answered_questions')</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

@endsection

@section('scripts')
    <script>
        $(document).ready(function () {
            // Handle assignment dropdown change
            $('.assign-select').on('change', function () {
                var questionId = $(this).data('question-id');
                var assignedTo = $(this).val();
                var selectElement = $(this);

                if (assignedTo) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('input[name="_token"]').val()
                        }
                    });

                    $.ajax({
                        url: '/admin/questions/assign',
                        method: 'POST',
                        data: {
                            message_id: questionId,
                            assigned_to: assignedTo,
                            _token: $('input[name="_token"]').val()
                        },
                        success: function (response) {
                            if (response == "1") {
                                var adminName = selectElement.find('option:selected').text();
                                selectElement.parent().html(adminName);

                                Swal.fire({
                                    icon: 'success',
                                    title: 'Success',
                                    text: 'Case assigned successfully!'
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                icon: 'error',
                                title: 'Error',
                                text: 'Failed to assign case. Please try again.'
                            });
                        }
                    });
                }
            });
        });

        // Execute action function for the Actions column
        // Handle assignment from Actions column
        function assignFromActions(questionId, buttonElement) {
            var selectElement = $(buttonElement).siblings('.action-assign-select');
            var assignedTo = selectElement.val();

            if (!assignedTo) {
                Swal.fire({
                    title: 'تحذير',
                    text: 'يرجى اختيار مدير لتعيين الحالة إليه',
                    icon: 'warning',
                    confirmButtonText: 'موافق'
                });
                return;
            }

            Swal.fire({
                title: 'تأكيد التعيين',
                text: 'هل أنت متأكد من تعيين هذه الحالة للمدير المحدد؟',
                icon: 'question',
                showCancelButton: true,
                confirmButtonText: 'نعم، تعيين',
                cancelButtonText: 'إلغاء'
            }).then((result) => {
                if (result.isConfirmed) {
                    $.ajaxSetup({
                        headers: {
                            'X-CSRF-TOKEN': $('input[name="_token"]').val()
                        }
                    });

                    $.ajax({
                        url: '/admin/questions/assign',
                        method: 'POST',
                        data: {
                            message_id: questionId,
                            assigned_to: assignedTo,
                            _token: $('input[name="_token"]').val()
                        },
                        success: function (response) {
                            if (response == "1") {
                                var adminName = selectElement.find('option:selected').text();
                                Swal.fire({
                                    title: 'تم التعيين بنجاح',
                                    text: 'تم تعيين الحالة إلى ' + adminName,
                                    icon: 'success',
                                    confirmButtonText: 'موافق'
                                });
                                // Update the assigned column in the same row
                                var assignedCell = selectElement.closest('tr').find('td').eq(-3);
                                assignedCell.html(adminName);
                            } else {
                                Swal.fire({
                                    title: 'خطأ',
                                    text: 'حدث خطأ أثناء التعيين',
                                    icon: 'error',
                                    confirmButtonText: 'موافق'
                                });
                            }
                        },
                        error: function () {
                            Swal.fire({
                                title: 'خطأ',
                                text: 'حدث خطأ في الاتصال',
                                icon: 'error',
                                confirmButtonText: 'موافق'
                            });
                        }
                    });
                }
            });
        }

        function executeAction(questionId, buttonElement) {
            var selectElement = $(buttonElement).siblings('select');
            var selectedAction = selectElement.val();

            if (!selectedAction) {
                Swal.fire({
                    icon: 'warning',
                    title: 'Warning',
                    text: 'Please select an action first!'
                });
                return;
            }

            var actionText = selectElement.find('option:selected').text();

            Swal.fire({
                title: 'Confirm Action',
                text: 'Are you sure you want to ' + actionText.toLowerCase() + ' this question?',
                icon: 'question',
                showCancelButton: true,
                confirmButtonColor: '#3085d6',
                cancelButtonColor: '#d33',
                confirmButtonText: 'Yes, execute it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    // Here you would typically make an AJAX call to execute the action
                    // For now, we'll just show a success message
                    Swal.fire({
                        icon: 'success',
                        title: 'Action Executed',
                        text: actionText + ' has been applied to question #' + questionId
                    });

                    // Reset the select dropdown
                    selectElement.val('');
                }
            });
        }
    </script>
@endsection
