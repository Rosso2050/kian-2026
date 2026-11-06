@extends('layouts.system.master')
@section('title',__('lang.course_groups'))
@section('styles')
    <link rel="stylesheet" type="text/css"
          href="https://cdn.datatables.net/buttons/1.6.5/css/buttons.dataTables.min.css">

@endsection
@section('content')
    <div class="row page-titles">
        <div class="col-md-5 align-self-center">
            <h4 class="text-themecolor">@lang('lang.course_groups')</h4>
        </div>
        <div class="col-md-7 align-self-center text-right">
        </div>
    </div>
    <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <form method="post" action="{{route('admin.course_group.store')}}" enctype="multipart/form-data">
                @csrf
                <div class=" form-group row">
                    <div class="col-lg-12 col-md-12 col-sm-12 col-xs-12 ">
                        <h3>@lang('lang.Add_New')</h3>
                    </div>
                </div>
                <div class=" form-group row">
                    <div class="col-lg-2 col-ms-2 col-sm-2 col-xs-12">
                        <label for="title">@lang('lang.title')</label>
                    </div>
                    <div class="col-lg-11 col-ms-11 col-sm-11 col-xs-12">
                        <input required name="title" id="title" class="form-control"
                               placeholder="Group 06-2023 -- Mr Ahmed Ali"
                               value="{{old('title')}}">
                    </div>

                </div>
                <div class=" form-group row">
                    <div class="col-lg-2 col-ms-2 col-sm-2 col-xs-12">
                        <label for="description">@lang('lang.description')</label>
                    </div>
                    <div class="col-lg-11 col-ms-11 col-sm-11 col-xs-12">
                                <textarea rows="4" required name="description" id="description" class="form-control"
                                          placeholder="ايام : الاحد والثلاثاء والخميس
من الساعة 5 مساءا الى الساعة 8 مساءا
">{{old('description')}}</textarea>
                    </div>
                </div>
                <div class=" form-group row">
                    <div class="col-lg-2 col-ms-2 col-sm-2 col-xs-12">
                        <input class="btn btn-success btn-block" type="submit" value="@lang('lang.save')">
                    </div>
                </div>


            </form>
        </div>
    </div>
            <div class="card">
        @include('layouts.system.alert')

        <div class="card-body">
            <!-- /.row -->
            <div class="row">
                <div class="col-lg-12">

                </div>
            </div>
            <div class="row">
                <div class="col-lg-12 col-ms-12 col-sm-12 col-xs-12">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-bordered table-bordered  ">
                            <thead>
                            <tr>
                                <th>#</th>
                                <th>@lang('lang.title')</th>
                                <th>@lang('lang.description')</th>
                                <th>@lang('lang.students')</th>
                                <th>@lang('lang.created_at')</th>
                                <th>@lang('lang.actions')</th>
                            </tr>
                            </thead>
                            <tbody>
                            @foreach($data as $i=>$item)
                                <tr>
                                    <td>{{$i+1}}</td>
                                    <td>{{$item->title}}</td>
                                    <td>{{$item->description}}</td>
                                    <td>
                                        @foreach($item->students as $student)
                                    {{$student->fullname}}<br>
                                        @endforeach
                                    </td>

                                    <td>{{date('Y-m-d',strtotime($item->created_at))}}</td>
                                    <td>
                                        <a href="javascript:void(0);"
                                           onclick="course_group_edit({{$item->id}})"
                                           class="btn btn-warning">@lang('lang.edit')</a>
                                        <a href="javascript:void(0);"
                                           onclick="group_lectures({{$item->id}})"
                                           class="btn btn-dark">@lang('lang.lectures')</a>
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
<script>
    $(document).ready(function () {

    });
</script>



@endsection
